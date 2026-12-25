<?php

namespace App\Services;

use App\Models\GeneralSetting;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class BdCourierFraudService
{
    public static function normalizePhone(?string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($clean, '880') && strlen($clean) === 13) {
            $clean = substr($clean, 2);
        }
        return $clean;
    }

    public static function checkPhone(string $phone, ?string $apiKey = null, int $timeout = 12): array
    {
        if (!$apiKey) {
            $setting = GeneralSetting::where('status', 1)->first() ?? GeneralSetting::first();
            $apiKey = $setting->fraud_api_key ?? null;
        }

        if (!$apiKey) {
            return ['status' => 'failed', 'message' => 'Fraud API Key সেটিংস প্যানেলে সেট করা নেই'];
        }

        $cleanPhone = self::normalizePhone($phone);
        if (empty($cleanPhone)) {
            return ['status' => 'failed', 'message' => 'Mobile number missing'];
        }

        try {
            $response = Http::timeout($timeout)->withHeaders([
                'Authorization' => 'Bearer ' . trim($apiKey),
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->post('https://api.bdcourier.com/courier-check', [
                'phone' => $cleanPhone,
            ]);

            $res = $response->json();

            if ($response->successful() && isset($res['status']) && $res['status'] === 'success') {
                return [
                    'status'  => 'success',
                    'data'    => $res['data'] ?? [],
                    'reports' => $res['reports'] ?? [],
                    'raw'     => $res,
                ];
            }

            return [
                'status'  => 'failed',
                'message' => $res['message'] ?? ('Fraud check ব্যর্থ হয়েছে (HTTP ' . $response->status() . ')'),
            ];
        } catch (\Throwable $e) {
            return [
                'status'  => 'error',
                'message' => 'API Error: ' . $e->getMessage(),
            ];
        }
    }

    public static function applyCourierDataToOrder(Order $order, array $cData): void
    {
        $order->pathao_success = $cData['pathao']['success_parcel'] ?? 0;
        $order->pathao_cancel  = $cData['pathao']['cancelled_parcel'] ?? 0;
        $order->pathao_rate    = $cData['pathao']['success_ratio'] ?? 0;

        $order->redx_success   = $cData['redx']['success_parcel'] ?? 0;
        $order->redx_cancel    = $cData['redx']['cancelled_parcel'] ?? 0;
        $order->redx_rate      = $cData['redx']['success_ratio'] ?? 0;

        $order->steadfast_success = $cData['steadfast']['success_parcel'] ?? 0;
        $order->steadfast_cancel  = $cData['steadfast']['cancelled_parcel'] ?? 0;
        $order->steadfast_rate    = $cData['steadfast']['success_ratio'] ?? 0;

        if (isset($cData['summary'])) {
            $order->fraud_success = $cData['summary']['success_parcel'] ?? 0;
            $order->fraud_cancel  = $cData['summary']['cancelled_parcel'] ?? 0;
            $order->fraud_rate    = $cData['summary']['success_ratio'] ?? 0;
        }

        $order->save();
    }

    public static function autoCheckOrder(int $orderId, string $phone): void
    {
        try {
            if (!Schema::hasColumn('general_settings', 'auto_fraud_check')) {
                return;
            }

            $setting = GeneralSetting::where('status', 1)->first() ?? GeneralSetting::first();
            if (!$setting || empty($setting->auto_fraud_check) || empty($setting->fraud_api_key)) {
                return;
            }

            $result = self::checkPhone($phone, $setting->fraud_api_key, 8);
            if (($result['status'] ?? '') !== 'success' || empty($result['data'])) {
                return;
            }

            $order = Order::find($orderId);
            if ($order) {
                self::applyCourierDataToOrder($order, $result['data']);
            }
        } catch (\Throwable $e) {
            Log::warning('Auto fraud check failed (non-blocking)', [
                'order_id' => $orderId,
                'phone'    => $phone,
                'error'    => $e->getMessage(),
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class FraudSettingController extends Controller
{
    private function ensureAutoFraudColumn(): void
    {
        if (!Schema::hasColumn('general_settings', 'auto_fraud_check')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $table->boolean('auto_fraud_check')->default(false)->after('fraud_api_key');
            });
        }
    }

    public function index()
    {
        $this->ensureAutoFraudColumn();
        $data = GeneralSetting::first();
        return view('backEnd.fraud_setting.index', compact('data'));
    }

    public function update(Request $request)
    {
        $this->ensureAutoFraudColumn();
        $request->validate([
            'fraud_api_key' => 'required|string',
            'duplicate_order_api_key' => 'nullable',
        ]);

        $setting = GeneralSetting::first();
        $setting->fraud_api_key = trim($request->fraud_api_key);
        $setting->auto_fraud_check = $request->has('auto_fraud_check') ? 1 : 0;
        $setting->duplicate_order_api_key = $request->duplicate_order_api_key ?? null;
        $setting->save();

        Toastr::success('BD Courier API settings updated successfully', 'Success!');
        return redirect()->back();
    }

    /**
     * Test BD Courier API connection and fetch subscription plan info.
     */
    public function checkConnection(Request $request)
    {
        $setting = GeneralSetting::first();
        $apiKey = trim((string) ($request->input('api_key') ?: ($setting->fraud_api_key ?? '')));

        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'BD Courier API Key দেওয়া হয়নি।',
            ], 400);
        }

        try {
            $connRes = Http::timeout(10)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Accept'        => 'application/json',
            ])->get('https://api.bdcourier.com/check-connection');

            $connData = $connRes->json();

            if (!$connRes->successful() || !isset($connData['status']) || $connData['status'] !== 'success') {
                return response()->json([
                    'status'  => 'error',
                    'message' => $connData['message'] ?? ('Connection failed (HTTP ' . $connRes->status() . ')'),
                ], 400);
            }

            $planRes = Http::timeout(10)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Accept'        => 'application/json',
            ])->get('https://api.bdcourier.com/my-plan');

            $planData = $planRes->successful() ? ($planRes->json()['data'] ?? null) : null;

            return response()->json([
                'status'     => 'success',
                'message'    => $connData['message'] ?? 'API connection successful',
                'connection' => $connData['data'] ?? [],
                'plan'       => $planData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'API Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}

<?php

namespace App\Models;

use App\Services\BdCourierFraudService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'customer_id',
        'name',
        'phone',
        'address',
        'area',
    ];

    protected static function booted(): void
    {
        static::created(function (Shipping $shipping) {
            if ($shipping->order_id && $shipping->phone) {
                BdCourierFraudService::autoCheckOrder((int) $shipping->order_id, (string) $shipping->phone);
            }
        });
    }
    
    public function shipping_charge()
    {
        return $this->hasOne(ShippingCharge::class, 'id', 'area');
    }
}

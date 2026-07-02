<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryServiceOrder extends Model
{
    protected $table = 'delivery_service_orders';

    protected $fillable = [
        'sender', 'recipient', 'amount', 'payment_method', 'callback_token', 'driver', 'status', 'cancellation_reason'
    ];

    public $timestamps = true;
}

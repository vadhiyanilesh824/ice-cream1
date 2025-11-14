<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_no',
        'order_date',
        'customer_id',
        'total_amount',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Auto-generate order_no and order_date
    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_no = 'ORD-' . strtoupper(uniqid());
            $order->order_date = now()->toDateString();
        });
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'total_amount',
        'payment_method', 'payment_status',
        'customer_name', 'customer_address'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'item_id', 'name_snapshot', 'price_snapshot', 'qty', 'subtotal_cents'];

    protected $casts = ['name_snapshot' => 'array'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

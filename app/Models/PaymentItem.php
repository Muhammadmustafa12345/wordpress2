<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentItem extends Model
{protected $fillable = [
    'payment_id',
    'product_id',
    'business_id',
    'quantity',
    'price',
    'subtotal'
];
// Belongs to a payment
public function payment()
{
    return $this->belongsTo(Payment::class);
}

// Belongs to a product (your form_datas table)
public function product()
{
    return $this->belongsTo(FormData::class, 'product_id');
}

// Has one stock movement
public function stockMovement()
{
    return $this->hasOne(StockMovement::class);
}
}

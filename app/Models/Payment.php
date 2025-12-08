<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
    'user_id',
    'page_title', 
    'payment_user',
    'business_id',
     'payment_price',
     'payment_products',
     'quantity_array' 

    // 'quantity'
];

    protected $casts = [
        'payment_user' => 'array',
        'payment_products' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function formdata(){
      return $this->hasMany(FormData::class, 'id', 'payment_products');
    }
    public function items()
    {
        return $this->hasMany(PaymentItem::class);
    }
}

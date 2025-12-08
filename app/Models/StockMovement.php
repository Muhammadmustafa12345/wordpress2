<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['product_id','payment_item_id','business_id','movement_type','quantity','reason'];
    public function paymentItem()
    {
        return $this->belongsTo(PaymentItem::class);
    }

    public function product()
    {
        return $this->belongsTo(FormData::class, 'product_id');
    }
}

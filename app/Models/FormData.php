<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormData extends Model
{
    protected $fillable = [
        'user_id',
        'business_id',
        'form_json',
        'title',
        'page_slug',
    ];
    protected $table = 'form_datas';
    public function business()
    {
        return $this->belongsTo(Business::class);
    }

}

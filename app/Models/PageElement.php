<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageElement extends Model
{
    protected $fillable =[
        'user_id',	
        'business_id',
        'page_id',
        'fields',
        
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business',
        
        'business_slug',
        'logo_name',
        'business'  ,
        'business_type' ,
        'founding_date' ,
        'business_address' ,
        'contact_phone' ,
        'business_email' ,
        'business_category' ,
        'business_description' ,
        'business_logo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }
}

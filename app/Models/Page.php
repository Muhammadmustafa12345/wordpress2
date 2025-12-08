<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'content', 'user_id', 'meta_title', 'meta_description', 'page_type', 'business_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
{
    return $this->belongsTo(Business::class);
}
}

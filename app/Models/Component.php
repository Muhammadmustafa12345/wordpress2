<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = ['name', 'icon', 'default_config'];
    protected $casts = ['default_config' => 'array'];


    public function component() {
        return $this->belongsTo(Component::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormElement extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'label',
        'placeholder',
        'required',
        'color',
        'background_color',
        'width',
        'workflow'
    ];

    protected $casts = [
        'workflow' => 'array'
    ];
    
}

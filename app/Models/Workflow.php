<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workflow extends Model
{
    protected $fillable = [
        'workflow', 'user_id', 'step', 'page_id', 'button_id', 'fields','work_action'
    ];
}

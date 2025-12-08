<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectComponent extends Model
{
    protected $fillable = ['project_id', 'component_id', 'config', 'order', 'parent_id'];
    protected $casts = ['config' => 'array'];
    public function component() { return $this->belongsTo(Component::class); }
    public function project() { return $this->belongsTo(Project::class); }
    
    
}

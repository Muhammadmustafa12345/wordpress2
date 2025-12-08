<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectComponent;
use App\Models\Project;


class ProjectComponentController extends Controller
{
    public function store(Request $request, $projectId)
    {
        // Validate incoming data
        $data = $request->validate([
            'type' => 'required|string',
            'config' => 'required|array',
        ]);
    
        // Find project or fail
        $project = Project::findOrFail($projectId);
    
        // Create new component linked to project
        $component = $project->components()->create([
            'type' => $data['type'],
            'config' => $data['config'],
        ]);
    
        return response()->json($component, 201);
    }

    public function update(Request $request, $id)
{
    $component = ProjectComponent::findOrFail($id);
    $data = $request->validate([
        'config' => 'required|array',
    ]);

    $component->update(['config' => $data['config']]);

    return response()->json($component);
}
}





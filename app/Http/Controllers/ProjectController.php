<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Support\Str;


use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index() {
        return Project::where('user_id', auth()->id())->with('components')->get();
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'type' => 'required',
        ]);
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        return Project::create($data);
    }
    

    public function show($id) {
        return Project::with('components.component')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $project = Project::findOrFail($id);
        $project->update($request->only('name', 'type', 'is_published'));
        return $project;
    }

    public function destroy($id) {
        Project::findOrFail($id)->delete();
        return response()->noContent();
    }
    
}

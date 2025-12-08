<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormElementController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user(); // optional, if you're using auth
    
        foreach ($request->formElements as $element) {
            \App\Models\FormElement::create([
                'user_id' => $user->id ?? 1,
                'type' => $element['type'],
                'label' => $element['label'] ?? null,
                'placeholder' => $element['placeholder'] ?? null,
                'required' => $element['required'] ?? false,
                'color' => $element['color'] ?? '#000',
                'background_color' => $element['backgroundColor'] ?? '#fff',
                'width' => $element['width'] ?? '100%',
                'workflow' => $element['workflow'] ?? [],
            ]);
        }
    
        return response()->json(['message' => 'Form saved successfully']);
    }
    
}

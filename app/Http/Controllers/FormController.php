<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Form;


class FormController extends Controller
{
    public function store(Request $request)
    {
        $form = Form::create([
            'title' => $request->title ?? 'Untitled Form',
            'fields' => json_encode($request->fields),
        ]);

        return response()->json(['message' => 'Form saved', 'id' => $form->id], 201);
    }



    public function index()
{
    return Form::latest()->get();
}
public function show($id)
{
    
    $form = Form::find($id);
    

    if (!$form) {
        return response()->json(['message' => 'Form not found'], 404);
    }

    return $form;
}

}




<?php

namespace App\Http\Controllers;
use App\Models\FormData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use Illuminate\Http\Request;

class FormDataController extends Controller
{
    public function index($id){
        $userId = Auth::id();
        return FormData::where('business_id', $id)
        ->get();
    }
    public function submitForm(Request $request)
    {
        $userId = Auth::id();

        $pageSlug = Str::of($request->pageSlug)
                   ->lower()                     // convert to lowercase
                   ->replaceMatches('/[^a-z]/', ''); // remove all non-lowercase letters
        FormData::create([
            'user_id' =>$userId,
            'business_id' => $request->businessId,
            'form_json'   => json_encode($request->formData), // ✅ Encode array to JSON
            'title'       => $request->pageTitle,
            'page_slug'   => $pageSlug,
        ]);
        return response()->json([
            'message' => 'Form Data saved successfully'
        ], 200);    }
        public function show($id)
        {
            
            $form = FormData::find($id);
            

            if (!$form) {
                return response()->json(['message' => 'Form not found'], 404);
            }

            return $form;
        }
        public function showFormsData(){
            $userId = Auth::id();
            $forms = FormData::with('business')->where('user_id', $userId)->get();

    return response()->json(['forms' => $forms], 200);
        }
        public function updateFormshow($id){
            $form = FormData::findOrFail($id);
            return response()->json(['forms' => $form], 200);
        }
        public function updateForm(Request $request, $id)
        {
            
            $form = FormData::findOrFail($id);

            $form->form_json = json_encode($request->formData); // update with new values
            $form->title     = $request->pageTitle ?? $form->title;
            $form->save();

            return response()->json([
                'message' => 'Form updated successfully',
                'form'    => $form
            ], 200);
        }


        public function destroy($id)
        {
            $form = FormData::findOrFail($id);
            $form->delete();

            return response()->json(['message' => 'Form deleted successfully']);
        }

        public function getItemCart(){
            $form = FormData::get();
            return response()->json(['forms' => $form], 200);
        }


        public function getAllCategories(Request $request , $bid){
            $userId = Auth::id();
            $data = FormData::where('user_id' , $userId)->where('business_id' , $bid)->where('title', 'Categories')->get();
            return response()->json([$data],200);

        }

            
}

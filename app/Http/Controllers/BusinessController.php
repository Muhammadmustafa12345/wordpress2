<?php

namespace App\Http\Controllers;
use App\Models\Business;
use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusinessController extends Controller
{
    
    public function index()
    {
        return Business::where('user_id', auth()->id())->get();
    }

    public function indexWithSlug($slug){
        $business = Business::where('business_slug' , $slug)->get();
        return $business;
    }
   

    public function store(Request $request)
    {
        $userId = auth()->id();

        // dd($request);
        // $validated = $request->validate([
        //     'business' => 'required|string|max:255',
        //     'location' => 'required|string|max:255',
        //     'logo_name' => 'nullable|string',
        // ]);
    
        // $validated['user_id'] = auth()->id();
        // $validated['business_slug'] = Str::slug($validated['business'], '-'); // use '-' or '_' if preferred
    
        // return Business::create($validated);
        $validated = $request->validate([
            'business' => 'required|string|max:255',
            'business_type' => 'required|string',
            'founding_date' => 'nullable|date',
            'business_address' => 'nullable|string',
            'contact_phone' => 'required|string',
            'business_email' => 'nullable|email',
            'business_category' => 'required|string',
            'business_description' => 'nullable|string',
            'business_logo' => 'nullable|image|max:2048',
        ]);
        $validated['user_id'] = auth()->id();
        $validated['business_slug'] = Str::slug($validated['business'], '-'); // use '-' or '_' if preferred
    
        // if ($request->hasFile('business_logo')) {
        //     $validated['business_logo'] = $request->file('business_logo')->store('logos', 'public');
        // }
        // ✅ if logo uploaded, save with original name
    if ($request->hasFile('business_logo')) {
        $file      = $request->file('business_logo');
    
        // ✅ get original filename
        $fileName = time() . '_' . $file->getClientOriginalName();

        // ✅ store in "public/logos" with the original name
        $file->storeAs('logos', $fileName, 'public');

        // ✅ save only the filename in DB (not "logos/...")
        $validated['business_logo'] = $fileName;

    } else {
        $validated['business_logo'] = null; // can be NULL if no logo uploaded
    }
    
        $business = Business::create($validated);
        $homePageId = null;
        // After creating business
            $defaultPages = [
                [
                    'title' => 'Home',
                    'slug' => 'home',
                    'content' => 'Welcome to our Home page',
                    'meta_title' => 'Home',
                    'meta_description' => 'Home page description',
                    'page_type' => 0,
                ],
                [
                    'title' => 'About',
                    'slug' => 'about',
                    'content' => 'About our business',
                    'meta_title' => 'About',
                    'meta_description' => 'About page description',
                    'page_type' => 0,
                ],
                [
                    'title' => 'Contact Us',
                    'slug' => 'contact-us',
                    'content' => 'Contact us page',
                    'meta_title' => 'Contact Us',
                    'meta_description' => 'Contact page description',
                    'page_type' => 0,
                ],
            ];

            foreach ($defaultPages as $pageData) {
                $page = Page::create(array_merge($pageData, [
                    'business_id' => $business->id,
                    'user_id'     => $userId,
                ]));
                if ($pageData['slug'] === 'home') {
                    $homePageId = $page->id; // Save Home page ID
                }
            }
    
        return response()->json([
            'message' => 'Business created successfully',
            'data' => $business,
            'homePageId' => $homePageId, // 👈 send Home ID to frontend
            
        ]);
    }

    public function update(Request $request, Business $business)
    {
        $this->authorize('update', $business);

        $validated = $request->validate([
            'business' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'logo_name' => 'nullable|string',
        ]);
        $validated['business_slug'] = Str::slug($validated['business'], '_');
        // $business->update($validated);

        return $business;
    }

    public function destroy(Business $business, $id) {

        $business = Business::where('user_id', auth()->id())->first();
        $business->delete();
        

        
    }

    
}


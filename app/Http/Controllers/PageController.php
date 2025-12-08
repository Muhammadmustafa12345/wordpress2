<?php

namespace App\Http\Controllers;
use App\Models\PageElement;
use Illuminate\Validation\Rule;
use App\Models\Page;
use App\Models\User;
use App\Models\Business;
use Illuminate\Http\Request;


class PageController extends Controller
{
    public function show(request $request,  $slug)
    {
        // $page = Page::where('slug', $slug)->firstOrFail();
        // return response()->json($page);

        // $page = Page::where('slug', $slug)->firstOrFail();
        $page = Page::where('slug', $slug)
                ->where('user_id', auth()->id())
                ->first();

        // Only allow if the current user owns the page
        if (auth()->id() !== $page->user_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($page);
        
    }

    public function showAllLinks(Request $request,$business){
        $page = Page::with('business')->where('user_id', auth()->id())->where('business_id', $business)->get();
        return response()->json($page);
    }


    public function showPage($business, $slug)
{
    if(!$business){
        $page = Page::where('slug', $slug)
        ->where('user_id', auth()->id())
        ->first();



return response()->json($page);
    }
    $page = Page::with('business')
        ->whereHas('business', function ($q) use ($business) {
            $q->where('business_slug', $business);
        })
        ->where('slug', $slug)
        ->first();

    if (!$page) {
        return response()->json(['message' => 'Page not found'], 404);
    }

    return response()->json($page);
}


    // app/Http/Controllers/PageController.php

public function store(Request $request)
{
    
    // $request->validate([
    //     'title' => 'required|string|max:255',
    //     'slug' => 'required|string|unique:pages,slug',
    //     'content' => 'required|string',
    //     'meta_title' => 'nullable|string',
    //     'meta_description' => 'nullable|string',
    // ]);

    // $page = Page::create([
    //     'title' => $request->title,
    //     'slug' => $request->slug,
    //     'content' => $request->content,
    //     'meta_title' => $request->meta_title,
    //     'meta_description' => $request->meta_description,
    // ]);

    // return response()->json($page, 201);
    $userId = auth()->id(); // or $request->user_id if you're passing it manually

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'slug' => [
            'required',
            'string',
            'max:255',
            // 🔥 UNIQUE PER USER:
            Rule::unique('pages')->where(function ($query) use ($userId) {
                return $query->where('user_id', $userId);
            }),
        ],
        'content' => 'required|string',
        'meta_title' => 'nullable|string',
        'meta_description' => 'nullable|string',
        'page_type' => 'required|integer|in:0,1',
        'business_id' => 'required',

    ]);

    $page = new Page($validated);
    $page->user_id = $userId;
    $page->business_id = $request->business_id;
    $page->save();

    return response()->json($page);
}
public function pageByIdGet($id){
    $page = Page::findOrFail($id);
    return response()->json([
        'pageData' => $page
    ]);
}
// Update
public function updatePage(Request $request, $id)
{
    $page = Page::findOrFail($id);
    $page->update($request->all());
    return response()->json(['success' => true, 'page' => $page]);
}
public function pageDestroy($id){
    $page = Page::find($id);

    if (!$page) {
        return response()->json([
            'success' => false,
            'message' => 'Page not found'
        ], 404);
    }

    // Delete related PageElements first
    PageElement::where('page_id', $id)->delete();

    // Delete the Page
    $page->delete();

    return response()->json([
        'success' => true,
        'message' => 'Page and related elements deleted successfully'
    ]);
    }


    public function pagesgettitle($id){
        $page = Page::where('id' , $id)->get();
        return response()->json([
            'data'=> $page
        ], 200);
    }

}

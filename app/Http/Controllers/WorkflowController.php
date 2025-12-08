<?php

namespace App\Http\Controllers;
use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PageElement;
use App\Models\Business;
use App\Models\Page;


use PhpParser\Node\Expr\FuncCall;
use function PHPUnit\Framework\isEmpty;

class WorkflowController extends Controller
{

    public function storeButtonActionWorkflow(Request $request)
        {
            $exist = Workflow::where('button_id', $request->buttonId)->first();

            $userId = Auth::id();
            $workflow = $exist ?? new Workflow(); // use existing or create new
            
            $workflow->button_id   = $request->buttonId;
            $workflow->page_id     = $request->pageId;
            $workflow->step        = json_encode($request->steps);
            $workflow->work_action = json_encode($request->form);
            $workflow->fields      = json_encode($request->fields);
            $workflow->user_id     = $userId;
            
            $workflow->save(); // save() works for both update and create
            
            return response()->json(['success' => true, 'id' => $workflow->id]);
            

        }
        public function showStepsDate($id)
{
    $stepdata = Workflow::where('button_id', $id)->first();

    if (!$stepdata) {
        return response()->json(['success' => false, 'message' => 'Workflow not found']);
    }

    return response()->json([
        'success' => true,
        'workflow' => [
            'button_id' => $stepdata->button_id,
            'page_id'   => $stepdata->page_id,
            'steps'     => json_decode($stepdata->step),
            'form'      => json_decode($stepdata->work_action),
            'fields'    => json_decode($stepdata->fields),
        ]
    ]);
}

// button steps actions geting by button id 
public function getStepsActions($id){
    $action = Workflow::where('button_id', $id)->first();
    if (!empty($action)) {
        return response()->json(['data' => $action->work_action], 200);
    } else {
        return response()->json(['data' => null], 200);
    }
    
    
}



    public function indexPageElement($id) {
        $pageElement = PageElement::where('page_id', $id)->first();

        if (!$pageElement) {
            return response()->json([
                'success' => true,
                'data' => [
                    'fields' => [],
                    'message' => 'No data found, but not an error.'
                ]
            ]);
        }
        
        // Optional: decode fields if it's stored as JSON
        $pageElement->fields = is_string($pageElement->fields)
            ? json_decode($pageElement->fields, true)
            : $pageElement->fields;
        
        return response()->json([
            'success' => true,
            'data' => $pageElement
        ]);
        
    }
    public function showBusinessSlug($businessSlug, $pageSlug)

{
    // dd($businessSlug,$pageSlug);
    $user = Auth::guard('sanctum')->user();
    $existBusiness = Business::where('business_slug', $businessSlug)->first();
    
    $existPage = Page::where('business_id' ,$existBusiness->id)->where('slug', $pageSlug)->first();

    

    if (!$existBusiness || !$existPage) {
        return response()->json(['message' => 'Business or Page not found'], 404);
    }

    // Check for page_type: 1 means backend
    if ($existPage->page_type == 1 && !$user ) {
        return response()->json(['message' => 'Unauthenticated......bbbbb'], 401);
    }

    $data = PageElement::where('business_id', $existBusiness->id)
        ->where('page_id', $existPage->id)
        ->first();

    return response()->json(['data' => $data]);
}


    public function storePageElement(Request $request)
    {
        
    $userId     = Auth::id();
    $businessId = $request->business ?? null;
    $pageId     = $request->pageId ?? null;
    $elements   = $request->fields ?? [];

    if (!$pageId) {
        return response()->json(['message' => 'No page ID provided'], 400);
    }

    // Check if a PageElement already exists for this page
    $existing = PageElement::where('page_id', $pageId)->first();


    if (!$existing) {
        // Create new record
        $form = PageElement::create([
            'title'        => $request->title ?? 'Untitled Form',
            'user_id'      => $userId,
            'business_id'  => $businessId,
            'page_id'      => $pageId,
            'fields'       => json_encode($elements),
            'workflow'     => $request->workflow ?? 'default', // Optional: if you need it
            'button_id'    => $request->button_id ?? null,     // Optional
            'work_action'  => $request->work_action ?? null,   // Optional
        ]);
    } else {
        // Update existing record
        $existing->update([
            'title'        => $request->title ?? 'Untitled Form',
            'user_id'      => $userId,
            'business_id'  => $businessId,
            'fields'       => json_encode($elements),
            'workflow'     => $request->workflow ?? $existing->workflow,
            'button_id'    => $request->button_id ?? $existing->button_id,
            'work_action'  => $request->work_action ?? $existing->work_action,
        ]);
    }

    return response()->json(['message' => 'Workflow saved successfully']);
}

    

    public function show($id) {

    }

    public function update(Request $request, $id) {

    }

    public function destroy($id) {

    }


    public function showdataSingle(Request $request)
    {
        $data = $request->input('data');
        return view('SinglePage', compact('data'));
    }
}

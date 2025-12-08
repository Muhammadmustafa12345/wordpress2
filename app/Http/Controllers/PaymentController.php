<?php

namespace App\Http\Controllers;

use App\Models\FormData;
use App\Models\Business;
use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class PaymentController extends Controller
{
    // public function store(Request $request){

    //     $userId = Auth::id();
    //      // ✅ Clean the price -> remove "Rs" and non-numeric chars
    // $cleanPrice = preg_replace('/[^0-9.]/', '', $request->payment_price);

    // // ✅ Create record
    // $record = Payment::create([
    //     'user_id' => $userId,
    //     'page_title' => $request->pageTitle,
    //     'payment_user'     => json_encode($request->payment_user),   // store as JSON
    //     'payment_price'    => $cleanPrice,                           // store as "109.00"
    //     'payment_products' => json_encode($request->payment_products), // store product IDs as JSON
    // ]);

    // return response()->json([
    //     'message' => 'Form Data saved successfully'
    // ], 200);
    // }
    public function store(Request $request)
    {
        
        $userId = Auth::id();

        if (!$userId && $request->has('business_slug')) {
            $business = Business::where('business_slug', $request->business_slug)->first();
            if ($business) {
                $userId = $business->user_id;
            }
        }
    
        // ✅ Clean the price -> remove "Rs" and non-numeric chars
        $cleanPrice = preg_replace('/[^0-9.]/', '', $request->payment_price);
    
        // ✅ 1. Create payment record
        $payment = Payment::create([
            'user_id'          => $userId,
            'page_title'       => $request->pageTitle,
            'business_id'      => $request->business_id,
            'payment_user'     => json_encode($request->payment_user),   // buyer info
            'payment_price'    => $cleanPrice,
            'payment_products' => json_encode($request->payment_products), // keep for history
            'quantity_array'   => json_encode($request->quantity),
        ]);
    
        // ✅ Loop products
    foreach ($request->payment_products as $index => $productId) {
        $product = FormData::findOrFail($productId);

        // Decode product JSON
        $productJson = json_decode($product->form_json, true);
        $cleanPrice = preg_replace('/[^0-9.]/', '', $productJson['Price']);
        $price      =  $cleanPrice ?? 0;
        $costPrice  = $productJson['Cost Price'] ?? 0;
        $quantities = $request->input('quantity', []); 
    $quantity   = $quantities[$index] ?? 1;

        // ✅ Create payment item
        $item = PaymentItem::create([
            'payment_id' => $payment->id,
            'product_id' => $product->id,
            'business_id'=> $request->business_id,
            'quantity'   => $quantity,
            'price'      => $price,
            'subtotal'   => $price * $quantity,
        ]);

        // ✅ Record stock movement
        StockMovement::create([
            'product_id'      => $product->id,
            'payment_item_id' => $item->id,
            'business_id'      => $request->business_id,
            'quantity'        => -$quantity,
            'movement_type'   => 'out',
            'reason'          => 'sale',
        ]);

        $productJson['Quantity'] = ($productJson['Quantity'] ?? 0) - $quantity;

// Save back to DB
$product->form_json = json_encode($productJson);
$product->save();
        
    }


        
    
        return response()->json([
            'message' => 'Payment & stock updated successfully',
            'payment' => $payment
        ], 200);
    }

    public function salesReport(Request $request)
{
    
    $userId = Auth::id();
    $type = $request->type; // daily, weekly, monthly, custom
    $start = $request->start_date;
    $end = $request->end_date;
    $businessId = $request->business_id;

    $query = Payment::where('user_id', $userId)->where('business_id' , $businessId)->with('items');

    if ($type === 'daily') {
        $query->whereDate('created_at', Carbon::today());
    } elseif ($type === 'weekly') {
        $query->whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    } elseif ($type === 'monthly') {
        $query->whereYear('created_at', Carbon::now()->year)
              ->whereMonth('created_at', Carbon::now()->month);
    } elseif ($type === 'custom' && $start && $end) {
        $query->whereBetween('created_at', [$start, $end]);
    } else {
        return response()->json(['error' => 'Invalid report type or missing dates'], 400);
    }

    $sales = $query->get();

    return response()->json([
        'total_orders' => $sales->count(),
        'total_revenue' => $sales->sum('payment_price'),
        'total_products_sold' => $sales->pluck('items')->flatten()->sum('quantity'),
        'sales' => $sales
    ]);
}

    
    public function index($business_id = null)
    {
        // $userId = Auth::id();
        // $forms = Payment::with('formdata')->where('user_id', $userId)->get();
        // return response()->json(['forms' => $forms], 200);
 
    $userId = Auth::id();
    if($business_id){
        $forms = Payment::where('user_id', $userId)->where('business_id', $business_id)->orderBy('created_at', 'desc')
        ->take(10)->get();
    }
    else {
        $forms = Payment::where('user_id', $userId)->orderBy('created_at', 'desc')
        ->take(10)->get();
    }

    // Attach products with names
    $forms->map(function ($payment) {
        // Decode product IDs
        $productIds = json_decode($payment->payment_products, true);

        // Get product titles/names
        $products = FormData::whereIn('id', $productIds)->pluck('form_json');

        // Add to response
        $payment->product_titles = $products;

        return $payment;
    });

    return response()->json(['forms' => $forms], 200);

    
    }
    public function userTopSales(Request $request, $business_id = null)
{
    $userId = auth()->id();

    $query = DB::table('payment_items')
        ->join('payments', 'payment_items.payment_id', '=', 'payments.id')
        ->join('form_datas', 'payment_items.product_id', '=', 'form_datas.id')
        ->where('payments.user_id', $userId);

    if ($business_id) {
        $query->where('payments.business_id', $business_id);
    }

    $topProducts = $query
    ->select(
        'form_datas.id',
        'form_datas.form_json',
        DB::raw("SUM(payment_items.quantity) as total_sold")
    )
    ->groupBy('form_datas.id', 'form_datas.form_json')
    ->orderByDesc('total_sold')
    ->limit(5)
    ->get();

    return response()->json(['top_products' => $topProducts]);
}

    
    
    public function destroy($id){
        $data = Payment::find($id);

    if ($data) {
        $data->delete();
        return response()->json(['success' => true, 'message' => 'Payment deleted successfully']);
    }

    return response()->json(['success' => false, 'message' => 'Payment not found'], 404);
    }
}

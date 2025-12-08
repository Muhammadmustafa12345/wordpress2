<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Auth\Authenticatable;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(){
        $order = Order::get();
        return $order;
    }
    public function store(Request $request){
        $userId = auth()->id();

        $order = Order::updateOrCreate(
            [
                'user_id'     => $userId,
                'business_id' => $request->business_id,
            ],
            [
                'elements' => json_encode($request->data), // update this part
            ]
        );
    
        return response()->json([
            'success' => true,
            'message' => 'Order saved successfully!',
            'data'    => $order,
        ]);
    }
    public function getStructure($business_id)
    {
        
        $userId = auth()->id();
        $order = Order::where('user_id', $userId)->where('business_id' , $business_id)->first();

        if ($order) {
            return response()->json([
                'elements' => $order->elements,
                'businessId' => $order->business_id,
            ]);
        }

        return response()->json([
            'elements' => null
        ]);
    }

    
}

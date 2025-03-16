<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checkout;
use App\Models\Order;
use App\Models\Cart;
use Auth;

use Throwable;

class CheckoutController extends Controller
{
    public function checkoutPost(Request $request){
        try{
            $request->validate([
                'first_name'=>'required',
                'last_name'=>'required',
                'email'=>'required',
                'number'=>'required',
                'city'=>'required',
                'street'=>'required',
                'address'=>'required',
            ]);
            $cartItems = collect(session('cart', []));
            $product_ids = $cartItems->pluck('product_id')->toArray();
            $size = $cartItems->pluck('size')->toArray();
            $quantity=$request->quantity;


            do {
                $order_id = str_pad(Checkout::max('order_id') + 1, 5, '0', STR_PAD_LEFT);
            } while (Checkout::where('order_id', $order_id)->exists());

                 Checkout::create([
                'order_id'=>$order_id,
                'first_name'=>$request->first_name,
                'last_name'=>$request->last_name,
                'email'=>$request->email,
                'number'=>$request->number,
                'city'=>$request->city,
                'street'=>$request->street,
                'address'=>$request->address,
                'product_id'=>$product_ids,
                'size'=>$size,
                'total_price'=>$request->total_price,
                'quantity'=>$quantity
            ]);
            session()->forget('cart');




            return response()->json([
                'success'=>true,
                'message'=>'Order Placed Successfully'
            ]);
        }
            catch (Throwable $t) {
                return response()->json([
                    'success' => false,
                    'message' => $t->getMessage()
                ]);
            }
    }
}

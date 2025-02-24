<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Cart;
use Auth;


class WishlistController extends Controller
{


    public function  wishlist()
    {
        $userId=Auth::id();
        $wishlistItems = Wishlist::where('user_id', $userId)
        ->with('product')
        ->get();
        return view('frontend.product.wishlist',compact('wishlistItems'));
    }
    
public function wishlistPost(Request $request)
{
    $user = Auth::user();
    $product_id = $request->product_id;
    

    if (!$user) {
        return response()->json([
            'success' => 'true',
            'message'=>'User Not Found'
        ]);
    }

    $wishlist = Wishlist::where('user_id', $user->id)->where('product_id', $product_id)->first();

    if ($wishlist) {
        $wishlist->delete();
        return response()->json([
            'success' => 'false',
            'message'=>'Wishlist Removed'

        ]);
    } else {
        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product_id
        ]);
        return response()->json([
            'success' => 'true',
            'message'=>'Wishlist Added'
         ]);
    }
}


public function cart(Request $request)
{
    $user = Auth::user();
    $product_id = $request->product_id;
    

    if (!$user) {
        return response()->json([
            'success' => 'false',
            'message'=>'User Not Found'
        ]);
    }

    $cart = Cart::where('user_id', $user->id)->where('product_id', $product_id)->first();

    if ($cart) {
        $cart->delete();
        return response()->json([
            'success' => 'false',
            'message'=>'Cart Removed'
        ]);
    } else {
        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product_id
        ]);
        return response()->json([
            'success' => 'true',
            'message'=>' Added to Cart'
         ]);
    }
}

}

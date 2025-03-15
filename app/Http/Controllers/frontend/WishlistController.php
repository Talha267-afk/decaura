<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\Product;

use Auth;


class WishlistController extends Controller
{


    public function  wishlist()
    {
        $userId=Auth::id();
        $wishlistItems = Wishlist::where('user_id', $userId)
        ->with('product')
        ->get();
        // dd($wishlistItems);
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
    $product_id = $request->product_id;
    $size=$request->size;
    $product = Product::find($product_id);
    $quantity=$request->quantity;
    $price=$request->price;

    if (!$product) {
        return response()->json([
            'success' => 'false',
            'message' => 'Product not found'
        ]);
    }

    $cart = session()->get('cart', []);

    if (isset($cart[$product_id])) {
        unset($cart[$product_id]);
        session()->put('cart', $cart);

        return response()->json([
            'success' => 'false',
            'message' => 'Cart Removed'
        ]);
    } else {
        $cart[$product_id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $price,
            'quantity' => $quantity,
            'image_1' => $product->image_1,
            'image_2' => $product->image_2,
            'size' => $size,
            'slug'=>$product->slug,
        ];

        session()->put('cart', $cart);

        return response()->json([
            'success' => 'true',
            'message' => 'Added to Cart'
        ]);
    }
}





}

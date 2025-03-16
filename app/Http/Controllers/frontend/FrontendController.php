<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Testimonial;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\CustomerReview;
use App\Models\Cart;
use Auth;




class FrontendController extends Controller
{
    //view home page function
    public function home()
    {
        $cartItems = collect(session('cart', []));
        $category = Category::first();
        $productCount = $category ? Product::where('category_id', $category->id)->count(): 0;

        $sliders = Banner::get();
        $testimonials = Testimonial::get();
        $categories = Category::get();

        $productNewArrival = Product::whereHas('category', function ($query) {
            $query->where('new_arrival', '1');
        })->with('category')->limit(8)->get();

        $productBestSeller = Product::whereHas('category', function ($query) {
            $query->where('best_seller', '1');
        })->with('category')->limit(8)->get();

        $productOnSale = Product::whereHas('category', function ($query) {
            $query->where('on_sale', '1');
        })->with('category')->limit(8)->get();

        return view('frontend.home', compact('sliders','category', 'categories' , 'testimonials' , 'productNewArrival', 'productBestSeller', 'productOnSale','productCount'));
    }


    //view page function of contact us
    public function contactUs(){
        $contactInfo = Contact::first();
        return view('frontend.contact_us' , compact('contactInfo'));
    }

    public function shop(Request $request, $slug = null) {

            $category = Category::where('slug', $slug)->first();
            $productLists = $category ? Product::where('category_id', $category->id)->paginate(12) : Product::paginate(12);

            $cart = auth()->check() ? Cart::where('user_id', auth()->id())->pluck('product_id')->toArray() : [];

        return view('frontend.product.product', compact('productLists','cart'));
    }



    //view page function of product details

    public function details($slug) {
              $cartItems = collect(session('cart', []));


        $productInfo = Product::where('slug', $slug)->with('category')->first();
        $relatedProducts = collect();

        if ($productInfo && $productInfo->category) {
            $relatedProducts = Product::where('category_id', $productInfo->category->id)
                ->where('id', '!=', $productInfo->id)
                ->limit(6)
                ->get();
        }



        $productReviews = CustomerReview::where(['product_id' => $productInfo->id , 'status' => 1])->get();
        $comments = $productReviews->count();
        $totalRatings = $comments;
        $averageRating = $totalRatings > 0 ? round($productReviews->avg('stars'), 1) : 0;

        $ratingsCount = [
            5 => $productReviews->where('stars', 5)->count(),
            4 => $productReviews->where('stars', 4)->count(),
            3 => $productReviews->where('stars', 3)->count(),
            2 => $productReviews->where('stars', 2)->count(),
            1 => $productReviews->where('stars', 1)->count(),
        ];

        $ratingsPercentage = [];
        foreach ($ratingsCount as $star => $count) {
            $ratingsPercentage[$star] = $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0;
        }

        $sizes = Size::all();


        return view('frontend.product.product_details', compact('productInfo', 'sizes', 'comments', 'productReviews', 'averageRating', 'ratingsPercentage', 'totalRatings', 'ratingsCount','cartItems','relatedProducts'));
    }




    //function to load products on home page
    public function loadMoreProducts(Request $request)
{
    $type = $request->type;
    $page = $request->page;

    if ($type === 'newArrivals') {
        $products = Product::whereHas('category', function ($query) {
            $query->where('new_arrival', '1');
        })->with('category')->paginate(8, ['*'], 'page', $page);

    } elseif ($type === 'bestSeller')
    {
        $products = Product::whereHas('category', function ($query) {
            $query->where('best_seller', '1');
        })->with('category')->paginate(8, ['*'], 'page', $page);

    } else
    {
        $products = Product::whereHas('category', function ($query) {
            $query->where('on_sale', '1');
        })->with('category')->paginate(8, ['*'], 'page', $page);
    }

    return response()->json([
        'products' => view('partials.product-card', compact('products'))->render(),
        'nextPage' => $products->nextPageUrl()
    ]);
}


public function shoppingCart()
{
    $cartItems = collect(session('cart', []));
    $relatedProducts=Product::latest()->take(5)->get();
    return view('frontend.shopping-cart',compact('cartItems','relatedProducts'));
}


public function checkout()
{
    $cartItems = collect(session('cart', []));
    return view('frontend.checkout',compact('cartItems'));
}

//view page function of terms and conditions
public function termsAndConditions(){
    return view('frontend.terms');
}

//view page function for customize product
public function customize(){
    return view('frontend.customize');
}










}

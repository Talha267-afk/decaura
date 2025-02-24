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

use App\Models\Cart;




class FrontendController extends Controller
{
    //view home page function
    public function home()
    {
      
        $category = Category::first();
        $productCount = $category ? Product::where('category_id', $category->id)->count(): 0;
        $sliders = Banner::get();
        $testimonials = Testimonial::get();
        $categories = Category::get();

        $productNewArrival = Product::whereHas('category', function ($query) {
            $query->where('category', 'New Arrival');
        })->with('category')->limit(8)->get();

        $productBestSeller = Product::whereHas('category', function ($query) {
            $query->where('category', 'Best Seller');
        })->with('category')->limit(8)->get();

        $productOnSale = Product::whereHas('category', function ($query) {
            $query->where('category', 'On Sale');
        })->with('category')->limit(8)->get();

        return view('frontend.home', compact('sliders', 'testimonials', 'categories', 'productCount', 'productNewArrival', 'productBestSeller', 'productOnSale'));    }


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
    public function details($slug){
        $productInfo = Product::where('slug' , $slug)->with('category')->first();
        $sizes = Size::get();
            return view('frontend.product.product_details' , compact('productInfo' , 'sizes'));
        }

      


    //function to load products on home page
    public function loadMoreProducts(Request $request)
{
    $type = $request->type;
    $page = $request->page;

    if ($type === 'newArrivals') {
        $products = Product::whereHas('category', function ($query) {
            $query->where('category', 'New Arrival');
        })->with('category')->paginate(8, ['*'], 'page', $page);

    } elseif ($type === 'bestSeller')
    {
        $products = Product::whereHas('category', function ($query) {
            $query->where('category', 'Best Seller');
        })->with('category')->paginate(8, ['*'], 'page', $page);

    } else
    {
        $products = Product::whereHas('category', function ($query) {
            $query->where('category', 'On Sale');
        })->with('category')->paginate(8, ['*'], 'page', $page);
    }

    return response()->json([
        'products' => view('partials.product-card', compact('products'))->render(),
        'nextPage' => $products->nextPageUrl()
    ]);
}














}

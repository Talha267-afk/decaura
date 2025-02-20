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



class FrontendController extends Controller
{
    public function home()
    {
        $category = Category::first();
        $productCount = Product::where('category_id', optional($category)->id)->count();
        $sliders = Banner::get();
        $testimonials = Testimonial::get();
        $categories = Category::get();

        $productNewArrival = Product::whereHas('category', function ($query) {
        $query->where('category', 'New Arrival');
        })->with('category')->get();

        $productBestSeller = Product::whereHas('category', function ($query) {
        $query->where('category', 'Best Seller');
        })->with('category')->get();

        $productOnSale = Product::whereHas('category', function ($query) {
        $query->where('category', 'On Sale');
        })->with('category')->get();




        return view('frontend.home', compact('sliders', 'testimonials', 'categories' , 'productCount' , 'productNewArrival' , 'productBestSeller' , 'productOnSale'));
    }

    //view page function of contact us
    public function contactUs(){
        $contactInfo = Contact::first();
        return view('frontend.contact_us' , compact('contactInfo'));
    }

    public function shop(Request $request, $slug = null) {
        if ($slug) {
            $category = Category::where('slug', $slug)->first();
            $productLists = Product::where('category_id', $category->id)->get();
        } else {
            $productLists = Product::all();
        }
        return view('frontend.product.product', compact('productLists'));
    }



    //view page function of product details
        public function details($slug){
            $productInfo = Product::where('slug' , $slug)->first();
            $sizes = Size::get();
            return view('frontend.product.product_details' , compact('productInfo' , 'sizes'));
        }


}

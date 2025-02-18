<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Testimonial;
use App\Models\Contact;
use App\Models\Category;




class FrontendController extends Controller
{
    //view page function of homw
    public function home(){
        $sliders = Banner::get();
        $testimonials = Testimonial::get();
        $categories = Category::get();
        return view('frontend.home' , compact('sliders' , 'testimonials' , 'categories'));
    }

    //view page function of contact us
    public function contactUs(){
        $contactInfo = Contact::first();
        return view('frontend.contact_us' , compact('contactInfo'));
    }

    //view page function of shop
    public function shop(){
        return view('frontend.product.product');
    }

    //view page function of product details
    public function details(){
        return view('frontend.product.product_details');
    }
}

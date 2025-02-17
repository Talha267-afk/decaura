<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Testimonial;
use App\Models\Contact;



class FrontendController extends Controller
{
    //view page function of homw
    public function home(){
        $sliders = Banner::get();
        $testimonials = Testimonial::get();
        return view('frontend.home' , compact('sliders' , 'testimonials'));
    }

    //view page function of contact us
    public function contactUs(){
        $contactInfo = Contact::first();
        return view('frontend.contact_us' , compact('contactInfo'));
    }
}

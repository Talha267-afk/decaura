<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Product;
use App\Models\Checkout;
use App\Models\Category;
use App\Models\Size;
Use App\Models\User;

class AdminController extends Controller
{
    //view page function of admin dashboard
    public function dashboard(){
        $products = Product::count();
        $categories = Category::count();
        $orders = Checkout::count();
        $pendingOrders = Checkout::where('status' , 0)->count();
        $acceptedOrders = Checkout::where('status' , 1)->count();
        $rejectedOrders = Checkout::where('status' , 2)->count();
        $size = Size::count();
        $user = User::count();
        return view('admin.dashboard' , compact('products' , 'categories' , 'orders' , 'pendingOrders' , 'acceptedOrders' , 'rejectedOrders' , 'user' , 'size'));
    }

    //view page function of admin settings
    public function settings(){
        $setting = Admin::first();
        return view('admin.auth.reset_setting' , Compact('setting'));
    }
}

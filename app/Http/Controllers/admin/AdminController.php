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
use Carbon\Carbon;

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
        $startDate = Carbon::now()->startOfDay();
        $endDate = Carbon::now()->endOfDay();


        $sales = Checkout::selectRaw('COUNT(id) as total_orders, SUM(total_price) as total_sales, DATE(created_at) as date')
        ->where('status', 1)
        ->groupBy('date')
        ->orderBy('date', 'desc') 
        ->get();



        return view('admin.dashboard' , compact('products' , 'categories' , 'orders' , 'pendingOrders' , 'acceptedOrders' , 'rejectedOrders' , 'user' , 'size','sales',));
    }

    //view page function of admin settings
    public function settings(){
        $setting = Admin::first();
        return view('admin.auth.reset_setting' , Compact('setting'));
    }
}

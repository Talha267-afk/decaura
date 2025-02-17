<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;

class AdminController extends Controller
{
    //view page function of admin dashboard
    public function dashboard(){
        return view('admin.dashboard');
    }

    //view page function of admin settings
    public function settings(){
        $setting = Admin::first();
        return view('admin.auth.reset_setting' , Compact('setting'));
    }
}

<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Throwable;

class AuthController extends Controller
{
    public function login(){
        return view('frontend.auth.login');
    }
    public function signup(){
        return view('frontend.auth.signup');
    }
    public function register(Request $request)
{
    try {
        $request->validate([
            'name'=>'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        User::create([
            'name'=>$request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registered Successfully',
        ]);
    } catch (Throwable $t) {
        return response()->json([
            'success' => false,
            'message' => $t->getMessage(),
        ]);
   }
}

public function authenticate(Request $request)
{
    try {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'), true)) {

            return response()->json([
                'success' => true,
                'message' => 'Login successful'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid email/password'
        ]);
    } catch (Throwable $t) {
        return response()->json([
            'success' => false,
            'message' => $t->getMessage()
        ]);
    }
}
public function logout(){
    Auth::logout();
    return redirect()->route('home');





}

}

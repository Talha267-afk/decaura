<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Throwable;

class AuthController extends Controller
{
    //auth function of login
    public function login(Request $request){
        try {
            $request->validate([
                'email' => 'required',
                'password' => 'required'
            ]);

            if (auth('admin')->attempt($request->only('email', 'password'))) {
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

    //post function of reset_settings
    public function resetSettings(Request $request)
{
    $admin = auth('admin')->user();
    $request->validate([
        'email' => ['required', 'string', 'max:255', 'in:' . $admin->email],
        'password_confirmation' => 'required|min:8',
        'password' => 'required|min:8|string|confirmed',

    ]);

    try {
        $admin = auth('admin')->user();

        // Check if the provided email matches the current email
        if ($request->email !== $admin->email) {
            return response()->json([
                'success' => false,
                'message' => 'The provided email does not match your current email.',
            ], 403);
        }

        // Update only the password
        $admin->password = Hash::make($request->password);
        $admin->save();

        auth('admin')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully! Please log in again.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update password. Please try again.',
        ], 500);
    }
}



    // logout function
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login.get');
    }
}

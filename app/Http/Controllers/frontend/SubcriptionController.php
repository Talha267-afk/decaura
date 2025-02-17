<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;

class SubcriptionController extends Controller
{
    //post function of subscription add
    public function subscription(Request $request){
        $request->validate([
            'email' => 'required|email|unique:subscriptions,email',
        ]);

        Subscription::create([
            'email' => $request->email
        ]);

        return response()->json([
            'success'=> true,
            'message' => 'Subscription Added'
        ]);
    }

    //view page function of subscription list
    public function list(){
        $subscriptions = Subscription::get();
        return view('admin.subscription' , compact('subscriptions'));
    }

    //subscription delete function
    public function delete($id)
    {
        $subscription = Subscription::find($id);

        if ($subscription) {
            $subscription->delete();
            return response()->json([
                'success' => true,
                'message' => 'Subscription Deleted'
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionMail;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log;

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

    //function to send message to subscribed mail
    public function message(Request $request)
{
    $message = $request->message;

    try {
        $emails = Subscription::pluck('email');

        foreach ($emails as $email) {
            Mail::to($email)->send(new SubscriptionMail($message));
        }

        return response()->json([
            'success' => true,
            'message' => 'Emails sent successfully',
        ]);

    } catch (\Exception $e) {
        \Log::error('Email sending failed: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to send emails. Please try to connect to the internet',
        ]);
    }
}
}

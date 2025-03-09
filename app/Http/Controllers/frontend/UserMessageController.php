<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserMessage;
use Throwable;

class UserMessageController extends Controller
{
    //post user message function
    public function store(Request $request){
        try
        {
         $validation = $request->validate([
             'name' => 'required',
             'email' => 'required|email',
             'message' => 'required',
            ]);

            UserMessage::create([
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message
            ]);

            return response()->json([
             'success' => true,
             'message' => 'Message Sent'
            ]);
        }
        catch(Throwable $t){
         return response()->json([
             'success' => false,
             'message' =>$t->getmessage()
         ]);
        }
     }

     public function list(){
        $messages = UserMessage::get();
        return view('admin.user_message' , compact('messages'));
     }

     //user messsage delete function
    public function delete($id)
    {
        $userMessage = UserMessage::find($id);

        if ($userMessage) {
            $userMessage->delete();
            return response()->json([
                'success' => true,
                'message' => 'User Message Deleted'
            ]);
        }
    }
}

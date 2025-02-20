<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Throwable;


class ContactController extends Controller
{
    //view page function of contact add
    public function add(){
        $contact = Contact::first();
        return view('admin.contact_info' , compact('contact'));
    }

    //post function of contact info
    public function store(Request $request){
        try{
            $request->validate([
                'phone' => 'required',
                'email' => 'required',
                'address' => 'required',
                'time' => 'required',
                'endtime' => 'required',
                'map' => 'required|url'
            ]);

            $contactInfo = Contact::first();

            $data = $request->only([
                'phone',
                'email',
                'address',
                'time',
                'endtime',
                'map'
            ]);


            if(!$contactInfo){
                Contact::create($data);
                $message = 'Data Stored';
            }
            else
            {
                $contactInfo->update($data);
                $message = 'Data Updated';
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }
        catch (Throwable $t) {
            return response()->json([
                'success' => false,
                'message' => $t->getMessage()
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialLink;
use Throwable;

class SocialLinkController extends Controller
{
    //view page function of social link add
    public function add(){
        $social = SocialLink::first();
        return view('admin.home.social_links' , compact('social'));
    }

    //post function of social link
    public function store(Request $request){
        try{
            $request->validate([
                'facebook' => 'required|url',
                'twitter' => 'required|url',
                'instagram' => 'required|url',
                'tiktok' => 'required|url'
            ]);

            $socialLinks = SocialLink::first();

            $data = $request->only([
                'facebook',
                'twitter',
                'instagram',
                'tiktok'
            ]);

            if(!$socialLinks){
                SocialLink::create($data);
                $message = 'Data Stored';
            }
            else
            {
                $socialLinks->update($data);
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

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FileHandler;
use App\Models\Banner;
use Throwable;


class BannerController extends Controller
{
    //view page function of banner list
    public function list(){
        $banners = Banner::get();
        return view('admin.home.banner.list' , compact('banners'));
    }

    //view page function of banner add
    public function add(){
        return view('admin.home.banner.add');
    }


    //view page function of banner edit
    public function edit($id){
        $bannerEdit = Banner::where('id' , $id)->first();
        return view('admin.home.banner.edit' , compact('bannerEdit'));
    }

    //store function of banner
    public function store(Request $request){
        try{
            $request->validate([
                'title'=>'nullable',
                'description'=>'nullable',
                'text'=>'nullable',
                'image'=>'required|dimensions:width=1920,height=803',
            ],[
                'image.dimensions' => 'The banner image must be 1920x803 pixels'
            ]);

            $fileHandler = new FileHandler();
            $imagePath = $fileHandler->upload($request->image, 'public', 'banners');
            Banner::create([
                'title'=>$request->title,
                'description'=>$request->description,
                'text'=>$request->text,
                'image'=>$imagePath,
            ]);
            return response()->json([
                'success'=>true,
                'message'=>'Banner Added'

            ]);
        }
            catch (Throwable $t) {
                return response()->json([
                    'success' => false,
                    'message' => $t->getMessage()
                ]);
            }
    }

    //update function of banner
    public function update($id , Request $request){
        try {
            $banner = Banner::query()->find($id);
            $request->validate([
                'title' => 'required',
                'text' => 'required',
                'description' => 'required',

            ]);
            if ($request->has('image')) {
                $request->validate([
                    'image' => 'required|mimes:jpeg,png,jpg',
                ]);
                $fileHandler = new FileHandler();
                $fileHandler->delete($banner->image);
                $imagePath = $fileHandler->upload($request->image, 'public', 'banners');
            } else {
                $imagePath = $banner->image;
            }

            $banner->update([
                'title' => $request->title,
                'description' => $request->description,
                'text' => $request->text,
                'image' => $imagePath
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Banner updated'
            ]);
        } catch (Throwable $t) {
            return response()->json([
                'success' => false,
                'message' => $t->getMessage()
            ]);
        }
    }

      //function to delete banner
      public function delete($id){
        $banner = Banner::find($id);
        if(!empty($banner->image)){
            $fileHandler = new FileHandler();
            $fileHandler->delete($banner->image);
            $banner->delete();
            return response()->json([
                'success'=>true,
                'message'=>'Banner Deleted'
            ]);
        }
    }
}

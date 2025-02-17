<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Services\FileHandler;
use Throwable;


class TestimonialController extends Controller
{
    //view page function of testimonial add
    public function add(){
        return view('admin.home.testimonial.add');
    }

    //view page function of testimonial add
    public function list(){
        $testimonials = Testimonial::get();
        return view('admin.home.testimonial.list' , compact('testimonials'));
    }

    //view page function of testimonial add
    public function store(Request $request){
        try{
            $request->validate([
                'name'=>'required',
                'description'=>'required',
                'review'=>'required',
                'image'=>'required',
            ]);

            $fileHandler = new FileHandler();
            $imagePath = $fileHandler->upload($request->image, 'public', 'testimonials');
            Testimonial::create([
                'name'=>$request->name,
                'description'=>$request->description,
                'review'=>$request->review,
                'image'=>$imagePath,
            ]);
            return response()->json([
                'success'=>true,
                'message'=>'Testimonial Added'

            ]);
        }
            catch (Throwable $t) {
                return response()->json([
                    'success' => false,
                    'message' => $t->getMessage()
                ]);
            }
    }

     //function to delete testmonial
     public function delete($id){

        $testimonial = Testimonial::find($id);

        if(!empty($testimonial->image)){
            $fileHandler=new FileHandler();
            $fileHandler->delete($testimonial->image);
            $testimonial->delete();
            return response()->json([
                'success'=>true,
                'message'=>'Testimonial Deleted'
            ]);
        }
    }
}

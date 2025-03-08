<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerReview;
use App\Models\Product;



class CustomerReviewController extends Controller
{
    //customer review post function
    public function review(Request $request , $id){

        // dd($request->all());
        $validation = $request->validate([
            'title' => 'required',
            'name' => 'required',
            'email' => 'required',
            // 'stars' => 'required',
            // 'status' => 'required',
            'description' => 'required',
        ]);

        $product = Product::find($id);

        CustomerReview::create([
            'product_id' => $product->id,
            'title' => $request->title,
            'name' => $request->name,
            'email' => $request->email,
            'stars' => $request->stars,
            'status' => 0,
            'description' => $request->description
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review Add'
        ]);
    }

    //toggle function
    public function toggle(Request $request){
        $review = CustomerReview::find($request->id);
        $review->status = $request->status;
        $review->save();

        return response()->json([
            'success' => true,
            'message' => 'Status Updated'
        ]);
    }

    //product review list page view function
    public function reviewList(){
        $reviews = CustomerReview::get();
        return view('admin.product.product_review_list' , compact('reviews'));
    }

    //delete review function
    public function reviewDelete($id){
        $delete = CustomerReview::find($id);

        if($delete){
            $delete->delete();
            return response()->json([
                'success' => true,
                'message' => 'Customer Review Deleted'
            ]);
        }
    }
}

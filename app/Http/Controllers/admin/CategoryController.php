<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FileHandler;
use App\Models\Category;
use Throwable;


class CategoryController extends Controller
{
    //add category view page function
    public function add(){
        return view('admin.product.category.add');
    }

    //add category view page function
    public function list(){
        $categoryLists = Category::get();
        return view('admin.product.category.list' , compact('categoryLists'));
    }

    //add category view page function
    public function edit($id){
        $categoryEdit = Category::where('id' , $id)->first();
        return view('admin.product.category.edit' , compact('categoryEdit'));
    }

    //store function of category
    public function store(Request $request){
        try{
            $request->validate([
                'category'=>'required',
                'image' => 'required|image|dimensions:ratio=1/1',
                ], [
                    'image.dimensions' => 'The image must be a square (same width and height).'
                ]);

            $fileHandler = new FileHandler();
            $imagePath = $fileHandler->upload($request->image, 'public', 'categories');
            Category::create([
                'category'=>$request->category,
                'image'=>$imagePath,
            ]);
            return response()->json([
                'success'=>true,
                'message'=>'Category Added'

            ]);
        }
            catch (Throwable $t) {
                return response()->json([
                    'success' => false,
                    'message' => $t->getMessage()
                ]);
            }
    }

     //update function of category
     public function update($id , Request $request){
        try {
            $editCategory = Category::query()->find($id);
            $request->validate([
                'category' => 'required',

            ]);
            if ($request->has('image')) {
                $request->validate([
                    'image' => 'required|image|dimensions:ratio=1/1',
                    ], [
                        'image.dimensions' => 'The image must be a square (same width and height).'
                    ]);
                $fileHandler = new FileHandler();
                $fileHandler->delete($editCategory->image);
                $imagePath = $fileHandler->upload($request->image, 'public', 'categories');
            } else {
                $imagePath = $editCategory->image;
            }

            $editCategory->update([
                'category' => $request->category,
                'image' => $imagePath
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category updated'
            ]);
        } catch (Throwable $t) {
            return response()->json([
                'success' => false,
                'message' => $t->getMessage()
            ]);
        }
    }

    //function to delete category
    public function delete($id){

        $categoryDelete = Category::find($id);
        if(!empty($categoryDelete->image)){
            $fileHandler = new FileHandler();
            $fileHandler->delete($categoryDelete->image);
            $categoryDelete->delete();
            return response()->json([
                'success'=>true,
                'message'=>'Category Deleted'
            ]);
        }
    }
}

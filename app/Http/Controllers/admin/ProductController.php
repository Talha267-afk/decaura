<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Size;
use App\Services\FileHandler;
use Throwable;




class ProductController extends Controller
{
    //view page function of product
    public function add(){
        $categories = Category::get();
        $sizes = Size::get();
        return view('admin.product.add' , compact('categories' , 'sizes'));
    }

    //view page function of product
    public function list(){
        $products = Product::with('category')->get();
        return view('admin.product.list' , compact('products'));
    }

    //view page function of edit product
    public function edit($id){
        $editProduct = Product::where('id' , $id)->first();
        $categories = Category::get();
        $sizes = Size::get();
        return view('admin.product.edit' , compact('sizes' , 'categories' , 'editProduct'));
    }

    //post funtion to add products

public function store(Request $request)
{
    try {
        $request->validate([
            'name' => 'required',
            'availaiblity' => 'required',
            'category_id' => 'required|integer|exists:categories,id',
            'price' => 'required',
            'size' => 'required|array',
            'sale' => 'nullable|numeric',
            'days' => 'required|numeric',
            'stars' => 'required',
            'new_arrival' => 'nullable',
            'best_seller' => 'nullable',
            'on_sale' => 'nullable',
            'image_1' => 'required',
            'image_2' => 'required',
            'description' => 'required',
        ]);

        $pricesArray = json_decode($request->price, true);

        if (!is_array($pricesArray)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid price format',
            ]);
        }

        $sale = $request->sale ?? 0;

        $prices = array_column($pricesArray, 'value');
        $newPrices = array_map(function ($price) use ($sale) {
            return round($price - ($price * ($sale / 100)), 2);
        }, $prices);

        $sizes = json_encode($request->size);
        $prices = json_encode($prices);
        $newPrices = json_encode($newPrices);

        $fileHandler = new FileHandler();
        $imagePaths = [];
        $multipleImages = ['image_1', 'image_2', 'image_3', 'image_4'];

        foreach ($multipleImages as $image) {
            $imagePaths[$image] = $request->hasFile($image) ?
                $fileHandler->upload($request->file($image), 'public', 'products') : null;
        }

        Product::create(array_merge($request->only([
            'name',
            'availaiblity',
            'category_id',
            'sale',
            'days',
            'stars',
            'new_arrival',
            'on_sale',
            'best_seller',
            'description'
        ]), [
            'size' => $sizes,
            'price' => $prices,
            'new_price' => $newPrices, 
        ], $imagePaths));

        return response()->json([
            'success' => true,
            'message' => 'Product Added',
        ]);
    } catch (Throwable $t) {
        return response()->json([
            'success' => false,
            'message' => $t->getMessage(),
        ]);
    }
}





    //update function of category
    public function update($id, Request $request)
    {
        // dd($request->all());
        try{
            $editProduct = Product::findOrFail($id);

            $request->validate([

                'name' => 'required',
                'availaiblity' => 'required',
                'category_id' => 'required',
                'size' => 'required',
                'price' => 'required',
                'days' => 'required',
                'stars' => 'required',
                'new_arrival' => 'nullable',
                'best_seller' => 'nullable',
                'on_sale' => 'nullable',
                'description' => 'required',

            ]);

            $pricesArray = json_decode($request->price, true);

            if (!is_array($pricesArray)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid price format',
                ]);
            }
    
            $sale = $request->sale ?? 0;
    
            $prices = array_column($pricesArray, 'value');
            $newPrices = array_map(function ($price) use ($sale) {
                return round($price - ($price * ($sale / 100)), 2);
            }, $prices);
    
            $sizes = json_encode($request->size);
            $prices = json_encode($prices);
            $newPrices = json_encode($newPrices);

            $fileHandler = new FileHandler();
            $imagePaths = [];
            $images = ['image_1', 'image_2', 'image_3', 'image_4'];

            foreach ($images as $image) {
                if ($request->hasFile($image)) {
                    if (!empty($editProduct->$image)) {
                        $fileHandler->delete($editProduct->$image);
                    }
                    $imagePaths[$image] = $fileHandler->upload($request->file($image), 'public', 'products');
                } else {
                    $imagePaths[$image] = $editProduct->$image;
                }
            }

            $editProduct->update(array_merge($request->only([

                'name',
                'availaiblity',
                'category_id',
                'size',
                'sale',
                'price',
                'days',
                'stars',
                'new_arrival',
                'best_seller',
                'on_sale',
                'description'
            ]), [
                'size' => $sizes,
                'price' => $prices,
                'new_price' => $newPrices, 
                ], $imagePaths));

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
            ]);
        } catch (Throwable $t) {
            return response()->json([
                'success' => false,
                'message' => $t->getMessage(),
            ]);
        }
    }


    //function to delete category
    public function delete($id)
    {
        $productDelete = Product::find($id);
        $fileHandler = new FileHandler();
        $images = ['image_1', 'image_2', 'image_3', 'image_4'];

        foreach($images as $image){
            if(!empty($productDelete->$image)){
                $fileHandler->delete($productDelete->$image);
            }
        }

        $productDelete->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Product Deleted'
        ]);
    }

}

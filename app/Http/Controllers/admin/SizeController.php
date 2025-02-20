<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Size;
use Throwable;


class SizeController extends Controller
{
    //view page function of size list
    public function add(){
        return view('admin.product.size.add');
    }

    //view page function of size list
    public function list(){
        $sizes = Size::get();
        return view('admin.product.size.list' , compact('sizes'));
    }

    //view page function of size edit
    public function edit($id){
        $sizeEdit = Size::where('id' , $id)->first();
        return view('admin.product.size.edit' , compact('sizeEdit'));
    }

    //store function of size
    public function store(Request $request){
        try{
            $request->validate([
                'size'=>'required',
            ]);

            Size::create([
                'size'=>$request->size,
            ]);
            return response()->json([
                'success'=>true,
                'message'=>'Size Added'

            ]);
        }
            catch (Throwable $t) {
                return response()->json([
                    'success' => false,
                    'message' => $t->getMessage()
                ]);
            }
    }

    //update function of size
    public function update($id , Request $request){
        try {
            $updateSize = Size::query()->find($id);
            $request->validate([
                'size' => 'required',

            ]);

            $updateSize->update([
                'size' => $request->size,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Size updated'
            ]);
        } catch (Throwable $t) {
            return response()->json([
                'success' => false,
                'message' => $t->getMessage()
            ]);
        }
    }



    //subscription delete function
    public function delete($id)
    {
        try{
            $sizeDelete = Size::find($id);

        if ($sizeDelete) {
            $sizeDelete->delete();
            return response()->json([
                'success' => true,
                'message' => 'Size Deleted'
            ]);
        }
        }
        catch(Throwable $t){
            return response()->json([
                'success' => false,
                'message' => $t->getMessage()
            ]);
        }
    }
}

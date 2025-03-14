<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checkout;
use App\Models\Product;

class OrderController extends Controller
{
    //order list view function
    public function list(){
        $orders = Checkout::get();
        return view('admin.orders.list' , compact('orders'));
    }

    public function view($id) {
        $product = Product::find($id);
        $viewProduct = Checkout::where('id', $id)->first();
        return view('admin.orders.view', compact('viewProduct'));
    }


    //function to change status
    public function status(Request $request){
        // dd($request->id);
        $status = Checkout::find($request->id);
        $status->status = $request->status;
        $status->save();

        return response()->json([
            'success' => true,
            'message' => 'Status Updated'
        ]);
    }

    //order delete function
    public function delete($id)
    {
        try{
            $orderDelete = Checkout::find($id);

        if ($orderDelete) {
            $orderDelete->delete();
            return response()->json([
                'success' => true,
                'message' => 'Order Deleted'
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

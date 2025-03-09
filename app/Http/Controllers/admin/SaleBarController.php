<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaleBar;
use Throwable;

class SaleBarController extends Controller
{
    public function add(){
        $saleBar = SaleBar::first();
        return view('admin.sale_bar' , compact('saleBar'));
    }

    public function store(Request $request){
        try{
            $request->validate([
                'title' => 'nullable',
            ]);

            $contactInfo = SaleBar::first();

            $data = $request->only([
                'title',
            ]);


            if(!$contactInfo){
                SaleBar::create($data);
                $message = 'Sale Bar Stored';
            }
            else
            {
                $contactInfo->update($data);
                $message = 'Sale Bar Updated';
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

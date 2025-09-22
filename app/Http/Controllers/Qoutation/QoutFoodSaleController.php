<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FoodItem;
use App\Models\QoutFoodSale;
use Illuminate\Support\Facades\DB;

class QoutFoodSaleController extends Controller
{
    public function createFood (Request $request){
        
        $validator = \Validator::make($request->all(),[
            'event_id'      =>  'required',
            'qoutation_id'  =>  'required',
            'category_id'   =>  'required',
            'fooditem_id'   =>  'required',
            'unit_id'       =>  'required',
            'food_quantity' =>  'required',
            'costPrice'     =>  'required',
            'salePrice'     =>  'required',

        ],[
            'event_id.required'=>'Event and Customer information required',    
        ],);   

       
        if($validator->fails()){

             return response()->json(['errors' => $validator->errors()->all()]);
           
        }
        else{
            Auth::user()->qoutFoodSale()->create([
                'event_detail_id'    =>   $request->event_id ,
                'qoutation_event_id' =>   $request->qoutation_id,
                'category_id'        =>   $request->category_id ,
                'food_item_id'       =>   $request->fooditem_id ,
                'unit_id'            =>   $request->unit_id,
                'food_quantity'      =>   $request->food_quantity,
                'costPrice'          =>   $request->costPrice,
                'salePrice'          =>   $request->salePrice,
                'user_id'            =>   $request->user_id
            ]);    
                  
           
          
          
            
             return response()->json(['success'=>'Event Detail saved successfully!','lastRecord'=>$lastEventRecord]);
        }
    }
}

<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodItem;
use App\Models\QoutFoodSale;
use App\Models\QoutationEvent;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
class FoodQoutationController extends Controller
{
    
    public function foodlist($category_id){
        try {
              
            return response()->json(['foodItems'=>FoodItem::Where('category_id','=',$category_id)->Where('Status','=','Active')->get()]);
        } catch (\Exception $e){
             dd($e->getMessage());
        }
        
    }

    Public function FoodItemDetail($food_id){
        
        try {
               $foodInfo =DB::table('food_items')
                          ->join('units','units.id','=','food_items.unit_id')
                          ->Where('food_items.id','=',$food_id)
                          ->select('food_items.id','food_items.pname','units.name','food_items.costPrice','food_items.salePrice')
                          ->first();
              return response()->json($foodInfo);
        } catch (\Exception $e) {
            dd( $e->getMessage());
        }
         
    }
    public function createFood(Request $request){
        
        $validator = \Validator::make($request->all(),[
          
            'qoutNo'        =>  'required',
            'category_id'   =>  'required',
            'unit'          =>  'required',
            'fooditem_id'   =>  'required',
            'food_quantity' =>  'required',
        //  'costPrice'     =>  'required',
        //  'salePrice'     =>  'required',

        ],);   

       
        if($validator->fails()){

             return response()->json(['errors' => $validator->errors()->all()]);
           
        }
        else{
              $food_costPrice=FoodItem::select('costPrice')->where('id',$request->fooditem_id)->first();
              
             $qout_detail = QoutationEvent::where('qoutNo',$request->qoutNo)->first();
            Auth::user()->qoutFoodSale()->create([
                'qoutation_event_id' =>   $qout_detail->id,
                'category_id'        =>   $request->category_id ,
                'food_item_id'       =>   $request->fooditem_id ,
                'unit'               =>   $request->unit,
                'qunatity'           =>   $request->food_quantity,
                'costPrice'          =>   (!empty($request->costPrice))?$request->costPrice:number_format($food_costPrice->costPrice,2),
                'salePrice'          =>   $request->salePrice,
                'user_id'            =>   Auth::user()->id,
             ]);    
                  
           
          
          
            
             return response()->json(['success'=>'Event Detail saved successfully!']);
        }
    }

    public function qoutFoodOrder($qoutNo){
             $data= DB::table('qout_food_sales')
                    ->join('categories','categories.id','=','qout_food_sales.category_id')
                    ->join('food_items','food_items.id','=','qout_food_sales.food_Item_id')
                    ->join('qoutation_events','qoutation_events.id','=','qout_food_sales.qoutation_event_id')
                    ->where('qoutation_events.qoutNo','=',$qoutNo)
                    ->select('categories.name','food_items.pname','qout_food_sales.qunatity','qout_food_sales.salePrice'
                            ,'qout_food_sales.unit','qout_food_sales.id')  
                    ->get();  
                    return response()->json($data);
                    
                
        
    }

    public function deleteQoutFood($id){
            
              $qoutFoodSale = QoutFoodSale::find($id);          
              $qoutFoodSale->delete();
              return response()->json(['success'=>'Food Item deleted successfully!']);
    }
    public function getFoodSummary($qoutNo){
          $qout_id= DB::table('qoutation_events')->where('qoutNo','=',$qoutNo)->select('id')->first();
           
          return response()->json([
              'totalItem'   =>$this->getTotalItem($qout_id->id) ,
              'TotalAmount' =>$this->getTotalAmount($qout_id->id),
          ]);
    }
    
    public function getTotalItem($qout_id){
              return DB::table('qout_food_sales')
                     ->where('qoutation_event_id',$qout_id)
                     ->distinct()
                     ->count('food_item_id');
    }
    public function getTotalAmount($qout_id){
             return DB::table('qout_food_sales')
                    ->where('qoutation_event_id',$qout_id)
                    ->selectRaw('SUM(salePrice * qunatity) as total')
                    ->pluck('total');
    }
}

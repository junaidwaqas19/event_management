<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SetupItem;
use App\Models\Category;
use App\Models\QoutationEvent;
use App\Models\QoutSetupSale;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
class SetupQoutationController extends Controller
{
    public function index(){
        return view ('qoutation.index');
    }
    // Brand Ajax
    public function allBrand(){
        try {
              return response()->json(['brands'=>Brand::all()]);
               
        } catch (\Exception $e) {
           dd($e->getMessage());
        }

    }

    public function setupcategory($brand_id){
            try {
                //code...
                $setupCateList = DB::table('setup_items')
                                 ->join('categories','categories.id','=','setup_items.category_id')
                                 ->Where('brand_id','=',$brand_id)
                                 ->select('categories.id','categories.name')
                                 ->get();
                                                      
                 return response()->json($setupCateList);
            
            } catch (\Exception $e) {
                $e->getMessage();
            }
    }
    // Setup ITem List
    public function setuplist($setupcategory_id){
        try {
              
            return response()->json(['setupitem'=>SetupItem::Where('category_id','=',$setupcategory_id)->Where('Status','=','Active')->get()]);
        } catch (\Exception $e){
             dd($e->getMessage());
        }
    }
    public function SetupItemDetail($setup_id){
        try {
            $setupInfo =DB::table('setup_items')
                       ->join('units','units.id','=','setup_items.unit_id')
                       ->Where('setup_items.id','=',$setup_id)
                       ->select('setup_items.id','setup_items.pname','units.name','setup_items.costPrice','setup_items.salePrice')
                       ->first();
                    
           return response()->json($setupInfo);
     } catch (\Exception $e) {
          $e->getMessage();
     }
    }
    public function createSetup(Request $request){
        
        $validator = \Validator::make($request->all(),[
          
            'qoutNo'         =>  'required',
            'category_id'    =>  'required',
            'brand_id'       =>  'required',
            'unit'           =>  'required',
            'setupitem_id'   =>  'required',
            'setup_quantity' =>  'required',
        /*    'costPrice'      =>  'required',
            'salePrice'      =>  'required',*/

        ],);   

       
        if($validator->fails()){

             return response()->json(['errors' => $validator->errors()->all()]);
           
        }
        else{
             
             $setup_costPrice=SetupItem::select('costPrice')->where('id',$request->setupitem_id)->first();
             $qout_detail = QoutationEvent::where('qoutNo',$request->qoutNo)->first();
            Auth::user()->qoutSetupSale()->create([
                'qoutation_event_id' =>   $qout_detail->id,
                'brand_id'           =>   $request->brand_id,   
                'category_id'        =>   $request->category_id ,
                'setup_item_id'      =>   $request->setupitem_id ,
                'unit'               =>   $request->unit,
                'qunatity'           =>   $request->setup_quantity,
                'costPrice'          =>   (!empty($request->costPrice))?$request->costPrice:(int)$setup_costPrice->costPrice,
                'salePrice'          =>   $request->salePrice,
                'user_id'            =>   Auth::user()->id,
             ]);                   
           
          
          
            
             return response()->json(['success'=>'Setup Item saved successfully!']);
        }
    }

    public function qoutSetupOrder($qoutNo){
             $data= DB::table('qout_setup_sales')
                    ->join('categories','categories.id','=','qout_setup_sales.category_id')
                    ->join('setup_items','setup_items.id','=','qout_setup_sales.setup_Item_id')
                    ->join('qoutation_events','qoutation_events.id','=','qout_setup_sales.qoutation_event_id')
                    ->where('qoutation_events.qoutNo','=',$qoutNo)
                    ->select('categories.name','setup_items.pname','qout_setup_sales.qunatity','qout_setup_sales.salePrice'
                            ,'qout_setup_sales.unit','qout_setup_sales.id')  
                    ->get();  
                    return response()->json($data);
                    
                
        
    }

    public function deleteQoutSetup($id){
             
              $qoutSetupSale = QoutSetupSale::find($id);          
              $qoutSetupSale->delete();
              return response()->json(['success'=>'setup Item deleted successfully!']);
    }
    public function getSetupSummary($qoutNo){
          $qout_id= DB::table('qoutation_events')->where('qoutNo','=',$qoutNo)->select('id')->first();
           
          return response()->json([
              'totalItem'   =>$this->getTotalItem($qout_id->id),
             'TotalAmount' =>$this->getTotalAmount($qout_id->id),
          ]);
    }

    public function getTotalItem($qout_id){
         return DB::table('qout_setup_sales')
                ->where('qoutation_event_id',$qout_id)
                ->distinct()
                ->count('setup_item_id');
    }
    public function getTotalAmount($qout_id){
        return DB::table('qout_setup_sales')->where('qoutation_event_id',$qout_id)->selectRaw('SUM(salePrice * qunatity) as total')->value('total');
    }
    
}

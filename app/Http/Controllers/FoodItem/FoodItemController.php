<?php

namespace App\Http\Controllers\FoodItem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\FoodItem;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;

use Illuminate\Support\Facades\DB;

class FoodItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('foodItem.index')
                    ->with('foodItems',FoodItem::orderBy('created_at','desc')->get())
                    ->with('categories',Category::where('MainType','=','Main Course')->get())
                    ->with('brands',Brand::all())
                    ->with('units',Unit::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    { 
        
           $validator = \Validator::make($request->all(),[
            'foodname'=>'required|unique:food_items,pname',
            'category'=>'required',
            'image' => 'required|image',
            'unit'=>'required',            
            'costPrice'=>'required',
            'salePrice'=>'required',
            'status'=>'required'
         ],[
             'foodname.required'=>'Food name is required',
             'foodname.unique'=>'This food name is already taken',
             'category.required'=>'Category name  is required',
             'unit.required'=>'unit name is required',
             'costPrice.required'=>'Cost Price  is required',
             'salePrice.required'=>'Sale Price  is required',           
             'image.required'=>'Food Item image is required',
             'image.required'=>'Product file must be an image',
         ]);

         if(!$validator->passes()){
             return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
         }else{
             $path = 'files/';
             $file = $request->file('image');
             $file_name = $request->foodname.'_'.$file->getClientOriginalName();

          //    $upload = $file->storeAs($path, $file_name);
               $foodItem = $file->storeAs($path, $file_name, 'public');

             if($foodItem){
                Auth::user()->foodItem()->create([
                     'pname'=>$request->foodname,
                     'category_id'=>$request->category,
                     'unit_id'=>$request->unit,
                     'status'=>$request->status,
                     'costPrice'=>$request->costPrice,
                     'salePrice'=>$request->salePrice,
                     'user_id'=>Auth::user()->id,
                     'image'=>$file_name,
                     
                 ]);
                 return response()->json(['code'=>1,'msg'=>'New Food has been saved successfully']);
             }
         }
         
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data=FoodItem::find($id);
        
       return response()->json(['data'=>$data]);
                                
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /*
    public function update(Request $request){
    
        try {
            

                $food_id = $request->pid;
                $foodItem= FoodItem::find($food_id);
                $path = "files/";

                $validator=\Validator::make($request->all(),[
                    
                    'foodname'=>'required|unique:food_items,pname,'.$food_id,
                    'category'=>'required',
                    'imageupdate' => 'required|image',
                    'unit'=>'required',    
                    'costPrice'=>'required',
                    'salePrice'=>'required',        
                    'status'=>'required',
                ],
                [
                    'foodname.required'=>'Food name is required',
                    'foodname.unique'=>'This food name is already taken',
                    'category.required'=>'Category name  is required',
                    'unit.required'=>'unit name is required',           
                    'costPrice.required'=>'Cost price  is required',
                    'salePrice.required'=>'Sale Price is required',
                    'imageupdate.required'=>'Food Item image is required',
                    'imageupdate.required'=>'Product file must be an image',
                ]);

                if(!$validator->passes()){
                    return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
                 }
        
                else{
                    if ($request->hasFile('imageupdate')){

               
                            $file_path =$path.$foodItem->image;
                            if($foodItem->image !=null && \Storage::disk('public')->exists($file_path) ){

                                \Storage::disk('public')->delete($file_path);
                                $file =$request->file('imageupdate');                            
                                $file_name = $request->foodname.'_'.$file->getClientOriginalName();
                                $foodImage = $file->storeAs($path, $file_name, 'public');
                            
                                 
                                if($foodImage){
                                    
                                   $foodItem->update([
                                        'id'=>$request->pid,
                                        'pname'=>$request->foodname,
                                        'category_id'=>$request->category,
                                        'unit_id'=>$request->unit,
                                        'status'=>$request->status,
                                        'costPrice'=>$request->costPrice,
                                        'salePrice'=>$request->salePrice,
                                        'user_id'=>Auth::user()->id,
                                        'image'=>$file_name,
                                        
                                    ]);
                                }
                    
                    
                                                
                              return response()->json(['code'=>1,'msg'=>'Food Updated  has been saved successfully']);
                            }
                
                
                    }
              }
        
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        
    }*/

    public function update(Request $request)
    {
      try {
            //code...
            $food_id = $request->pid;
            $foodItem= FoodItem::find($food_id);
            $path = "files/";

           $validator=\Validator::make($request->all(),[
            'foodname'=>'required|unique:food_items,pname,'.$food_id,
            'category'=>'required',
            
            'unit'=>'required',  
            'costPrice'=>'required',
            'salePrice'=>'required',          
            'status'=>'required'
            ],
            [
             'foodname.required'=>'Food name is required',
             'foodname.unique'=>'This Food name is already taken',
             'category.required'=>'Category name  is required',
             'unit.required'=>'unit name is required',  
             'costPrice.required'=>'Cost price  is required',
             'salePrice.required'=>'Sale Price is required',         
             ]);

         if(!$validator->passes()){
            return   response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
          }
         
         else{
          if ($request->hasFile('imageupdate')){

                 $file_path =$path.$foodItem->image;
                
                if($foodItem->image !=null && \Storage::disk('public')->exists($file_path) ){
                    
                    \Storage::disk('public')->delete($file_path);
                    $file = $request->file('imageupdate');
                    $file_name = $request->foodname.'_'.$file->getClientOriginalName();
                    
                    $foodImage = $file->storeAs($path, $file_name, 'public');
                }    
            }       
             $foodItem->update([
                             'id'=>$food_id,
                             'pname'=>$request->foodname,
                             'category_id'=>$request->category,
                             'unit_id'=>$request->unit,
                             'status'=>$request->status,
                             'user_id'=>Auth::user()->id,
                             'image'=> (!empty($file_name))?$file_name:$foodItem->image,
                             'costPrice'=>$request->costPrice,
                             'salePrice'=>$request->salePrice,
                             
                         ]);   
                       
                    return response()->json(['code'=>1,'msg'=>'setup Updated  has been saved successfully']);
               
                
                
             
         }
      } 
    catch (\Exception $e) {
            dd($e->getMessage());
     }
        
 }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        $foodItem =FoodItem::find($id);
        $path="Files/";
        $image_path = $path.$foodItem->image;
        
        if(Auth::user()->id !==$foodItem->user_id){
            $request->session()->flash('Fails','You have no permission to deleted Food Item.');
            return redirect(route('foods_item.index'));

        }
        else{

            if($foodItem->image !==null && Storage::disk('public')->exists($image_path)){
                Storage::disk('public')->delete($image_path);
                
            }

            $query =$foodItem->delete();
            
            $request->session()->flash('Success','Food Item deleted Successfully!');
            return redirect(route('foods_item.index'));
        
    } 
}
}
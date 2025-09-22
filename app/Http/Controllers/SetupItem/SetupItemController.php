<?php

namespace App\Http\Controllers\SetupItem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\SetupItem;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;

use Illuminate\Support\Facades\DB;


class SetupItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        return view('setup.index')
                    ->with('setupItems',SetupItem::orderBy('created_at','desc')->get())
                    ->with('categories',Category::where('MainType','=','Setup')->get())
                    ->with('brands',Brand::where('MainType','=','Setup')->get())
                    ->with('units',Unit::where('MainType','=','Setup')->orwhere('MainType','=','Gernel')->get());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      try {
        $validator = \Validator::make($request->all(),[
            'setupname'=>'required|unique:setup_items,pname',
            'category'=>'required',
            'brand'=>'required',
            'image' => 'required|image',
            'unit'=>'required',            
            'status'=>'required',
            'costPrice'=>'required',
            'salePrice'=>'required',
           ],[
             'setupname.required'=>'setup name is required',
             'setupname.unique'=>'This setup name is already taken',
             'category.required'=>'Category name  is required',
             'brand.required'=>'Brand name  is required',
             'costPrice.required'=>'Cost price  is required',
             'salePrice.required'=>'Sale Price is required',
             'unit.required'=>'unit name is required',           
             'image.required'=>'setup Item image is required',
             'image.required'=>'Product file must be an image',
         ]);

         if(!$validator->passes()){
             return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
         }else
         {
             $path = 'SetupImages/';
             $file = $request->file('image');
             $file_name = $request->setupname.'_'.$file->getClientOriginalName();

          //    $upload = $file->storeAs($path, $file_name);
               $setupItem = $file->storeAs($path, $file_name, 'public');

             if($setupItem){
                Auth::user()->setupItem()->create([
                     'pname'=>$request->setupname,
                     'category_id'=>$request->category,
                     'unit_id'=>$request->unit,
                     'brand_id'=>$request->brand,
                     'status'=>$request->status,
                     'user_id'=>Auth::user()->id,
                     'image'=>$file_name,
                     'costPrice'=>$request->costPrice,
                     'salePrice'=>$request->salePrice,
                     
                 ]);
                 return response()->json(['code'=>1,'msg'=>'New setup has been saved successfully']);
             }
         }    
      } catch (\Exception $e) {
          dd($e->getMessage());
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
        $data=SetupItem::find($id);
        
        return response()->json(['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
      try {
            //code...
            $setup_id = $request->pid;
            $setupItem= SetupItem::find($setup_id);
            $path = "SetupImages/";

           $validator=\Validator::make($request->all(),[
            'setupname'=>'required|unique:setup_items,pname,'.$setup_id,
            'category'=>'required',
            'unit'=>'required',  
            'brand'=>'required',
            'costPrice'=>'required',
            'salePrice'=>'required',          
            'status'=>'required'
            ],
            [
             'setupname.required'=>'setup name is required',
             'setupname.unique'=>'This setup name is already taken',
             'category.required'=>'Category name  is required',
             'Brand.required'=>'Brand name is required',  
             'unit.required'=>'unit name is required',  
             'costPrice.required'=>'Cost price  is required',
             'salePrice.required'=>'Sale Price is required',         
             
           ]);

         if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
          }
         
         else{
          if ($request->hasFile('imageupdate')){

               
                $file_path =$path.$setupItem->image;
                if($setupItem->image !=null && \Storage::disk('public')->exists($file_path) ){

                    \Storage::disk('public')->delete($file_path);
                    $file = $request->file('imageupdate');
                    $file_name = $request->setupname.'_'.$file->getClientOriginalName();
                    $setupImage = $file->storeAs($path, $file_name, 'public');
                    
                }
                
                
            }    
                 $setupItem->update([
                             'id'=>$request->pid,
                             'pname'=>$request->setupname,
                             'category_id'=>$request->category,
                             'unit_id'=>$request->unit,
                             'brand_id'=>$request->brand,
                             'status'=>$request->status,
                             'user_id'=>Auth::user()->id,
                             'image'=>(!empty($file_name))?$file_name:$setupItem->image,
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
    public function destroy(Request $request, $id)
    {
        $setupItem =SetupItem::find($id);
        $path="\SetupImages";
        $image_path = $path.$setupItem->image;
        
        if(Auth::user()->id !==$setupItem->user_id){
            $request->session()->flash('Fails','You have no permission to deleted setup Item.');
            return redirect(route('setup.index'));

        }
        else{

            if($setupItem->image !==null && \Storage::disk('public')->exists($image_path)){
                \Storage::delete(public_path($image_path));
            }

            $query =$setupItem->delete();
            
            $request->session()->flash('Success','Setup Item deleted Successfully!');
            return redirect(route('setup.index'));
    }
  }
}

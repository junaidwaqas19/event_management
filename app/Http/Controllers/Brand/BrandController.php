<?php

namespace App\Http\Controllers\Brand;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Brand;
use App\Http\Requests\Brand\BrandRequest;
use App\Providers\AppServiceProvider;


class BrandController extends Controller
{
   
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('brand.index')->with('brands',Brand::orderBy('created_at','desc')->get());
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
            'brandname'=> 'required|unique:brands,name',
            'mainType'=>'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
       
        Auth::user()->brand()->create([
            'name'=> $request->brandname,
            'MainType'=> $request->mainType,
            'user_id'=>Auth::User()->id,
        ]);    
        
        
  
       // message s
         return response()->json(['success'=>'Brand Record Saved Successfully']);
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
        return response()->json(Brand::find($id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = \Validator::make($request->all(),[
            'brandname'=> 'required',
            'mainType'=>'required',
            
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }  
        
        $brand =Brand::find($id);

        if(Auth::user()->id!==$brand->user_id){
            return response()->json(['fails'=>'You have no permission to updated this record']);
        }
         
        // call update queries 
         $brand->update([
            'id'=>$id, 
            'name'=> $request->brandname,
            'mainType'=>$request->mainType,
            'user_id'=>Auth::User()->id,
         ]);

          return response()->json(['success'=>'Category record updated successfully!']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
          //  find the record to deleted 
          $brand = Brand::find($id);

          // check user access to deleted 
          if(Auth::user()->id!==$brand->user_id){
              
 
             
             session()->flash('Fails',"You have not right to delete Brand Name");
             return redirect(route('brands.index'));
          }
             $brand->delete();
             session()->flash('Success',"Brand Name deleted Successfully!.");
             return redirect(route('brands.index'));
    }
}

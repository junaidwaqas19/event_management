<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CreateCategoryRequest;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {    
             
        

          return view('mainCategory.index')->with('categories',Category::orderBy('created_at','desc')->get());
                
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
            'categoryname'=> 'required|unique:categories,name',
            'mainType'=> 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
       
        Auth::user()->category()->create([
          'name'=> $request->categoryname,
          'MainType'=>$request->mainType,
          'user_id'=>Auth::User()->id,
      ]);    
      
      

     
       return response()->json(['success'=>'Category Record Saved Successfully']);


      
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
        
         return response()->json(Category::find($id));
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
            'categoryname'=> 'required',
            'mainType'=> 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }  
        
        $category =Category::find($id);

        if(Auth::user()->id!==$category->user_id){
            return response()->json(['fails'=>'You have no permission to updated this record']);
        }
         
        // call update queries 
         $category->update([
            'id'=>$id, 
            'name'=> $request->categoryname,
            'MainType'=>$request->mainType,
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
         $category = Category::find($id);

         // check user access to deleted 
         if(Auth::user()->id!==$category->user_id){
             

            
            session()->flash('Fails',"You have not right to delete the category");
            return redirect(route('cateogries.index'));
         }
            $category->delete();
            session()->flash('Success',"Category Name deleted Successfully!.");
            return redirect(route('cateogries.index'));
        
           
    }
}

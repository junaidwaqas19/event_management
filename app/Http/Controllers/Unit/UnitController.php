<?php

namespace App\Http\Controllers\Unit;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Unit;

use App\Providers\AppServiceProvider;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('unit.index')->with('units',Unit::orderBy('created_at','desc')->get());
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
            'unitname'=> 'required|unique:units,name',
            'mainType'=>'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
       
        Auth::user()->unit()->create([
            'name'=> $request->unitname,
            'MainType'=> $request->mainType,
            'user_id'=>Auth::User()->id,
        ]);    

          return response()->json(['success'=>'Item units added successfully!']);
        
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
        return response()->json(Unit::find($id));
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
            'unitname'=> 'required',
            'mainType'=>'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }  
        
        $unit =Unit::find($id);

        if(Auth::user()->id!==$unit->user_id){
            return response()->json(['fails'=>'You have no permission to updated this record']);
        }
         
        // call update queries 
         $unit->update([
            'id'=>$id, 
            'name'=> $request->unitname,
            'MainType'=> $request->mainType,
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
        $unit = Unit::find($id);

        // check user access to deleted 
        if(Auth::user()->id!==$unit->user_id){
            

           
           session()->flash('Fails',"You have not right to delete Item Unit Name");
           return redirect(route('units.index'));
        }
           $unit->delete();
           session()->flash('Success',"Item Unit Name deleted Successfully!.");
           return redirect(route('units.index'));
    }
}

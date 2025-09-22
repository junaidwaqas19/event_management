<?php

namespace App\Http\Controllers\Hall;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;

use App\Models\Hall;

class HallController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return view('HallSetting.index')->with('halls',Hall::orderBy('created_at','desc')->get());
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
        //dd($request->all());
        // validation for hall 
        $validator = \Validator::make($request->all(),[
            'portionCategory'=> 'required|unique:halls,portionCategory',
            'noOfHalls'=> 'required',
        ]);
        // return message if validation false
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
        // c
        Auth::user()->hall()->create([
          'portionCategory'=> $request->portionCategory,
          'NoOfHalls'=>$request->noOfHalls,
          'user_id'=>Auth::User()->id,
      ]);    
      
        return response()->json(['success'=>'Hall Record Saved Successfully']);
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
        return response()->json(Hall::find($id));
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
        //dd($request->all());

        $validator = \Validator::make($request->all(),[
            'portionCategory'=> 'required',
            'noOfHalls'=> 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }  
        
        $hall =hall::find($id);

        if(Auth::user()->id!==$hall->user_id){
            return response()->json(['fails'=>'You have no permission to updated this record']);
        }
         
        // call update queries 
         $hall->update([
            'id'=>$id, 
            'portionCategory'=> $request->portionCategory,
            'NoOfHalls'=>$request->noOfHalls,
            'user_id'=>Auth::User()->id,
         ]);

          return response()->json(['success'=>'Hall record updated successfully!']);        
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
        $hall = Hall::find($id);

        // check user access to deleted 
        if(Auth::user()->id!==$hall->user_id){
            

           
           session()->flash('Fails',"You have not right to delete the Hall");
           return redirect(route('Hall.index'));
        }
           $hall->delete();
           session()->flash('Success',"Hall Name deleted Successfully!.");
           return redirect(route('Hall.index'));
       
    }
    
    
}

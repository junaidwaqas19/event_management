<?php

namespace App\Http\Controllers\EventVenu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventVenu;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;


class EventVenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view ('venus.index ')->with('venues',EventVenu::OrderBy('created_at','desc')->get());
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
            'venuename'=> 'required|unique:event_venus,venuname',
            
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }

        Auth::user()->eventVenu()->create([
            'venuname'=> $request->venuename,
            'user_id'=>Auth::User()->id,
        ]);

        return response()->json(['success'=>'Event Venue  Saved Successfully']);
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
        return response()->json(EventVenu::find($id));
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
            'venuename'=> 'required|unique:event_venus,venuname',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }  
        
        $venue =EventVenu::find($id);

        if(Auth::user()->id!==$venue->user_id){
            return response()->json(['fails'=>'You have no permission to updated this record']);
        }
         
        // call update queries 
         $venue->update([
            'id'=>$id, 
            'venuname'=> $request->venuename,
            'user_id'=>Auth::User()->id,
         ]);

          return response()->json(['success'=>'Event Venue record updated Successfully!']);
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
       $venue = EventVenu::find($id);

       // check user access to deleted 
       if(Auth::user()->id!==$venue->user_id){
           

          
          session()->flash('Fails',"You have not right to delete the venue");
          return redirect(route('venue.index'));
       }
          $venue->delete();
          session()->flash('Success',"Venue Name deleted Successfully!.");
          return redirect(route('venue.index'));
      
         
      }
    
}

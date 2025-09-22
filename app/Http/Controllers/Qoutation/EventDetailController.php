<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\EventDetail;
use App\Models\Customer;
use App\Models\QoutationEvent;
use Carbon\Carbon;

class EventDetailController extends Controller
{
    
    public function createEvent(Request $request){
        
          //     dd($request->all()) 
        
        $validator = \Validator::make($request->all(),[
            'eventdate'     => 'required',
            'eventperson'   => 'required',
            'venuType'      => 'required',
            'eventtype'     => 'required',
            'eventperson'   => 'required',
            'eventshift'    => 'required',
            'eventtime'     => 'required',
            'eventStatus'   => 'required',
            'customer_id'   => 'required',
        ],[
            'customer_id.required'=>'customer name required',    
        ],);   

       // $indoor = $this->getIndoorInfo($request->eventdate,$request->starttime,$request->endtime,$request->eventHall);
        if($validator->fails()){

             return response()->json(['errors' => $validator->errors()->all()]);           
        }

        else{
            Auth::user()->eventDetail()->create([
                'bookingDate' =>    $request->eventdate,
                'noPerson'    =>    $request->eventperson,
                'venu_id'     =>    $request->venuType,
                'eventType'   =>    $request->eventtype,
                'eventshift'  =>    $request->eventshift,
                'eventtime'   =>    $request->eventtime,
                'Status'      =>    $request->eventStatus,
                'customer_id' =>    $request->customer_id,
                'user_id'     =>    Auth::user()->id,
            ]);
             
           $eventDetail=EventDetail::where('user_id',Auth::user()->id)->latest()->first();
           Auth::user()->QoutationEvent()->create(
            [ 'customer_id'     => $request->customer_id,
              'event_detail_id' => $eventDetail->id,
              'user_id'         => Auth::user()->id,
           ]);  
            if($request->eventtype ==='In Door'){
                
                $eventDetail->halls()->attach($request->eventHall);

            }
            
            //get qoutation number
            
         
          
            
             return response()->json(['success'=>'Event Detail saved successfully!','qoutNo'=>$this->gernerateQoutionNo($eventDetail->qoutationEvent->id)]);
        }
           
    }
    
    public function editEvent($event_id){       
         
          
        return response()->json(
            DB::table('event_details')
            ->join('customers','customers.id','=','event_details.customer_id')
            
            ->where('event_details.id','=',$event_id)
            ->select('customers.cname','customers.customerType','event_details.customer_id','event_details.id',
                     'event_details.bookingDate','event_details.noPerson','event_details.venu_id',
                     'event_details.eventType','event_details.eventShift','event_details.eventTime','event_details.Status')
            ->first()          

        );
    }
    public function eventHall($event_id){
        return response()->json(
            
            DB::table('event_detail_hall')
            ->join('event_details','event_details.id','=','event_detail_hall.event_detail_id')
            ->where('event_detail_hall.event_detail_id','=',$event_id)
            ->select('event_detail_hall.hall_id')
            ->get()
        );
    }

    public function updateEvent(Request $request,$id){
         
        $validator = \Validator::make($request->all(),[
            'eventdate'     =>  'required',
            'eventperson'   =>  'required',
            'venuType'      =>  'required',
            'eventtype'     =>  'required',
            'eventperson'   =>  'required',
            'eventshift'    =>  'required',
            'eventtime'     =>  'required',
            'eventStatus'   =>  'required',
            'customer_id'   =>  'required',
        ],[
            'customer_id.required'=>'customer name required',    
        ],);   

       // $indoor = $this->getIndoorInfo($request->eventdate,$request->starttime,$request->endtime,$request->eventHall);
        if($validator->fails()){

             return response()->json(['errors' => $validator->errors()->all()]);
           
        }
        else{
             $eventDetail = Auth::user()->EventDetail()->find($id); 
            $eventDetail->update([
                'id'            => $request->id,
                'bookingDate'   => $request->eventdate,
                'noPerson'      => $request->eventperson,
                'venu_id'       => $request->venuType,
                'eventType'     => $request->eventtype,
                'eventshift'    => $request->eventshift,
                'eventtime'     => $request->eventtime,
                'Status'        => $request->eventStatus,
                'customer_id'   => $request->customer_id,
                'user_id'       => Auth::id(),
            ]);
             
           
           
            if($request->eventtype ==='In Door'){
                
                $eventDetail->halls()->sync($request->eventHall);

            }
            // Create Qoutation 
            
          
            
            
             return response()->json([$eventDetail->qoutationEvent->qoutNo,'success'=>'Event Detail saved successfully!']);
        }
    }

    public function getEventDetail($mobile_no){
        try {
            //code...           
              
             
             return response()->json(Customer::where('phonenumber',$mobile_no)->first());
        } catch (\Exception $e) {
            //throw ;
                $e->getMessage();
        }

     
    }
    
    public function getCurEventInfo($event_id){
       
        return response()->json(
            $this->getLastEvent($event_id)
        );
    }
    public function getQoutEventInfo($qoutNo){
        $event = QoutationEvent::where('qoutNo',$qoutNo)->first();
        

        return response()->json(['lastRecord'=>$this->getLastEvent($event->event_detail_id)]);
    }
    public function getLastEvent($event_id){
        
        $eventDetail= EventDetail::find($event_id);
        
        // create array for last record event for setup qoutation and food qoutation 
      return  $lastEventRecord=([
            'event_id'          =>  $eventDetail->id,
            'eventType'         =>  $eventDetail->eventType,
            'eventVenu'         =>  $eventDetail->venu->venuname,
            'eventQoutataionNo' =>  $eventDetail->qoutationEvent->qoutNo,
            'eventCustomer'     =>  $eventDetail->customer->cname,
            'eventCustType'     =>  $eventDetail->customer->customerType,
            'eventPerson'       =>  $eventDetail->noPerson,
            'eventDate'         =>  $eventDetail->bookingDate,

       ]);
          
    }
    public function gernerateQoutionNo($id){
        
         $qout_event = QoutationEvent::find($id);
         $qout_event->qoutNo='Q-'.$id;
         $qout_event->save();
         return $qout_event->qoutNo;         
    }
    
     

    
                  
    
    
}

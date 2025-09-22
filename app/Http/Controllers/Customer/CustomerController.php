<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;


class CustomerController extends Controller
{    
    /**
     * index
     *
     * @return void
     */
    public function index(){
        return view('qoutation.index');
    }

        
    /**
     * customerRegistration
     *
     * @param  mixed $request
     * @return void
     */
    /*
    public function customerRegistration(Request $request){
        
        $validator = \Validator::make($request->all(),[
            'customername'=> 'required',
            'emailaddress'=>'required|unique:customers,emailAddress',
            'phone'=>'required|unique:customers,phonenumber',
            'customertype'=>'required',
            'address'=>'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
        else{
             
                Auth::user()->customer()->create([
                     'cname'=>$request->customername,
                     'emailAddress'=>$request->emailaddress,
                     'phonenumber'=>$request->phone,
                     'customerType'=>$request->customertype,
                     'Address'=>$request->address,
                     'user_id'=>Auth::user()->id,                    
                     
                 ]);
                      
                      return response()->json(['success'=>'New Customer Added Successfully',
                                               'lastRecord'=>Auth::user()->customer()->latest()->Where('user_id',Auth::user()->id)->first()]);
                
             
         }

         

         
    }
    public function customerInformation($mobile){
        
        return response()->json(Customer::where('phone',$mobile)->first());
    }
    
    
}

<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * customerRegistration
     *
     * @param  mixed $request
     * @return void
     */
    public function customerRegistration(Request $request){
        
        $validator = \Validator::make($request->all(),[
            'customername'  => 'required',
            'emailaddress'  =>'required|unique:customers,emailAddress',
            'phone'=>'required|unique:customers,phonenumber',
            'customertype'=>'required',
            'address'=>'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
        else{
             
                Auth::user()->customer()->create([
                     'cname'        =>  $request->customername,
                     'emailAddress' =>  $request->emailaddress,
                     'phonenumber'  =>  $request->phone,
                     'customerType' =>  $request->customertype,
                     'Address'      =>  $request->address,
                     'user_id'      =>  Auth::user()->id,                    
                     
                 ]);
                      
                      return response()->json(['success'=>'New Customer Added Successfully',
                                               'lastRecord'=>Auth::user()->customer()->latest()->Where('user_id',Auth::user()->id)->first()]);
                
             
         }

         

         
    }
    
    public function editCustomer($id){
        return response()->json(Customer::find($id));
    }
    

    public function updateCustomer(Request $request, $id){
        $validator = \Validator::make($request->all(),[
            'customername'  =>  'required',
            'emailaddress'  =>  'required',
            'phone'         =>  'required',
            'customertype'  =>  'required',
            'address'       =>  'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }    
        else{
             $customer = Customer::find($id);
                $customer->update([
                     'id'           =>  $id,
                     'cname'        =>  $request->customername,
                     'emailAddress' =>  $request->emailaddress,
                     'phonenumber'  =>  $request->phone,
                     'customerType' =>  $request->customertype,
                     'Address'      =>  $request->address,
                     'user_id'      =>  Auth::user()->id,                    
                     
                 ]);
                      
                      return response()->json(['success'=>'New Customer Added Successfully',
                      'customer'=>$customer]);
        }
    }
}

<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Category;
use App\Models\EventVenu;
use App\Models\QoutationEvent;
use App\Models\EventDetail;
use App\Models\Brand;
use App\Models\Hall;
use App\Models\QoutFoodSale;
use App\Models\QoutSetupSale;
use App\Models\InvoicePayment;
use App\Providers\AppServiceProvider;




class QoutationEventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('qoutation.index')

                 ->with('customers',Customer::OrderBy('id','desc')->get())
                 ->with('halls',Hall::all())
                 ->with('venues',EventVenu::OrderBy('id','desc')->get())
                 ->with('events',EventDetail::OrderBy('id','desc')->get())
                 ->with('foodQout',new QoutFoodSale)
                 ->with('setupQout',new QoutSetupSale)
                 ->with('invoPay', new InvoicePayment)
                 ->with('qoutations',QoutationEvent::OrderBy('id','desc')->get())
                 ->with('foodCate',Category::where('MainType','=','Main Course')->get())
                 ->with('brands',Brand::all());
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
            'customername'=>'required',
            'emailaddress'=>'required',
            'phone'=>'required',
            'customertype'=>'required',
            'address'=>'required',

             ],[
             'customername.required'=>'customer name is required',
             'emailaddress.required' =>'The email address is required',
             'emailaddress.required'=>'The email address must be unique',
             'phone.required'=>'Phone name is required',
             'customertype.required'=>'customertype is required',
             'address.required'=>'Address is required',

           ]);

        if(!$validator->passes()){
             return response()->json(['code'=>0,'error'=>$validator->errors()->toArray()]);
         }else{

                Auth::user()->customer()->create([
                     'cname'=>$request->customername,
                     'emailAddress'=>$request->emailaddress,
                     'phonenumber'=>$request->phone,
                     'customerType'=>$request->customertype,
                     'Address'=>$request->address,
                     'user_id'=>Auth::user()->id,


                 ]);
                 return response()->json(['code'=>1,'msg'=>'New Food has been saved successfully']);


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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


}

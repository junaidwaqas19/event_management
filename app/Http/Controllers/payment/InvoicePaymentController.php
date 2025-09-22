<?php

namespace App\Http\Controllers\payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\QoutFoodSale;
use App\Models\QoutSetupSale;
use App\Models\QoutationEvent;
use App\Models\InvoiceGenerator;
use App\Models\invoicePayment;
use App\Models\EventDetail;
use App\Models\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InvoicePaymentController extends Controller
{
    public function index(){
        

        return view('payment.index')->with('payments',$this->showAll());
    }

    public function InvoiceInfo($qout_No){
        $qoutEvent=QoutationEvent::where('qoutNo',$qout_No)->latest()->first();
        return view('payment.index')
               ->with('qoutEvent',$qoutEvent)
               ->with('payments',$this->paymentDetail($qoutEvent->invoiceGenerator->id))
               ->with('eventAmount',$this->getEventAmount($qoutEvent->id))
               ->with('getPayment', isset($qoutEvent->invoiceGenerator->invoiceNo)? $this->getPaidAmount($qoutEvent->invoiceGenerator->invoiceNo):0);
        
    }
    public function getEventAmount($qoutid){
        $qoutSetup  = new QoutSetupSale;
        $qoutFood  = new QoutFoodSale;
        return ($qoutFood->foodSale($qoutid)+$qoutSetup->setupSale($qoutid))? $qoutFood->foodSale($qoutid)+$qoutSetup->setupSale($qoutid):0.00;
    }
    public function paymentDetail($id){
        return InvoicePayment::where('invoice_generator_id',$id)->orderBy('created_at','desc')->get();
    }
    public function createInvoice(Request $request){

        //dd($request->all());
        $validator = \Validator::make($request->all(),[
            'RecevingDate'=> 'required',
            'PaymentType' => 'required',
            'Amount'      => 'required',
        ]);
         
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }else{
            // find qoutation id 
             $qout = QoutationEvent::latest()->where('qoutNo',$request->qoutNo)->first();
             
            // check if qotation no exits in invoice 
             if(!( InvoiceGenerator::Where('qoutation_event_id',$qout->id)->exists())){
            
            // create invoice no 
                Auth::user()->invoiceGenerator()->create([
                        'qoutation_event_id' => $qout->id,
                        'user_id' => Auth::user()->id,
                ]);
                        
               
             }
             $invoice =invoiceGenerator::where('qoutation_event_id',$qout->id)->first();
             if(!$invoice->invoiceNo){
                    //find the invoice id 
                $invoiceNo = DB::table('invoice_generators')->where('qoutation_event_id','=',$qout->id)->where('user_id','=',Auth::user()->id)->select('id')->first();
                //Auth::user()->invoiceGenerator()->Where('user_id',Auth::user()->id)->where('qoutation_event-id' ,$qout->id)->latest()->first();             
               $this->invoiceNo($invoiceNo->id);  
            }
               // check if pqyment already add 
               if(invoicePayment::where(['invoice_generator_id'=> $invoice->id, 'PaymentTypes' =>$request->PaymentType])->exists()){
                            return response()->json(
                                ['errors' => 'The '.$request->paymentTypes.' already added in invoice',]
                );
                }else{
                        // insert invoice amount
                        Auth::user()->invoicePayment()->create([
                            'invoice_generator_id' => $invoice->id,
                            'Received_Date'        => $request->RecevingDate,
                            'PaymentTypes'         => $request->PaymentType,
                            'Amount'               => $request->Amount,
                        ]);
        
                // return invoice amount
                return response()->json([
                    'success'=>'Payment Received Successfully',                   
                ]);
            }
             
       
        
               
        }
    }


    public function invoiceNo($id){
          
           $invoiceUpdate = InvoiceGenerator::find($id);
           $invoiceUpdate->invoiceNo='INV-'.$id ;
           $invoiceUpdate->save();
           return $invoiceUpdate->invoiceNo;

    }
    public function getInvoicePayments($invoice_no){
             return response()->json(
             DB::table('invoice_payments')
                ->join('invoice_generators','invoice_generators.id','invoice_payments.invoice_generator_id')
                ->where('invoice_generators.invoiceNo','=',$invoice_no)
                ->select('invoice_payments.id','invoice_payments.Received_Date','invoice_payments.paymentTypes','invoice_payments.amount')
                ->get());
            
    }
   
   /*

    public function getPaymentAmount//($invoice_id,$paymentType){
        return   DB::table('invoice_payments')
                     ->where('Invoice_generator_id','=',$invoice_id)
                     ->where('PaymentTypes','=',$paymentType)
                     ->select('Received_Date','amount')
                     ->first();         
    }*/
    
    public function getPaidAmount($invoice_no){
       $paidAmount= DB::table('invoice_payments')
                ->join('invoice_generators','invoice_generators.id','invoice_payments.invoice_generator_id')
                ->where('invoice_generators.invoiceNo','=',$invoice_no)
                ->selectRaw('SUM(invoice_payments.amount) as total')
                ->value('total');
                return isset($paidAmount)? $paidAmount:0.00;
    }
    
    public function deletePayment($id){
        $invoicePayment = InvoicePayment::find($id);
        $invoicePayment ->delete();
        return response()->json(['success'=>'The payment deleted successfully']);
    }

    public function edit($id){
             $payment = InvoicePayment::find($id);
            return response()->json([
                'id'            => $payment->id,
                'customername'  => $payment->invoiceGenerator->qoutationEvent->customer->cname,
                'qoutNo'        => $payment->invoiceGenerator->qoutationEvent->qoutNo,
                'invoiceNo'     => $payment->invoiceGenerator->invoiceNo,
                'ReceivedDate'  => $payment->Received_Date,
                'PaymentTypes'  => $payment->PaymentTypes,
                'amount'        => $payment->Amount, 
                'eventAmount'   => $this->getEventAmount($payment->invoiceGenerator->qoutation_event_id),
                'getPayment'    => $this->getPaidAmount($payment->invoiceGenerator->invoiceNo),
            ]);               
            
    }
    public function update(Request $request){
         
        
        $validator = \Validator::make($request->all(),[
            'RecevingDate'=> 'required',
            'PaymentType' => 'required ',
            'Amount'      => 'required',
        ]);
         
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()]);
        }else{
            if(User::where('id',Auth::user()->id)->exists()){
               $payment = InvoicePayment::find($request->id);                
                        // insert invoice amount
               $payment->update([     
                            'id'                   => $request->id,                     
                            'invoice_generator_id' => $payment->invoice_generator_id,
                            'Received_Date'        => $request->RecevingDate,
                            'PaymentTypes'         => $request->PaymentType,
                            'Amount'               => $request->Amount,
                            'user_id'              => Auth::user()->id, 
                        ]);
                 
                  $this->eventStatuUpdate($payment->invoiceGenerator->qoutation_event_id,$this->getPaidAmount($payment->invoiceGenerator->invoiceNo));
                // return invoice amount
                return response()->json([
                    'success'=>'Payment updated  Successfully',                   
                ]);
            
            }else{
                return response()->json([
                    'errors'=>'Payment  cannot updated',                   
                ]);
            }
       
        
               
        }
    }
    public function eventStatuUpdate($qout_id,$amount){
         $food  = new QoutFoodSale;
         $setup = new QoutSetupSale;

         $eventamount = $food->foodSale($qout_id)+$setup->setupSale($qout_id);
         
         $event = new EventDetail;
         if($amount>=$eventamount){
               $event->Status = 'Finished';
               $event->save();
         }

    }

}

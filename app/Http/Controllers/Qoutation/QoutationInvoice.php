<?php

namespace App\Http\Controllers\Qoutation;

use App\Http\Controllers\Controller;
use PDF;
use Illuminate\Http\Request;
use App\Models\QoutFoodSale;
use App\Models\QoutSetupSale;
use App\Models\QoutationEvent;
use App\Models\InvoiceGenerator;
use App\Models\invoicePayment;

//facades use
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class QoutationInvoice extends Controller{
    private  $token   ="Token";
    private  $Advance ="Advance";
    private  $Final   ="Final";
    private  $Fine    ="Fine";
    public function index(){

        return view('qoutationInvoice.index');
    }
    public function eventInvoice($qout_no){
         $qoutEvent = QoutationEvent::where('qoutNo',$qout_no)->first();
         
         return view('qoutationInvoice.index')
                    ->with('qoutEvents',$qoutEvent)
                    ->with('qoutFoods',QoutFoodSale::where('qoutation_event_id',$qoutEvent->id)->get())
                    ->with('qoutSetups',QoutSetupSale::where('qoutation_event_id',$qoutEvent->id)->get());
                    
                        
    }
    public function pdfInvoice($qout_no){
        $qoutEvent = QoutationEvent::where('qoutNo',$qout_no)->first();
        $data= ([
            'qoutEvents'        => $qoutEvent,
            'qoutFoods'         => QoutFoodSale::where('qoutation_event_id',$qoutEvent->id)->get(),
            'qoutSetups'        => QoutSetupSale::where('qoutation_event_id',$qoutEvent->id)->get(),
            'foodTotalItem'     => $this->countQoutFood($qoutEvent->id),
            'foodTotalAmount'   => $this->sumQoutFood($qoutEvent->id),
            'setupTotalItem'    => $this->countQoutSetup($qoutEvent->id),
            'setupTotalAmount'  => $this->sumQoutSetup($qoutEvent->id), 
            'getPaidAmount'     => isset($qoutEvent->invoiceGenerator->invoiceNo) ? $this->getPaidAmount( $qoutEvent->invoiceGenerator->invoiceNo):0,      
            'InvoicePayment'    => isset($qoutEvent->invoiceGenerator->id)? InvoicePayment::where('invoice_generator_id',$qoutEvent->invoiceGenerator->id)->get():'',
        ]);
      //   return view('qoutationInvoice.pdfInvoice',$data);
     
         $view = view ('qoutationInvoice.pdfInvoice',$data);
         $pdf = PDF::loadHTML($view);
        // pdf filename 
         $fileName ='qoutation-'.$qoutEvent->qoutNo.'-invoice.pdf';
        // store pdf file 
      //   Storage::put('public/pdf/'.$fileName, $pdf->output());
         $pdf = PDF::loadView('qoutationInvoice.pdfInvoice',$data);
        // dd($pdf)
         return $pdf->stream(''.$fileName.'.pdf',array("Attachment" => false));
        
        
    }        

    public function invoiceSummary($qout_no){
        $qoutEvent = QoutationEvent::where('qoutNo',$qout_no)->first();
        
        return response()->json([
            'foodTotalItem'     => $this->countQoutFood($qoutEvent->id),
            'foodTotalAmount'   => $this->sumQoutFood($qoutEvent->id),
            'setupTotalItem'    => $this->countQoutSetup($qoutEvent->id),
            'setupTotalAmount'  => $this->sumQoutSetup($qoutEvent->id), 
            'TotalPaidAmount'   => $this->getPaidAmount($qoutEvent->invoiceGenerator->invoiceNo),
            
        ]);
    }

    public function countQoutFood($qout_id){
        return DB::table('qout_food_sales')->where('qoutation_event_id',$qout_id)->distinct()->count('food_item_id');
    }
    public function sumQoutFood($qout_id){
        return DB::table('qout_food_sales')->where('qoutation_event_id',$qout_id)->selectRaw('SUM(salePrice * qunatity) as total')->value('total');
    }

    public function countQoutSetup($qout_id){
        return DB::table('qout_setup_sales')->where('qoutation_event_id',$qout_id)->distinct()->count('setup_item_id');
    }
    public function sumQoutSetup($qout_id){
        return DB::table('qout_setup_sales')->where('qoutation_event_id',$qout_id)->selectRaw('SUM(salePrice * qunatity) as total')->value('total');
    }
    public function getPaidAmount($invoice_no){
        return DB::table('invoice_payments')
                 ->join('invoice_generators','invoice_generators.id','invoice_payments.invoice_generator_id')
                 ->where('invoice_generators.invoiceNo','=',$invoice_no)
                 ->selectRaw('SUM(invoice_payments.amount) as total')
                 ->value('total');
                 
     }
    public function getInvoicePayments($invoice_no){
        
          
        return response()->json(

        DB::table('invoice_payments')
           ->join('invoice_generators','invoice_generators.id','invoice_payments.invoice_generator_id')
           ->where('invoice_generators.invoiceNo','=',$invoice_no)
           ->select('invoice_payments.id','invoice_payments.Received_Date','invoice_payments.paymentTypes','invoice_payments.amount')
           ->get());
       
    }    
    
    
}



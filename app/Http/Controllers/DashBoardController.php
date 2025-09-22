<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EventDetail;
use App\Models\InvoiceGenerator;
use App\Models\InvoicePayment;
use App\Models\QoutationEvent;
use App\Models\Category;
use App\Models\Brand;
use App\Models\FoodItem;
use App\Models\SetupItem;
class DashBoardController extends Controller
{
  
    public function index(){
    
        return view('dashboard.index')
               ->with('summary', (int) $this->TotalSale())
               ->with('MonthlySale',(int) $this->monthlySale())
               ->with('TotalEvent', EventDetail::where('Status','Finished')->count('id'))
               ->with('MonthlyEvent',EventDetail::where('Status','Finished')->whereMonth('bookingDate',Carbon::now()->month())->count('id'))
               ->with('TotalFood' ,(int) $this->TotalFood())
               ->with('MonthlyFood',(int) $this->monthlyFood())
               ->with('TotalSetup',(int) $this->TotalSetup())
               ->with('MonthlySetup',(int) $this->monthlySetup())
               ->with('IndoorEvent', EventDetail::whereDate('bookingDate',Carbon::now())->where('eventType','In Door')->get())
               ->with('OutDoorEvent',EventDetail::whereDate('bookingDate',Carbon::now())->where('eventType','Out Door')->get())
               ->with('CustomerLocation', EventDetail::whereDate('bookingDate',Carbon::now())->where('eventType','CustomerLocation')->get())
               // data setting
               ->with('category',Category::count())
               ->with('foodItem',FoodItem::count())
               ->with('setupItem',SetupItem::count())
               ->with('brand',Brand::count());

  }
  public function TotalSale(){

    return     DB::table('invoice_payments')
                ->join('invoice_generators','invoice_generators.id','invoice_payments.invoice_generator_id')
                ->join('qoutation_events','qoutation_events.id','=','invoice_generators.qoutation_event_id')
                ->join('event_details','event_details.id','=','qoutation_events.event_detail_id')
                ->where('event_details.Status','=','Finished')
                ->sum('invoice_payments.Amount');   
       
  }
  public function TotalFood(){
                 return   DB::table('qout_food_sales')
                          ->join('qoutation_events','qoutation_events.id','=','qout_food_sales.qoutation_event_id')
                          ->join('event_details','event_details.id','=','qoutation_events.event_detail_id')
                          ->where('event_details.Status','=','Finished')
                          ->selectRaw('SUM(qout_food_sales.SalePrice * qout_food_sales.qunatity) as total ')
                          ->value('total');                  
                               

  } 
  public function TotalSetup(){
                return   DB::table('qout_setup_sales')
                        ->join('qoutation_events','qoutation_events.id','=','qout_setup_sales.qoutation_event_id')
                        ->join('event_details','event_details.id','=','qoutation_events.event_detail_id')
                        ->where('event_details.Status','=','Finished')
                        ->selectRaw('SUM(qout_setup_sales.SalePrice * qout_setup_sales.qunatity) as total ')
                        ->value('total');
  }
 public function monthlySale(){
        return       DB::table('invoice_payments')
                    ->join('invoice_generators','invoice_generators.id','invoice_payments.invoice_generator_id')
                    ->join('qoutation_events','qoutation_events.id','=','invoice_generators.qoutation_event_id')
                    ->join('event_details','event_details.id','=','qoutation_events.event_detail_id')
                    ->where('event_details.Status','=','Finished')
                    ->whereMonth('event_details.bookingDate',Carbon::now()->month())
                    ->sum('invoice_payments.Amount');

 }
  public function monthlyFood(){
        return   DB::table('qout_food_sales')
                ->join('qoutation_events','qoutation_events.id','=','qout_food_sales.qoutation_event_id')
                ->join('event_details','event_details.id','=','qoutation_events.event_detail_id')
                ->where('event_details.Status','=','Finished')
                ->whereMonth('event_details.bookingDate',Carbon::now()->month())
                ->selectRaw('SUM(qout_food_sales.SalePrice * qout_food_sales.qunatity) as total ')
                ->value('total');                  

  }
  public function monthlySetup(){
    return   DB::table('qout_setup_sales')
            ->join('qoutation_events','qoutation_events.id','=','qout_setup_sales.qoutation_event_id')
            ->join('event_details','event_details.id','=','qoutation_events.event_detail_id')
            ->where('event_details.Status','=','Finished')
            ->whereMonth('event_details.bookingDate',Carbon::now()->month())
            ->selectRaw('SUM(qout_setup_sales.SalePrice * qout_setup_sales.qunatity) as total ')
            ->value('total');
  }
 
}

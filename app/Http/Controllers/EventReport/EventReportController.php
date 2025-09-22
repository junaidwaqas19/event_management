<?php

namespace App\Http\Controllers\EventReport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InvoiceGenerator;
use App\Models\QoutFoodSale;
use App\Models\QoutSetupSale;
use App\Models\EventDetail;

class EventReportController extends Controller
{
    public function index(){
        return view('report.index')
               ->with('reports',InvoiceGenerator::all())
               ->with('foodQout',new QoutFoodSale)
               ->with('setupQout',new QoutSetupSale)
               ->with('Event', new Eventdetail);

    }
}

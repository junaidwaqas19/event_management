@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
<!--Qoutation Event-->

<section class="main-header shadow-sm rounded  p-2 d-flex justify-content-between bg-dark text-white" id="main-header">
  <h3> <i class="fas fa-file-invoice    "></i> Invoice Report</h3>
</section>

<section class="m-2 p-2">
   <div class="table-responsive">
     <table class="table table-light" id="datatable">
       <thead class="thead-light">
         <tr>
           <th> </th>
           <th>Customer Name</th>
           <th>Event Type </th>
           <th>Qout No</th>
           <th>Invoice No</th>
           <th>Event Date</th>
           <th>Event Month</th>
           @if (Auth::user()->isAdmin())
           <th>Food Cost</th>
           @endif

           <th>Food Sale </th>

           @if (Auth::user()->isAdmin())
           <th>Setup Cost</th>'
           @endif

           <th>Setup Sale</th>

           @if (Auth::user()->isAdmin())
           <th>Total Cost</th>
           @endif

           <th>Total Sale</th>

           @if (Auth::user()->isAdmin())
           <th>Total Profit</th>
           <th>Total Ratio</th>
           @endif




         </tr>
       </thead>
       <tbody>
         @foreach ($reports as $report)
            <tr>

              <td> <input type="hidden" name="{{ $report->id }}"></td>
              <td>{{$report->qoutationEvent->customer->cname}}</td>
              <td>{{$report->qoutationEvent->eventDetail->eventType}}</td>
              <td>{{$report->qoutationEvent->qoutNo}}</td>
              <td>{{$report->invoiceNo}}</td>
              <td>{{$report->qoutationEvent->eventDetail->bookingDate }}</td>
              <td>{{$Event->monthDate($report->qoutationEvent->eventDetail->bookingDate)}}</td>
              @if (Auth::user()->isAdmin())
              <td class="text-end">{{($foodQout->foodCost($report->qoutation_event_id) !=="")? number_format($foodQout->foodCost($report->qoutation_event_id),2):'0.00' }}
              @endif

               <td class="text-end">{{(($foodQout->foodSale($report->qoutation_event_id)) !=="")? number_format($foodQout->foodSale($report->qoutation_event_id),2):'0.00'}}</td>
              @if (Auth::user()->isAdmin())
               <td class="text-end">{{(($setupQout->setupCost($report->qoutation_event_id)) !=="")? number_format($setupQout->setupCost($report->qoutation_event_id),2):'0.00'}}</td>
              @endif

              <td class="text-end">{{(($setupQout->setupSale($report->qoutation_event_id)) !=="")? number_format($setupQout->setupSale($report->qoutation_event_id),2):'0.00'}}</td>
              @if (Auth::user()->isAdmin())
              <td class="text-end">{{ number_format($foodQout->foodCost($report->qoutation_event_id)+$setupQout->setupCost($report->qoutation_event_id),2) }}</td>
              @endif

              <td class="text-end">{{ number_format($foodQout->foodSale($report->qoutation_event_id)+$setupQout->setupSale($report->qoutation_event_id),2)}}</td>


              @if (Auth::user()->isAdmin())
              <td class="text-end">{{ number_format($foodQout->foodProfitRatio($report->qoutation_event_id)+$setupQout->setupProfitRatio($report->qoutation_event_id),2)}}</td>
                <td>{{round(((($foodQout->foodProfitRatio($report->qoutation_event_id)+$setupQout->setupProfitRatio($report->qoutation_event_id))/
                  ($foodQout->foodSale($report->qoutation_event_id)+$setupQout->setupSale($report->qoutation_event_id)))*100),).'%' }}</td>

              @endif


         @endforeach

       </tbody>

     </table>
   </div>
</section>

@endsection

@section('scripts')
<!--
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.2/js/jquery.dataTables.js"defer></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>-->
<script src="{{ asset('plugin/DataTables/datatables.min.js') }}"></script>

<script>
$(window).on('load'. function (){
    $('#datatable').DataTable();
});



</script>
@endsection


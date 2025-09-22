@extends('layouts.app')
@section('styles')
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>
@endsection
@section('contents')
<!--Qoutation Event-->

<section class="main-header shadow-sm rounded m-4 p-4 d-flex justify-content-between" id="main-header">
  <h3>Qoutation Invoice</h3>
  <div class="d-flex justify-content-space bg-dark text-white">
      
      <a  href="{{route('PDFInvoice',$qoutEvents->qoutNo) }}" target="_blank" id="pdf-print"     class="btn btn-danger m-1"> <i class="fas fa-file-pdf"></i> PDF Print</a>
      
      <a  href="{{route('invoiceInfo',$qoutEvents->qoutNo) }}"id="add-payment-detail" class="btn btn-primary m-1">Add Payment</a>
  </div>
  
</section>
<section>
  
  
</div>
</section>

<section id="qoutation-table " class="m-4 p-4 ">
      <div class="row qoutation-invoice border_outline m-3 ">
        <div class="col-lg-12  my-4 ">
          <div class="row ">
            <div class="col-lg-6">
              <div class="log align-items-left ">
                <img class="img-circle"src="logo.jpg" width="15%" alt="">
  
              </div>
              <div class="invoice-no" id="invoice-no">
                    <h3 class="text-heading">Invoice No</h3>
                    <p id="invoice-event-no">{{ isset($qoutEvents->invoiceGenerator->invoiceNo)? $qoutEvents->invoiceGenerator->invoiceNo : '' }}</p>
              </div>
              </div>
            
            <div class="col-lg-6 d-flex flex-row-reverse">
              <div class="qoutationNo ">
                <h3 class="text-heading">Qoutation No</h3>
                <p id="Qout-event-id">{{ $qoutEvents->qoutNo }}</p>
              </div>
            </div>
          </div>
        </div>
          <div class="col-lg-6 p-4 ">
            <h4 class="text-heading">Customer Information</h4>
            <div class="customr-info d-flex flex-column">
               <span>{{$qoutEvents->customer->cname}}</span>
               <span>{{$qoutEvents->customer->Address}}</span>
               <span>{{$qoutEvents->customer->phonenumber}}</span>
               <span>{{$qoutEvents->customer->emailAddress}}</span>
            </div>
              
          </div>
          <div class="col-lg-6 p-4 text-start  ">
  
            <h4 class="text-heading">Event Info</h4>
            <div class="event d-flex flex-row  ">
              <div class="event-heading d-flex flex-column ">
  
                <span>Event Date:</span>
                <span>No Of Person:</span>
                <span>Event Type:</span>
              </div>
              <div class="event-laravInfo d-flex flex-column p-0 m-0">
                <span >{{$qoutEvents->eventDetail->bookingDate}}</span>
                <span >{{$qoutEvents->eventDetail->noPerson}}</span>
                <span >{{$qoutEvents->eventDetail->eventType}}</span>
              </div>
              
              
            </div>  
            
  
          </div>
          <div id="qoutation-item-detail" class="qoutation-item-detail table-responsive">
            <table class="table ">
              <thead  class="border_outline">
                <th class="text-heading">SrNo</th>
                <th class="text-heading">Item Name</th>
                <th class="text-heading">Unit</th>     
                <th class="text-heading">Quantity</th>
                <th class="text-heading">Total Amount</th>             
              </thead>                 
              <tbody>
                
                <?php $n=1;$t=1;?>
                  @if ($qoutFoods !=="")
                  <tr><td colspan="4"><h3>Food Item</h3></td><td></td></tr>
                  @foreach ($qoutFoods as $qoutFood)
                   
                     <tr>
                      <td>{{$n++ }}</td>  
                      <td>{{$qoutFood->foodItem->pname }}</td>
                      <td>{{$qoutFood->unit }}</td>
                      <td>{{$qoutFood->qunatity }}</td>
                      <td colspan='{{$t++ }}'></td>
                     </tr> 
                  @endforeach
                       
                                               
                  @endif      
                  @if ($qoutSetups!=="")
                    <tr id="foodTotal" class="d-none text-end"><td colspan="5"><h5>Total Amount</h5></td ><td id="foodAmount"></td></tr>
                    <tr><td colspan="4"><h3>Setup Item</h3></td><td></td></tr>
                  @foreach ($qoutSetups as $qoutSetup)
                   
                  <tr>
                   <td>{{$n++ }}</td>  
                   <td>{{$qoutSetup->SetupItem->pname }}</td>
                   <td>{{$qoutSetup->unit }}</td>
                   <td>{{$qoutSetup->qunatity }}</td>
                   <td colspan='{{$t++ }}'></td>
                  </tr> 
                  @endforeach
                  <tr id="setupTotal" class="d-none text-end"><td colspan="5"><h5 >Total Amount</h5></td><td id="setupAmount"></td></tr>
            @endif     
              </tbody>  
            </table>    
            
              
             
     
            <div class="row border_outline ">
              <div class=" col-xs-12 col-sm-10 col-md-8 col-lg-8 ">
                <div class="terms-condition  ">
                  <h4 class="text-heading">Terms & Condition</h4>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Odit nostrum dolorum dolore.</p>
      
                </div>
              </div>
              <div class="col-xs-4 col-sm-6 col-md-4 col-lg-4 ">
                <div id="invoice-amount d-flex justify-content-around-sm m-0">
                 
                  <table>
                    <tbody>
                      <tr class="border">
                        <td  id="summary-head" class="text-start " style="width:600px !important;"><h5>Total Amount</h5></td>
                        <td   class="text-end pt-2 " style="width:300px !important;"><p id="invoiceTotal"></p></td>
                      </tr>
                    </tbody>
                  </table>
                  
                </div>
                <div class=" table-responsive-xxl ">
                   <table class="table table-bordered" id="invoice-payments">
                    <tbody>
                    </tbody>   
                   </table>
                </div>
                <div class="balance">
                  <table>
                    <tbody>
                      <tr class="border">
                        <td   id="summary-head" class="text-start " style="width:600px !important;" ><h5>Total Balance</h5> </td>
                        <td  id="invoiceTotal" class="text-end pt-2" style="width:300px !important;"><p id="amount-balance"></p></td>
                      </tr>
                    </tbody>
                  </table>
                     
                </div>
              
            </div>
          </div>  
      </div>
        
</section>




@endsection
@section('scripts')
<script>
  $(window).on('load',function(){
     
     
      var qoutNo = $('#Qout-event-id').text(); 
      
     // route to get invoice amount summary
      routename="{{ route('invoiceSummary','id') }}"
     $.ajax({
          url:routeUrl(routename,qoutNo),
          type:'get',
          dataType:'JSON',
          time:100,
          success:function(data){
                 console.log(data);
                    
                    
                    var result;
                    result =getNum(parseInt(data.foodTotalAmount))+getNum(parseInt(data.setupTotalAmount));
                                       
                    console.log(result);

                    var balance = result-getNum(parseInt(data.TotalPaidAmount));
                    
                    console.log(balance);
                if(data.setupTotalAmount!="" && data.foodTotalAmount !=""){
                  
                  // Food Total Amount
                   $('#foodTotal').removeClass('d-none');                    
                   $('#foodAmount').text(data.foodTotalAmount);

                   // Setup
                   $('#setupTotal').removeClass('d-none');                    
                   $('#setupAmount').text(data.setupTotalAmount);                    
                                            
                       
                   $('#invoiceTotal').text(result.toFixed(2));
                  
                   
                }
                else if(data.setupTotalAmount !=="" && data.foodTotalAmount ==""){
                      
                  $('#invoiceTotal').text(data.setupTotalAmount);
                  
                  
                }
                else{
                  $('#invoiceTotal').text(data.foodTotalAmount);
                  
                  
                  
                }
                
                $('#amount-balance').text(balance.toFixed(2));
                
                 invoicePaymentDetails ($('#invoice-event-no').text());
                 
                
                

          },
            
     });
       
     console.log($('#invoice-event-no').text());
    
  });
$('body').on('click','#add-payment-detail',function(){

  
  var routename = "{{ route('getInvoicePayments','id') }}";
  var invoice_no =$('#invoice-event-no').text();

  $('.alert-success, .alert-danger').hide();
  if(invoice_no !==""){

  
        $.ajax({
              url:routeUrl(routename,invoice_no),
              method:'get',
              dataType:'json',
              time:100,
              success:function(data){
                 console.log(data);
                 $('tr,td,.payment-record').remove();
                  $.each(data,function(index,value){
                    tr_str="<tr>"+            
                      
                      
                      "<td class='text-start  payment-record'>"+value.Received_Date +"</td>"+
                      "<td class='text-start  payment-record'>"+value.paymentTypes +"</td>"+
                      "<td class='text-end    payment-record'>"+value.amount +"</td>"+
                      "<td class='text-end    payment-record'><a id='delete-payment' href="+ value.id +" class='btn btn-danger'><i class='fas fa-trash'></i></a></td>"+
                      "</tr>";
                        
                    $('#invoice-payments-details tbody').append(tr_str);
                  });
                  $('#invoice-payment-detail').modal('show');           
              },
        });
      }
      else{
        $('#invoice-payment-detail').modal('show');
      }
   
});
$('body').on('click','#delete-paymnet',function(){
   var delete_id = $(this).attr('href');
    console.log(delete_id);
   var routename ="{{route('deletePayment','id') }}";
   console.log(delete_id);
   $.ajax({
        url :routeUrl(routename,delete_id),
        method:'get',
        dataType:'json',
        success:function(data){
           if(data.success){
             $('.alert-success').show();
             $('.alert-success').append('<strong><li>'+data.success+'</li></strong>');

           }
           else{
             $('#invoice-payment-detail .alert-success').text(data.errors);
           }
           
        },
   });
});
$('body').on('click','#invoice-Payment', function(){
   //create route for inovice-no
  $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
  });
  $.ajax({
          url:"{{ route('createInvoice') }}",
          method:'post',
          data:{
            qoutNo :$('#Qout-event-id').text(),
            RecevingDate : $('#paymentDate').val(),
            PaymentType : $('#invoice-PaymentType').val(),
            Amount       : $('#invoice-Amount').val(),
          },
          type:'json',
          success:function(data){
               $('#invoice-event-no').text(data.invoice_no);
          },
  }); 
  
});
function getNum(val) {
   if (isNaN(val)) {
     return 0;
   }else{
    return parseInt(val);
   }
   
   
}
function invoicePaymentDetails(invoice_no){
    var routename = "{{ route('getInvoicePayments','id') }}";
        
  $.ajax({
        url:routeUrl(routename,invoice_no),
        method:'get',
        dataType:'json',
        time:100,
        success:function(data){
            $.each(data,function(index,value){
              tr_str="<tr>"+            
                
                
                "<td class='text-start border'>"+value.Received_Date +"</td>"+
                "<td class='text-start border'>"+value.paymentTypes +"</td>"+
                "<td class='text-end   border'>"+value.amount +"</td>"+
                
                "</tr>";
                  
              $('#invoice-payments tbody').append(tr_str);
            })
                      
        },
  });

}


function routeUrl(routename,id){
    let url = routename;
    url = url.replace('id', id);
    console.log(url);
    return url;
}
</script>
    
             
@endsection
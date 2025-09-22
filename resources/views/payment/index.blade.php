@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
 <!--Qoutation Event-->

    <section class="main-header shadow-sm rounded mb-2 p-1 d-flex justify-content-between bg-dark text-white" id="main-header">
    <h5 class="mb-2"><span class="me-2"><i class="fas fa-money-bill    "></i></span>
                    <span>Payment</span></h5>
    <div class="d-flex justify-content-space bg-dark text-white">

        <button  id="pdf-print"     class="btn btn-danger m-1">Invoice Payment</button>
        <button id="add-payment-detail" class="btn btn-primary m-1">PDF Print</button>
    </div>

    </section>
    <section class="invoice-payment">
    <div class="message">
        <div class="alert alert-success text-success">

        </div>
        <div class="alert alert-errors text-danger ">

        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 m-1">
        <div class="card ">
            <div class="card-body">
            <div class="d-flex justify-content-between">
                <table class="table  table-responsive">
                    <thead class="thead-light">
                    <tr>
                        <th>Customer Name</th>
                        <th>Qoutation Number</th>

                        <th>Invoice Number</th>

                        <th>Invoice Amount</th>

                        <th>Amount Received</th>

                        <th>Balance</th>

                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        @if (isset($qoutEvent))
                    <td id="qout-cname">{{isset($qoutEvent->customer->cname) ? $qoutEvent->customer->cname :''}}</td>
                    <td id="qout-no" style="margin-left:3rem !important;" >{{isset($qoutEvent->qoutNo) ? $qoutEvent->qoutNo :''}}</td>
                    <td id="qout-inv"style="margin-left:6rem !important;" >{{isset($qoutEvent->invoiceGenerator->invoiceNo) ? $qoutEvent->invoiceGenerator->invoiceNo :''}}</td>
                    <td id="qout-amount">{{number_format($eventAmount,2)  }}</td>
                    <td id="qout-paid">{{number_format ($getPayment,2) }}</td>
                    <td id="qout-balance">{{number_format($eventAmount-$getPayment,2) }}</td>
                    @else
                    <td id="customername" style="margin-left:3rem !important;"></td>
                    <td id="Qout-event-id" style="margin-left:6rem !important;"></td>
                    <td id="invoice-no"></td>
                    <td id="event-Amount"></td>
                    <td id="paid-Amount"></td>
                    <td id="balance-Amount"></td>

                    @endif
                    </tr>
                    </tbody>

                </table>





            </div>

            </div>
        </div>
        </div>
        <div class="col-lg-8 m-1 ">
        <div class="card  p-1">
            <div class="add-payment d-flex justify-content-between">
            <div class="form-group m-1">
                <input id="editPayment_id" class="form-control" type="hidden" name="editPayment_id" value="">
                <label for="">Payment Date</label>
                <input type="date" name="paymentDate" id="paymentDate" class="form-control form-control-sm" >
            </div>
            <div class="form-group m-1">
                <label for="my-select"> Payment Type</label>
                <select id="invoice-PaymentType" class="form-control form-control-sm" name="invoice-PaymentType">
                <option>Select Payment Type</option>
                <option value="Token">Token</option>
                <option value="Advance">Advance</option>
                <option value="Final">Final</option>
                <option value="Fine">Fine</option>
                </select>
            </div>
            <div class="form-group m-1">
                <label for="">Amount</label>
                <input type="decimal" name="invoice-Amount" id="invoice-Amount" class="form-control form-control-sm" >
            </div>

            </div>
        </div>
        </div>
        <div class="col-lg-3   p-1 ">
            <div class=" ">
            <div class="form-group ">
                <button  id="invoice-Payment"class="btn btn-primary btn-sm m-1 form-control ">Add Payment</button>
            </div>
            <div class="form-group ">
                <button  id="update-payment"class="btn btn-success btn-sm m-1 form-control ">Update Payment</button>
            </div>
            </div>
        </div>
    </div>


    </section>
    <section class="m-2 p-2">
    <div class="table-responsive">
        <table class="table table-light" id="datatable">
        <thead class="thead-light">
            <tr>
            <th></th>
            <th>Customer Name</th>
            <th>Invoice No</th>
            <th>Qoutation No</th>
            <th>Receved Date</th>
            <th>Payment Type</th>
            <th>Received Amount</th>
            <th>Received By</th>
            <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>

                <td> <input type="hidden" name="{{ $payment->id }}"></td>
                <td>{{$payment->invoiceGenerator->qoutationEvent->customer->cname }}</td>
                <td>{{$payment->invoiceGenerator->invoiceNo }}</td>
                <td>{{$payment->invoiceGenerator->qoutationEvent->qoutNo}}</td>
                <td>{{$payment->Received_Date}}
                <td>{{$payment->PaymentTypes }}</td>
                <td class="text-end">{{$payment->Amount }}</td>
                <td>{{$payment->user->name }}</td>
                <td colspan="2" class="d-flex justify-content-between"><a href="{{route('eventInvoice',$payment->invoiceGenerator->qoutationEvent->qoutNo) }}" class="btn "> <i class="fas fa-file-invoice    "></i></a>
                <a id="delete-payment"data-id="{{ $payment->id }}" class="btn "><i class="fas fa-trash text-danger" ></i></a>
                <a id="edit-payment"data-id="{{ $payment->id }}" class="btn"><i class="fas fa-edit  text-success"  ></i></a></td>
                </tr>
            @endforeach

        </tbody>

        </table>
    </div>
    </section>
    <section>


      <div class="modal" tabindex="-1" id="invoice-payment-message">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Payment Detail</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">




            </div>
          </div>
        </div>
      </div>
</section>
@endsection

@section('scripts')
<!--
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.2/js/jquery.dataTables.js"defer></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>-->
<script src="{{ asset('plugin/DataTables/datatables.min.js') }}"></script>

<script>
$(window).on('load',function(){
    //$('.alert-success').hide();
    $('.alert-errors').hide();

});
var message=".message";
$(document).ready(function(){


  $('body').on('click','#delete-payment',function(){
    var delete_id = $(this).data('id');
      console.log(delete_id);
    var routename ="{{route('deletePayment','id') }}";
    console.log(delete_id);
    $.ajax({
          url :routeUrl(routename,delete_id),
          method:'get',
          dataType:'json',
          success:function(data){
              if(data.errors) {

                        $.each(data.errors, function(key, value) {
                            $('.alert-danger').show();
                            $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                    });
                  }
                    else {
                        $('.alert-danger').hide();
                        $('.alert-success').show();
                        $('.alert-success').append('<strong><li>'+data.success+'</li></strong>');
                        $('#datatable').DataTable();

                        setInterval(function(){

                            $('.alert-success').hide();


                            location.reload(true);

                        }, 2000);
                    }










            },
    });
  });
  $(document).ready(function(){
    $('#datatable').DataTable();
  })
  $('body').on('click','#invoice-Payment', function(e){
    e.preventDefault();
    console.log($('#invoice-PaymentType').val());
    $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
    });
    $.ajax({
            url:"{{ route('createInvoice') }}",
            method:'post',
            data:{
              qoutNo :(($('#Qout-event-id').text())!=="") ?$('#Qout-event-id').text():$('#qout-no').text() ,
              RecevingDate : $('#paymentDate').val(),
              PaymentType : $('#invoice-PaymentType').val(),
              Amount       : $('#invoice-Amount').val(),
            },
            type:'json',
            success:function(data){


              if(data.errors) {
                        $('.alert-create').html('');
                        $.each(data.errors, function(key, value) {
                            $('.alert-danger').show();
                            $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                    });
                  }
                    else {
                        $('.alert-danger').hide();
                        $('.alert-success').show();
                        $('.alert-success').append('<strong><li>'+data.success+'</li></strong>');
                        $('#datatable').DataTable();

                        setInterval(function(){

                            $('.alert-success').hide();


                            location.reload();

                        }, 2000);
                    }






            },
    });

  });
  var edit_id
  $('body').on('click','#edit-payment',function(e){
    e.preventDefault();
      edit_id = $(this).data('id');
      var routename ="{{ route('editPayment','id') }}";

      $.ajax({
              url:routeUrl(routename,edit_id),
              method:'get',
              dataType:'json',
              success:function(data){
                console.log(data);
                $('input[name="editPayment_id"]').val(data.id);
                $('#customername').text(data.customername);
                $('#Qout-event-id').text(data.qoutNo);
                $('#invoice-no').text(data.invoiceNo);
                $('#paymentDate').val(data.ReceivedDate);
                $('select[name="invoice-PaymentType"]').val(data.PaymentTypes);
                $('#invoice-Amount').val(data.amount);
                $('#event-Amount').text(data.eventAmount.toFixed(2));
                $('#paid-Amount').text(data.getPayment);
                var result = data.eventAmount.toFixed(2) - data.getPayment;
                $('#balance-Amount').text(result.toFixed(2));
              },

      });


  });

  $('body').on('click','#update-payment',function(e){
    routename ="{{ route('updatePayment','id') }}";
    update = $('#editPayment_id').val();
    $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
    });
    $.ajax({
            url: routeUrl(routename,update),
            method:'put',
            data:{

              RecevingDate : $('#paymentDate').val(),
              PaymentType  : $('#invoice-PaymentType').val(),
              Amount       : $('#invoice-Amount').val(),
            },
            type:'json',
            success:function(data){
              if(data.errors) {
                        $('.alert-create').html('');
                        $.each(data.errors, function(key, value) {
                            $('.alert-danger').show();
                            $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                    });
                  }
                    else {
                        $('.alert-danger').hide();
                        $('.alert-success').show();
                        $('.alert-success').append('<strong><li>'+data.success+'</li></strong>');
                        $('#datatable').DataTable();

                        setInterval(function(){

                            $('.alert-success').hide();


                            window.location.reload();

                        }, 2000);
                    }










            },
    });

  });
});
function routeUrl(routename,id){
    let url = routename;
    url = url.replace('id', id);
    console.log(url);
    return url;
}
</script>

@endsection


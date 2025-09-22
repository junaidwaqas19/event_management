@extends('layouts.app')
@section('styles')
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>
@endsection
@section('contents')
    <div class="row p-4">
                         @if (Session::get('Success'))
                              <div class=" text-center alert alert-success">
                                  {{ Session::get('Success') }}
                              </div>
                          @elseif(Session::get('Fails')) 
                          
                              <div class="alert alert-danger">
                                  {{Session::get('Fails') }}
                              </div>
                          @else
                              
                         @endif
     <div class="col-12">
           
       <p class="text-muted">Main Customer</p>
                       
     </div>
    <div class="col-12 m-1">
           
        <!-- Button trigger modal -->
       <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
          Add Customer 
       </button>
                       
     </div>

     <div class="col-lg-12">
       <div class="card">
           <div class="card-body">
               <h5 class="card-title text-center">Customer Record</h5>
            <div class="Customer-records table-responsive"> 
               <table class="table table-bordered table-sm" id="datatable" >
           
                  <thead class="thead-light mt-3 p-3 border">
                    <tr>
                      <th></th>
                      <th>Customer Name</th>
                      <th>Email Address</th>
                      <th>Phone No</th>
                      <th>Customer Type</th>
                      <th>Address</th>
                      <th class="text-center">Action</th>
                    </tr>
                   </thead>
                 <tbody>
                 @foreach ($customers as $customer)
                     
                 
                    <tr>
                        <td><input class="form-control" type="hidden" name="" value="{{$customer->id}}"> </td>
                        <td>{{$customer->cname}}</td>
                        <td>{{$customer->emailAddress}}</td>
                        <td>{{$customer->user->name}}</td>
                        <td colspan="2">
                         <div class="d-flex justify-content-sm-between p-2">
                            
                            <button type="button" class="btn btn-success m-2" data-id="{{$customer->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                              <i class="fas fa-edit text-success text-white "></i>
                           </button>
                            <button type="button" class="btn btn-danger m-2" data-id="{{$customer->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
                              <i class="fas fa-trash  text-white "></i>
                            </button>
                            
                            
                         </div>   
                        </td>
                        
                    </tr>
                 @endforeach
                  </tbody>
                  
               </table>
              
                  
               
        
            </div>
      
      
         
       </div>
     
    </div>

    <!--Create Modal-->

   


    <!--Edit Modal-->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editModalLabel">Edit Customer</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
          <div class="modal-body">
            <div class="alert alert-danger alert-error-edit alert-dismissible fade show" role="alert" style="display: none;">
              
          </div>
            <div class="alert alert-success alert-success-edit alert-dismissible fade show" role="alert" style="display: none;">
              
              
          </div>
            <div class="card">
              
               <div class="card-body">
                  
                <div class="form-group m-2 " id="editid">
                  
                  <input id="editCustomer_id" class="form-control" type="hidden" name="Customer_id" value="">
                </div>                   
                                            
                     <div class="form-group m-2">
                         <label for="Customer">Customer Name</label>
                         <input id="Customername" class="form-control form-control-sm" type="text" name="Customername">
                     </div>
                     <div class="form-group m-2">
                        <label for="Customer">Email Address</label>
                        <input id="Customername" class="form-control form-control-sm" type="text" name="Customername">
                    </div>
                    <div class="form-group m-2">
                        <label for="Customer">Phone Number</label>
                        <input id="Customername" class="form-control form-control-sm" type="text" name="Customername">
                    </div> 
                    <div class="form-group m-2">
                        <label for="my-select">Customer Type</label>
                        <select id="my-select" class="form-control form-control-sm" name="">
                            <option value="walkincustomer">Walk In Customer</option>
                            <option value="Marraige Hall">Marriage Hall</option>
                        </select>
                    </div>
                    <div class="form-group m-2">
                        <label for="address">Address</label>
                       <textarea class="form-control form-control-sm" name="address" id="address" cols="50" rows="3"></textarea>
                    </div>
              </div>
            </div>
          </div>
          <div class="modal-footer form-group">
            <button  type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button  type="submit" class="btn btn-primary" id="SubmitEditCustomerForm">Update Customer</button>
          </div>
        
        </div>
      </div>
    </div>
 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="" method="POST" id="DeleteCustomerForm">
      @csrf
      @method('DELETE')
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Customer Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <h4>Are you sure want to delete this Customer?</h4>
      </div>
      <div class="modal-footer">
        
        <button type="button" class="btn btn-default" data-bs-dismiss="modal">No</button>
        <button type="submit" class="btn btn-primary" id="deleteSubmitBtn" >Yes</button>
      </div>
    </div>
    </form>
  </div>
</div>

 
     
        
@endsection
@section('scripts')
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.2/js/jquery.dataTables.js"defer></script>
<script>
$(doucment).ready(function(){
 

});      

$(document).ready(function (){
  
  $('#datatable').DataTable(); 


var deleteId;
   $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeleteCustomerForm');
            form.action='/cateogries/'+deleteId;
    });
   $('body').on('click','#deleteSubmitBtn', function(){
    $('#datatable').DataTable();  
    $('#deleteModal').hide();
      
  });


  

    var edit_id;
   $('body').on('click', '#getEditId', function(e) {
            // e.preventDefault();
            $('.alert-danger').html('');
            $('.alert-danger').hide();
            edit_id = $(this).data('id');
            console.log(edit_id);
            $.ajax({
                url: "cateogries/"+edit_id+"/edit",
                method: 'GET',   
                dataType:'JSON',
                success: function(data) {
                    console.log(data.MainType);
                    $('#EditArticleModal').show();
                    $('input[name="Customer_id"]').val(data.id);             
                    $('input[name="Customername"]').val(data.name);
                    $('select[name="mainType"]').val(data.MainType);     
                    
                    
                    
                    
                }
            });
        });
  
  }); 
  
  $('#SubmitEditCustomerForm').click(function(e) {
    
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
             var Customer=$('#editCustomer_id').val();
             console.log($('#editmainType').val());
            $.ajax({
                url: "cateogries/"+Customer,
                method: 'PUT',
                data: {
                    
                    Customername: $('#editCustomername').val(),
                    mainType: $('#editmainType').val(),
                },
                success: function(result) {
                    if(result.errors) {
                        $('.alert-danger').html('');
                        $.each(result.errors, function(key, value) {
                            $('.alert-error-edit').show();
                            $('.alert-error-edit').append('<strong><li>'+value+'</li></strong>');
                        });
                    } else {
                        $('.alert-danger').hide();
                        $('.alert-success-edit').show();
                        $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                        $('#datatable').DataTable();
                        setInterval(function(){ 
                            $('.alert-success').hide();
                            $('#EditCustomerModal').hide();
                            location.reload();
                        }, 2000);
                    }
                }
            });
        });


</script>

@endsection    



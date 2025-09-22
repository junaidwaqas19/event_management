@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
<section>
   <div class="row ">

      <div class="col-lg-12 d-flex justify-content-between bg-dark mb-2 p-2">
         <h4 class="text-white align-start text-light"><span class="me-2"><i class="fas fa-cogs"></i></span>
            <span>Setup Item</span></h4>
         <button type="button" class="btn btn-primary btn-sm align-end" data-bs-toggle="modal" data-bs-target="#createModal">
            Add Setup
         </button>
      </div>
      <div class="col-lg-12">
            @include('pitial.message')
      </div>

      <div class="col-lg-12 p-1  ">
        <div class="card border ">
               <div class="card-body">

                  <div class="brand-records table-responsive  ">
                     <table class="table  table-sm mt-3 table-hover align-middle" id="datatable" >

                        <thead class="thead-light mt-3 p-3  ">
                        <tr>
                           <th></th>
                           <th>Image</th>
                           <th>Product Name</th>
                           <th>Brand Name</th>
                           <th>Food Category</th>
                           <th>Unit </th>
                           <th>Cost Price</th>
                           <th>Sale Price</th>
                           <th>Status</th>
                           <th>User Type</th>
                           <th class="text-center">Action</th>
                        </tr>
                        </thead>
                     <tbody>
                     @foreach ($setupItems as $setupItem)


                        <tr class="align-bottoms">
                              <td><input class="form-control" type="hidden" name="" value="{{$setupItem->id}}"> </td>
                              <td><img class="img-rounded" style="height:50px;width:50px" src="{{ asset('storage/SetupImages/'.$setupItem->image) }}" alt="{{$setupItem->image }}"></td>

                              <td>{{$setupItem->pname}}</td>
                              <td>{{$setupItem->category->name }}</td>
                              <td>{{$setupItem->brand->name}}</td>
                              <td>{{$setupItem->unit->name }}</td>
                              <td>{{$setupItem->costPrice}}</td>
                              <td>{{$setupItem->salePrice}}</td>
                              <td>{{$setupItem->status}}</td>
                              <td>{{$setupItem->user->role }}</td>
                              <td colspan="2">
                              <div class="d-flex justify-content-sm-between">

                                 <button type="button" class="btn btn-success btn-sm m-2" data-id="{{$setupItem->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                                    <i class="fas fa-edit text-success text-white  "></i>
                                 </button>
                                 <button type="button" class="btn btn-danger btn-sm m-2" data-id="{{$setupItem->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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

      </div>

   </div>





         <!--Create Modal-->
         <div class="modal fade " id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
            <div class="modal-dialog">
               <div class="modal-content">
                  <div class="modal-header text-center bg-dark text-white">
                     <h5 class="modal-title" id="brandModalLabel"> <i class="fas fa-plus    "></i> Add Food Information</h5>

                  </div>

                  <div class="modal-body">
                        <div class="alert alert-danger alert-error-create alert-dismissible fade show" role="alert" style="display: none;">

                        </div>
                        <div class="alert alert-success alert-success-create alert-dismissible fade show" role="alert" style="display: none;">


                        </div>
                     <div class="card m-2">

                     <div class="card-body ">

                     <form method="POST" action="{{ route('setup.store') }}"  id="setupDetail" enctype="multipart/form-data">
                           @csrf

                                    <div class="row ">

                                       <div class="col-lg-12 d-flex justify-content-space p-1">
                                          <div class="form-group m-2">
                                             <label for="setup">Seutp Item</label>
                                             <input id="setupname" class="form-control" type="text" name="setupname" placeholder="Ente setup item " value="">
                                             <span class="text-danger modal-error-text setupname_error"></span>
                                       </div>
                                          <div class="form-group m-2">
                                          <label for="category">Category Name</label>
                                          <select id="category_id" class="form-control" name="category">
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach

                                          </select>
                                             <span class="text-danger modal-error-text category_error"></span>
                                          </div>
                                       </div>
                                       </div>

                                       <div class="col-lg-12  d-flex justify-content-space p-1">
                                          <div class="form-group m-2">
                                             <label for="brand">Brand Name</label>
                                             <select id="brand_id" class="form-control" name="brand">
                                                <option value="">Select Brand</option>
                                                @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                                @endforeach

                                             </select>
                                             <span class="text-danger modal-error-text brand_error"></span>
                                          </div>
                                          <div class="form-group m-2">
                                             <label for="unit">Unit Name</label>
                                             <select id="unit_id" class="form-control" name="unit">
                                                <option value="">Select unit Name</option>
                                                @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                                @endforeach

                                             </select>
                                             <span class="text-danger modal-error-text unit_error"></span>
                                          </div>
                                          <div class="form-group m-2">
                                                <label for="my-select">Status</label>
                                                <select id="status" class="form-control" name="status">
                                                   <option value="Active">Active</option>
                                                   <option value="InActive">InActive</option>
                                                </select>
                                          </div>

                                       </div>

                                       <div class="col-lg-12  col-sm-12 d-flex justify-content-evenly p-1">
                                          <div class="form-group m-2">
                                             <label for="costPrice">Cost Price</label>
                                             <input type="number" class="form-control" name="costPrice" id="costPrice"  placeholder="Enter The cost price">
                                             <span class="text-danger modal-error-text costPrice_error"></span>
                                          </div>
                                          <div class="form-group m-2">
                                          <label for="salePrice">Sale Price</label>
                                          <input type="number" class="form-control" name="salePrice" id="salePrice"  placeholder="Enter The sale price">
                                          <span class="text-danger modal-error-text salePrice_error"></span>
                                          </div>
                                       </div>
                                       <div class="col-lg-12 d-flex justify-content-space p-1">
                                       <div class="form-group m-2">
                                             <label for="imageupload">Setup Image</label>
                                             <input id="image" class="form-control" type="file" name="image">
                                             <span class="text-danger modal-error-text image_error"></span>
                                          </div>
                                          <div class="form-group m-2">
                                             <label for="remark">Remarks</label>
                                             <input type="text" class="form-control" name="remark" id="remark" aria-describedby="helpId" placeholder="">

                                          </div>
                                       </div>





                                    </div>


                        </div>
                        </div>

                     <div class="modal-footer form-group">
                        <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button  type="submit" class="btn btn-primary" id="SubmitCreateSeutpForm">Add Seutp Item</button>

                     </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
         <!--Edit Modal-->
         <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog  ">
               <div class="modal-content">
                  <div class="modal-header text-white bg-dark ">
                     <h5 class="modal-title" id="editModalLabel"> <i class="fas fa-edit    "></i>  Edit Setup Item</h5>

                  </div>
                  <div class="modal-body">
                     <div class="alert alert-danger alert-error-edit alert-dismissible fade show" role="alert" style="display: none;">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="alert alert-success alert-success-edit alert-dismissible fade show" role="alert" style="display: none;">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="card">
                        <div class="card-body">
                           <form method="POST" action=""  id="editForm" enctype="multipart/form-data">
                           <input type="hidden" name="pid">
                              @method('PUT')
                              @csrf

                              <div class="row">
                                 <div class="col-lg-10  d-flex justify-content-between p-1">
                                    <div class="form-group m-1">
                                       <label for="food">Setup Name</label>
                                       <input id="setupname" class="form-control form-control-sm" type="text" name="setupname" placeholder="Enter the setup name" value="">
                                       <span class="text-danger modal-error-text setupname_error"></span>
                                    </div>
                                 <div class="form-group m-1">
                                    <label for="category">Category Name</label>
                                    <select id="category_id" class="form-control form-control-sm" name="category">
                                       <option id="">Select Category</option>
                                       @foreach ($categories as $category)
                                       <option value="{{ $category->id }}">{{ $category->name }}</option>
                                       @endforeach
                                    </select>
                                    <span class="text-danger modal-error-text category_error"></span>
                                 </div>
                                 </div>

                                 <div class="col-lg-12  d-flex justify-content-space p-1">
                                    <div class="form-group m-1">

                                       <label for="brand">Brand Name</label>
                                       <select id="brand_id" class="form-control" name="brand">
                                          <option value="">Select Brand</option>
                                          @foreach ($brands as $brand)
                                          <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                          @endforeach

                                       </select>
                                       <span class="text-danger modal-error-text brand_error"></span>
                                    </div>
                                    <div class="form-group m-1 ">

                                       <label for="unit">Unit Name</label>
                                       <select id="unit_id" class="form-control" name="unit">
                                          <option value="">Select unit Name</option>
                                          @foreach ($units as $unit)
                                          <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                          @endforeach
                                       </select>
                                       <span class="text-danger modal-error-text unit_error"></span>
                                    </div>
                                    <div class="form-group m-1">
                                       <label for="my-select">Status</label>
                                       <select id="status" class="form-control" name="status">
                                          <option value="Active">Active</option>
                                          <option value="InActive">InActive</option>
                                       </select>
                                    </div>

                                 </div>
                                 <div class="col-lg-8  col-sm-8 d-flex justify-content-evenly p-1">
                                    <div class="form-group m-1">
                                       <label for="costPrice">Cost Price</label>
                                       <input type="number" class="form-control" name="costPrice" id="costPrice"  placeholder="Enter The cost price">
                                       <span class="text-danger modal-error-text costPrice_error"></span>
                                    </div>
                                    <div class="form-group m-1">
                                       <label for="salePrice">Sale Price</label>
                                       <input type="number" class="form-control" name="salePrice" id="salePrice"  placeholder="Enter The sale price">
                                       <span class="text-danger modal-error-text salePrice_error"></span>
                                    </div>


                                 </div>
                                 <div class="col-lg-12 d-flex justify-content-space p-1">



                                    <div class="form-group m-1">
                                       <label for="imageupload">Setup Image
                                       </label>
                                       <input  id="imageupdate" class="form-control"  name="imageupdate" type="file" value="">

                                       <span class="text-danger modal-error-text imageupdate_error"></span>
                                    </div>
                                    <div class="form-group m-1">
                                       <label for="remark">Remarks</label>
                                       <input type="text" class="form-control" name="remark" id="remark" aria-describedby="helpId" placeholder="">
                                 </div>
                                 </div>

                              </div>










                              <div class="row ">




                                 <div class="col-lg-6">
                                    <div class="image-upload m-1">

                                    </div>
                                    <button type="clear" class="btn btn-danger btn-sm m-1">Clear</button>

                                 </div>
                              </div>


                        </div>

                     </div>
                  </div>
                  <div class="modal-footer ">
                     <div class=" form-group">
                     <button  type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                     <button  type="submit" class="btn btn-primary" id="SubmitEditCategoryForm">Update</button>
                     </div>
                  </div>
               </div>

              </form>
            </div>
         </div>


         <!--Delete Modal-->
         <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
               <form action="" method="POST" id="DeleteSetupItemForm">
                  @csrf
                  @method('DELETE')
                  <div class="modal-content">
                     <div class="modal-header text-white bg-dark">
                        <h5 class="modal-title" id="deleteModalLabel"> <i class="fas fa-trash    "></i>  Setup Item Delete</h5>

                     </div>
                     <div class="modal-body">
                        <h4>Are you sure want to delete this Setup Item?</h4>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">No</button>
                        <button type="submit" class="btn btn-primary" id="deleteSubmitBtn" >Yes</button>
                     </div>
                  </div>
               </form>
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



$(document).ready( function () {
         $('#datatable').DataTable();
});
$(document).ready(function (){
  var deleteId;

    $('#datatable').DataTable();
   $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeleteSetupItemForm');
            form.action='/setup/'+deleteId;
    });
 $('body').on('click','#deleteSubmitBtn', function(){
      $('#deleteModal').hide();
       $('#datatable').DataTable();
  });


  // Create article Ajax request.

 /*
  $('#SubmitCreateBrandForm').click(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }

            });
            console.log($('#foodname').val());
                console.log($('#foodcode').val());
                console.log($('#category_id option:selected').attr('value'));
                console.log($('#brand_id option:selected').attr('value'));
                console.log($('#unit_id option:selected').attr('value'));
                console.log($('#status option:selected').val());
                console.log($('#imageupload').val());

            $.ajax({
                url: "{{ route('foods_item.store')}}",
                method: 'POST',

                data: {
                    foodname: $('#foodname').val(),
                    foodcode:$('#foodcode').val(),
                    category_id: $('#category_id option:selected').attr('value'),
                    brand_id: $('#brand_id option:selected').attr('value'),
                    unit_id: $('#unit_id option:selected').attr('value'),
                    status:$('#status option:selected').val(),
                    remark:$('#remark').val(),
                    image:$('#imageupload').val(),
                },

                success: function(result) {
                  console.log(result);

                    if(result.errors) {
                        $('.alert-danger').html('');
                        $.each(result.errors, function(key, value) {
                          $('.alert-error-create').show();
                            $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                        });
                    } else {
                        $('.alert-danger').hide();
                        $('.alert-success-create').show();
                        $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                         $('#datatable').DataTable();
                          setInterval(function(){
                          $('.alert-success').hide();

                           $('#createModal').modal('hide');
                           location.reload();
                        }, 2000);
                    }
                }
            });
  });
*/

$('#setupDetail').on('submit', function(e){
                e.preventDefault();
                var form = this;
                console.log(form);
                $.ajax({
                    url:$(form).attr('action'),
                    method:$(form).attr('method'),
                    data:new FormData(form),
                    processData:false,
                    dataType:'JSON',
                    contentType:false,
                    beforeSend:function(){
                        $(form).find('span .modal-error-text').text('');
                    },
                    success:function(data){
                       console.log(data);
                        if(data.code == 0){
                            $.each(data.error, function(prefix,val){
                                $(form).find('span.'+prefix+'_error').text(val[0]);
                            });
                        }else{

                            $('.alert-success-create').show();
                            $('.alert-success').append('<strong><li>'+data.msg+'</li></strong>');
                            $('#datatable').DataTable();
                            setInterval(function(){
                            $(form)[0].reset();

                            $('#createModal').modal('hide');
                            location.reload();
                            },2000);
                        }
                    },
          });
});

$('body').on('click', '#getEditId', function(e) {
          //   e.preventDefault();

           var edit_id = $(this).data('id');


            $.ajax({
                url: "setup/"+edit_id+"/edit",
                method: 'GET',
                dataType:'json',
                success: function(result) {
                    console.log(result.data);
                    console.log(result.data.category_id)


                    var editModal =$('#editModal').find('form');

                    editModal.find('input[name="pid"]').val(result.data.id);
                    editModal.find('input[name="setupname"]').val(result.data.pname);
                    editModal.find('select[name="category"]').val(result.data.category_id);
                    editModal.find('select[name="brand"]').val(result.data.brand_id);
                    editModal.find('select[name="unit"]').val(result.data.unit_id);
                    editModal.find('select[name="status"]').val(result.data.status);
                    editModal.find('.image-upload').html('<img src="storage/SetupImages/'+result.data.image+'" class="img-fluid" style="height:75px;width:150px" alt="">');
                    editModal.find('input[name="salePrice"]').val(result.data.salePrice);
                    editModal.find('input[name="imageupdate"]').attr('value',result.data.image);
                    editModal.find('input[name="costPrice"]').val(result.data.costPrice);

                    editModal.attr('action',updateRoute(result.data.id));

                 //   editModal.find('input[name="imageupdate"]').val('');
                    editModal.find('span .modal-error-text').text('');

                    $('#editModal').show();








                },

            });

        });

});

$('#editForm').on('submit',function(e) {

            e.preventDefault();

            var form = this;


            console.log($(form).attr('action'));
                console.log(form);
                $.ajax({
                    url:$(form).attr('action'),
                    method:$(form).attr('method'),
                    data:new FormData(form),

                    processData:false,
                    dataType:'JSON',
                    contentType:false,
                    beforeSend:function(){
                        $(form).find('span .modal-error-text').text('');
                    },
                    success:function(data){
                       console.log(data);
                        if(data.code == 0){
                            $.each(data.error, function(prefix,val){
                                $(form).find('span.'+prefix+'_error').text(val[0]);
                            });
                        }else{

                            $('.alert-success-edit').show();
                            $('.alert-success').append('<strong>'+data.msg+'</strong>');
                            $('#datatable').DataTable();
                            setInterval(function(){
                            $(form)[0].reset();

                            $('#editModal').modal('hide');
                            location.reload();
                            },2000);
                        }
                    },
          });

   });
function updateRoute(id){
     console.log(id);
    let url = "{{ route('setup.update', 'id') }}";
    url = url.replace('id', id);
    console.log(url);
    return url;

}

</script>

@endsection




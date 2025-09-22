@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('js/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
 <section>
    <div class="row ">

     <div class="col-12 d-flex justify-content-between bg-dark p-2">

      <h4 class="text-white align-start text-light">
         <span class="me-2"><i class="fas fa-hamburger"></i></span>
         <span>Food Item</span>
      </h4>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
         Add Food Item
      </button>
     </div>
     <div class="col-lg-12 mt-2 mb-2">
      @include('pitial.message')
     </div>

     <div class="col-lg-12 p-1 ">
       <div class="card border p-1 ">
           <div class="card-body">

            <div class="brand-records table-responsive  ">
               <table class="table  table-sm mt-3 table-hover align-middle" id="datatable" >

                  <thead class="thead-light mt-3 p-3  ">
                    <tr>
                      <th></th>
                      <th>Image</th>
                      <th>Food Name</th>

                      <th>Food Category</th>

                      <th>Unit </th>
                      <th>Cost Price </th>
                      <th>Sale Price </th>
                      <th>Status</th>
                      <th>User Type</th>

                      <th class="text-center">Action</th>
                    </tr>
                   </thead>
                 <tbody>
                 @foreach ($foodItems as $foodItem)


                    <tr class="align-bottoms">
                        <td><input class="form-control" type="hidden" name="" value="{{$foodItem->id}}"> </td>
                        <td><img class="img-rounded" style="height:50px;width:50px" src="{{ asset('storage/files/'.$foodItem->image) }}" alt="{{$foodItem->image }}"></td>

                        <td>{{$foodItem->pname}}</td>
                        <td>{{$foodItem->category->name }}</td>

                        <td>{{$foodItem->unit->name }}</td>
                        <td>{{$foodItem->costPrice}} </td>
                        <td>{{$foodItem->salePrice}}</td>
                        <td>{{$foodItem->status}}</td>
                        <td>{{$foodItem->user->role }}</td>
                        <td colspan="2">
                         <div class="d-flex justify-content-sm-between">

                            <button type="button" class="btn btn-success btn-sm m-2" data-id="{{$foodItem->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                              <i class="fas fa-edit text-success text-white  "></i>
                           </button>
                            <button type="button" class="btn btn-danger btn-sm m-2" data-id="{{$foodItem->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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
   <div class="modal fade " id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
      <div class="modal-dialog ">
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

                  <form method="POST" action="{{ route('foods_item.store') }}"  id="productDetail" enctype="multipart/form-data">
                  @csrf

                           <div class="row ">


                              <div class="col-lg-12 d-flex justify-content-between p-1">
                                 <div class=" form-group m-1 " style="width:150px">
                                    <label for="food">Food Name</label>
                                    <input id="foodname" class="form-control form-control-sm" type="text" name="foodname" placeholder="Ente the food name" value="">
                                    <span class="text-danger modal-error-text foodname_error"></span>
                                 </div>
                                 <div class="form-group m-1">
                                    <label for="category">Category Name</label>
                                    <select id="category_id" class="form-control form-control-sm"  name="category">
                                       <option id="">Select Category</option>
                                       @foreach ($categories as $category)
                                       <option value="{{ $category->id }}">{{ $category->name }}</option>
                                       @endforeach

                                    </select>
                                    <span class="text-danger modal-error-text category_error"></span>
                                 </div>


                                 <div class=" form-group m-1 ">
                                    <label for="unit">Unit Name</label>
                                    <select id="unit_id" class="form-control  form-control-sm" name="unit">
                                       <option value="">Select unit Name</option>
                                       @foreach ($units as $unit)
                                       <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                       @endforeach

                                    </select>
                                    <span class="text-danger modal-error-text unit_error"></span>
                                 </div>
                              </div>

                           </div>
                           <div class="row">
                              <div class="col-lg-12  d-flex justify-content-around p-1 ">

                                    <div class="form-group m-2">

                                       <label for="my-select">Status</label>
                                       <select id="status" class="form-control form-control-sm" name="status">
                                          <option value="Active">Active</option>
                                          <option value="InActive">InActive</option>
                                       </select>
                                    </div>
                                    <div class="form-group m-2">
                                       <label for="costPrice">Cost Price</label>
                                       <input type="number" class="form-control form-control-sm" name="costPrice" id="costPrice"  placeholder="Enter The cost price">
                                       <span class="text-danger modal-error-text costPrice_error"></span>
                                    </div>
                                    <div class="form-group m-2">
                                       <label for="salePrice">Sale Price</label>
                                       <input type="number" class="form-control form-control-sm" name="salePrice" id="salePrice"  placeholder="Enter The sale price">
                                       <span class="text-danger modal-error-text salePrice_error"></span>
                                    </div>
                              </div>


                              <div class="col-lg-12  d-flex justify-content-between p-1">



                              </div>


                           </div>
                           <div class="row ">




                              <div class="col-lg-12 d-flex justify-content-between p-1">
                                 <div class="form-group m-2">
                                    <label for="imageupload">Food Image</label>

                                    <input id="image" class="form-control form-control-sm" type="file" name="image">
                                    <span class="text-danger modal-error-text image_error"></span>
                                 </div>
                                 <div class="form-group m-2">
                                    <label for="remark">Remarks</label>
                                    <input type="text" class="form-control form-control-sm" name="remark" id="remark" aria-describedby="helpId" placeholder="">

                                 </div>
                              </div>
                           </div>







                     </div>
                     </div>

                  <div class="modal-footer form-group">
                     <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                     <button  type="submit" class="btn btn-primary" id="SubmitCreateBrandForm">Save</button>

               </div>
            </form>
            </div>
      </div>
      </div>
      </div>

   <div class="modal fade " id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
      <div class="modal-dialog ">
         <div class="modal-content">
            <div class="modal-header text-center bg-dark text-white">
               <h5 class="modal-title" id="brandModalLabel">Add Food Information</h5>

            </div>

            <div class="modal-body">
               <div class="alert alert-danger alert-error-create alert-dismissible fade show" role="alert" style="display: none;">

               </div>
               <div class="alert alert-success alert-success-create alert-dismissible fade show" role="alert" style="display: none;">


               </div>
               <div class="card m-2">

               <div class="card-body ">

                  <form method="POST" action="{{ route('foods_item.store') }}"  id="productDetail" enctype="multipart/form-data">
                  @csrf

                           <div class="row ">


                              <div class="col-lg-12 d-flex justify-content-between p-1">
                                 <div class=" form-group m-1 " style="width:150px">
                                    <label for="food">Food Name</label>
                                    <input id="foodname" class="form-control form-control-sm" type="text" name="foodname" placeholder="Ente the food name" value="">
                                    <span class="text-danger modal-error-text foodname_error"></span>
                                 </div>
                                 <div class="form-group m-1">
                                    <label for="category">Category Name</label>
                                    <select id="category_id" class="form-control form-control-sm"  name="category">
                                       <option id="">Select Category</option>
                                       @foreach ($categories as $category)
                                       <option value="{{ $category->id }}">{{ $category->name }}</option>
                                       @endforeach

                                    </select>
                                    <span class="text-danger modal-error-text category_error"></span>
                                 </div>


                                 <div class=" form-group m-1 ">
                                    <label for="unit">Unit Name</label>
                                    <select id="unit_id" class="form-control  form-control-sm" name="unit">
                                       <option value="">Select unit Name</option>
                                       @foreach ($units as $unit)
                                       <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                       @endforeach

                                    </select>
                                    <span class="text-danger modal-error-text unit_error"></span>
                                 </div>
                              </div>

                           </div>
                           <div class="row">
                              <div class="col-lg-12  d-flex justify-content-around p-1 ">

                                    <div class="form-group m-2">

                                       <label for="my-select">Status</label>
                                       <select id="status" class="form-control form-control-sm" name="status">
                                          <option value="Active">Active</option>
                                          <option value="InActive">InActive</option>
                                       </select>
                                    </div>
                                    <div class="form-group m-2">
                                       <label for="costPrice">Cost Price</label>
                                       <input type="number" class="form-control form-control-sm" name="costPrice" id="costPrice"  placeholder="Enter The cost price">
                                       <span class="text-danger modal-error-text costPrice_error"></span>
                                    </div>
                                    <div class="form-group m-2">
                                       <label for="salePrice">Sale Price</label>
                                       <input type="number" class="form-control form-control-sm" name="salePrice" id="salePrice"  placeholder="Enter The sale price">
                                       <span class="text-danger modal-error-text salePrice_error"></span>
                                    </div>
                              </div>


                              <div class="col-lg-12  d-flex justify-content-between p-1">



                              </div>


                           </div>
                           <div class="row ">




                              <div class="col-lg-12 d-flex justify-content-between p-1">
                                 <div class="form-group m-2">
                                    <label for="imageupload">Food Image</label>

                                    <input id="image" class="form-control form-control-sm" type="file" name="image">
                                    <span class="text-danger modal-error-text image_error"></span>
                                 </div>
                                 <div class="form-group m-2">
                                    <label for="remark">Remarks</label>
                                    <input type="text" class="form-control form-control-sm" name="remark" id="remark" aria-describedby="helpId" placeholder="">

                                 </div>
                              </div>
                           </div>







                     </div>
                     </div>

                  <div class="modal-footer form-group">
                     <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                     <button  type="submit" class="btn btn-primary" id="SubmitCreateBrandForm">Save</button>

               </div>
            </form>
            </div>
      </div>
      </div>
      </div>
   <!--Edit Modal-->
   <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header text-center bg-dark">
            <h5 class="modal-title text-white" id="editModalLabel"> <i class="fas fa-edit    "></i> Edit Food Item</h5>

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
                  <form method="post" action=""  id="editForm" enctype="multipart/form-data">
                     <input type="hidden" name="pid">
                     @method('PUT')
                     @csrf
                     <div class="row ">
                        <div class="col-lg-12  d-flex justify-content-between p-1">
                           <div class="form-group m-2" style="width:150px">
                              <label for="food">Food Name</label>
                              <input id="foodname" class="form-control form-control-sm" type="text" name="foodname" placeholder="Enter the food name" value="">
                              <span class="text-danger modal-error-text foodname_error"></span>
                           </div>
                           <div class="form-group m-2">
                              <label for="category">Category Name</label>
                              <select id="category_id" class="form-control form-control-sm" name="category">
                                 <option id="">Select Category</option>
                                 @foreach ($categories as $category)
                                 <option value="{{ $category->id }}">{{ $category->name }}</option>
                                 @endforeach
                              </select>
                              <span class="text-danger modal-error-text category_error"></span>
                           </div>
                           <div class="form-group m-2">
                              <label for="unit">Unit Name</label>
                              <select id="unit_id" class="form-control form-control-sm" name="unit">
                                 <option value="">Select unit Name</option>
                                 @foreach ($units as $unit)
                                 <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                 @endforeach
                              </select>
                              <span class="text-danger modal-error-text unit_error"></span>
                           </div>
                        </div>

                        <div class="col-lg-12  d-flex justify-content-between p-1">

                           <div class="form-group m-2">
                              <label for="my-select">Status</label>
                              <select id="status" class="form-control form-control-sm" name="status">
                                 <option value="Active">Active</option>
                                 <option value="InActive">InActive</option>
                              </select>
                           </div>
                           <div class="form-group m-2">
                                    <label for="costPrice">Cost Price</label>
                                    <input type="number" class="form-control form-control-sm" name="costPrice" id="costPrice"  placeholder="Enter The cost price">
                                    <span class="text-danger modal-error-text costPrice_error"></span>
                           </div>
                           <div class="form-group m-2">
                                    <label for="salePrice">Sale Price</label>
                                    <input type="number" class="form-control form-control-sm" name="salePrice" id="salePrice"  placeholder="Enter The sale price">
                                    <span class="text-danger modal-error-text salePrice_error"></span>
                           </div>
                        </div>

                     </div>
                     <div class="row ">


                        <div class="col-lg-12 d-flex justify-content-evenly p-1">
                           <div class="form-group m-1">
                                 <label for="remark">Remarks</label>
                                 <input type="text" class="form-control form-control-sm" name="remark" id="remark" aria-describedby="helpId" placeholder="">
                           </div>
                           <div class="form-group m-1">
                              <label for="imageupload">Food Image
                              </label>
                              <input type="file" id="imageupdate" class="form-control form-control-sm"  name="imageupdate" value="">

                              <span class="text-danger modal-error-text imageupdate_error"></span>
                           </div>
                           <div class="image-upload m-1">

                           </div>
                           <button type="clear" class="btn btn-danger btn-sm mt-4" style="height:30px;">Clear</button>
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
         <form action="" method="POST" id="DeleteFoodItemForm">
            @csrf
            @method('DELETE')
            <div class="modal-content">
               <div class="modal-header  bg-dark text-white">
                  <h5 class="modal-title" id="deleteModalLabel"> <i class="fas fa-trash    "></i> Food Item Delete</h5>

               </div>
               <div class="modal-body">
                  <h4>Are you sure want to delete this Food Item?</h4>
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
<script src="{{ asset('plugin/DataTables/datatables.min.js') }}" ></script>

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
            var form= document.getElementById('DeleteFoodItemForm');
            form.action='/foods_item/'+deleteId;
});
    $('body').on('click','#deleteSubmitBtn', function(){
      $('#deleteModal').hide();
       $('#datatable').DataTable();
});




$('#productDetail').on('submit', function(e){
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
           $('#editForm').attr('action',updateRoute(edit_id));
            $.ajax({
                url: "foods_item/"+edit_id+"/edit",
                method: 'GET',
                dataType:'json',
                success: function(result) {
                    console.log(result.data);
                    console.log(result.data.category_id)


                    var editModal =$('#editModal').find('form');

                    editModal.find('input[name="pid"]').val(result.data.id);
                    editModal.find('input[name="foodname"]').val(result.data.pname);
                    editModal.find('select[name="category"]').val(result.data.category_id);
                    editModal.find('select[name="unit"]').val(result.data.unit_id);
                    editModal.find('input[name="costPrice"]').val(result.data.costPrice);
                    editModal.find('input[name="salePrice"]').val(result.data.salePrice);
                    editModal.find('select[name="status"]').val(result.data.status);
                    editModal.find('.image-upload').html('<img src="storage/files/'+result.data.image+'" class="img-fluid" style="height:75px;width:150px" alt="">');


                    editModal.find('input[name="imageupdate"]').attr('value',result.data.image);
                    editModal.find('span .modal-error-text').text('');

                    editModal.attr('action',updateRoute(result.data.id));

                    $('#editModal').show();








                },

            });

        });

});

$('#editForm').on('submit',function(e) {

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

                            $('.alert-success-edit').show();
                            $('.alert-success').append('<strong><li>'+data.msg+'</li></strong>');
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
    let url = "{{ route('foods_item.update', 'id') }}";
    url = url.replace('id', id);
    console.log(url);
    return url;

}

</script>

@endsection




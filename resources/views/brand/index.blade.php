@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
    <div class="row">

     <div class="col-lg-12 mt-2 mb-2 p-2 text-white bg-dark d-flex justify-content-between">

       <h5><span class="me-2"><i class="fas fa-archive"></i></span>
        <span>Brand Name</span></h5>
       <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
        Add Brand Name
     </button>
     </div>
    <div class="col-12 m-1">

        <!-- Button trigger modal -->
        @include('pitial.message')

     </div>

     <div class="col-lg-12 mt-2 mb-2">
       <div class="card">
           <div class="card-body">

            <div class="brand-records ">
               <table class="table table-bordered table-sm" id="datatable" >

                  <thead class="thead-light mt-3 p-3 border">
                    <tr>
                      <th></th>
                      <th>Name</th>
                      <th>Main Type</th>
                      <th>User Type</th>
                      <th class="text-center">Action</th>
                    </tr>
                   </thead>
                 <tbody>
                 @foreach ($brands as $brand)


                    <tr>
                        <td><input class="form-control" type="hidden" name="" value="{{$brand->id}}"> </td>
                        <td>{{$brand->name}}</td>
                        <td>{{$brand->MainType}}</td>
                        <td>{{$brand->user->name}}</td>
                        <td colspan="2">
                         <div class="d-flex justify-content-sm-between">

                            <button type="button" class="btn btn-success" data-id="{{$brand->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                              <i class="fas fa-edit text-success text-white "></i>
                           </button>
                            <button type="button" class="btn btn-danger" data-id="{{$brand->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="brandModalLabel"> <i class="fas fa-plus    "></i> Add Brand Name</h5>

        </div>

        <div class="modal-body">
            <div class="alert alert-danger alert-error-create alert-dismissible fade show" role="alert" style="display: none;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="alert alert-success alert-success-create alert-dismissible fade show" role="alert" style="display: none;">

                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card">

            <div class="card-body">


                    <div class="form-group m-2">
                        <label for="brand">Brand Name</label>
                        <input id="brandname" class="form-control" type="text" name="brandname" value="">
                    </div>

                    <div class="form-group m-2">
                    <label for="my-select">Main Type</label>
                    <select id="mainType" class="form-control" name="mainType">
                        <option >Select Type</option>
                        <option>Main Course</option>
                        <option>Setup</option>
                    </select>
                </div>


            </div>
        </div>

            <div class="modal-footer form-group">
            <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button  type="submit" class="btn btn-primary" id="SubmitCreateBrandForm">Add Brand</button>
            </div>

        </div>
    </div>
    </div>
    </div>

        <!--Edit Modal-->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editModalLabel"> <i class="fas fa-edit" aria-hidden="true"></i> Edit Brand</h5>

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

                    <div class="form-group m-2 " id="editid">

                    <input id="brand_id" class="form-control" type="hidden" name="brand_id" value="">
                </div>
                        <div class="form-group m-2 " id="editname">
                            <label for="brand">Brand Name</label>
                            <input id="editbrandname" class="form-control" type="text" name="brandname" value="">
                        </div>
                        <div class="form-group m-2">
                            <label for="my-select">Main Type</label>
                            <select id="mainType" class="form-control" name="mainType">
                                <option >Select Type</option>
                                <option>Main Course</option>
                                <option>Setup</option>
                            </select>

                        </div>


                </div>
                </div>
            </div>
            <div class="modal-footer form-group">
                <button  type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button  type="submit" class="btn btn-primary" id="SubmitEditCategoryForm">Update Category</button>
            </div>

            </div>
        </div>
    </div>
    <!--Delete Modal-->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" id="DeleteBrandForm">
        @csrf
        @method('DELETE')
        <div class="modal-content">
        <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="deleteModalLabel"><i class="fas fa-trash    "></i> Brand Delete</h5>

        </div>
        <div class="modal-body">
            <h4>Are you sure want to delete this Brand?</h4>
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
<!--
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.2/js/jquery.dataTables.js"defer></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>-->
  <script src="{{ asset('plugin/DataTables/datatables.min.js') }}"></script>

    <script>
        $(document).ready( function () {

        });
$(document).ready(function (){
  var deleteId;

    $('#datatable').DataTable();
   $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeleteBrandForm');
            form.action='/brands/'+deleteId;
    });
   $('body').on('click','#deleteSubmitBtn', function(){
      $('#deleteModal').hide();
      $('#datatable').DataTable();
  });


  // Create article Ajax request.
  $('#SubmitCreateBrandForm').click(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('brands.store')}}",
                method: 'post',
                data: {
                    brandname: $('#brandname').val(),
                    mainType: $('#mainType').val(),
                },

                success: function(result) {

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

    var edit_id;
$('body').on('click', '#getEditId', function(e) {
            // e.preventDefault();
            $('.alert-danger').html('');
            $('.alert-danger').hide();
            edit_id = $(this).data('id');
            $.ajax({
                url: "brands/"+edit_id+"/edit",
                method: 'GET',
                dataType:'JSON',
                success: function(data) {
                    console.log(data.id);
                    $('#EditArticleModal').show();
                    $('input[name="brand_id"]').val(data.id);
                    $('input[name="brandname"]').val(data.name);
                    $('select[name="mainType"]').val(data.MainType);





                }
            });
        });

});

  $('#SubmitEditCategoryForm').click(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
             var id=$('#brand_id').val();
             console.log(id);
            $.ajax({
                url: "brands/"+id,
                method: 'PUT',
                data: {

                    brandname: $('#editbrandname').val(),

                },
                success: function(result) {
                  if(result.errors) {
                        $('.alert-danger').html('');
                        $.each(result.errors, function(key, value) {
                          $('.alert-error-create').show();
                            $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                        });
                    } else {
                        $('.alert-danger').hide();
                        $('.alert-success-edit').show();
                        $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                        $('#datatable').DataTable();
                        setInterval(function(){
                          $('.alert-success').hide();

                           $('#editModal').modal('hide');
                           location.reload();
                        }, 2000);
                    }
                }
            });
   });


</script>

@endsection



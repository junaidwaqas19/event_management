@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
<section class="">
  <div class="row ">

     <div class="col-lg-12 d-flex justify-content-between p-2 bg-dark text-white mb-4">
       <h5 class="mt-1"> <span class="me-2"><i class="fas fa-list"></i></span>
        <span>Main Category</span></h5>

       <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
        Add Category
       </button>
     </div>
    <div class="col-lg-12 m-1">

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


     </div>

     <div class="col-lg-12 mt-2 mb-2 p-2">
       <div class="card">

           <div class="card-body">

            <div class="category-records table-responsive">
               <table class="table table-bordered table-sm" id="datatable" >

                  <thead class="thead-light mt-3 p-3 border">
                    <tr>
                      <th></th>
                      <th>Name</th>
                      <th>Type</th>
                      <th>User Type</th>
                      <th class="text-center">Action</th>
                    </tr>
                   </thead>
                 <tbody>
                 @foreach ($categories as $category)


                    <tr>
                        <td><input class="form-control" type="hidden" name="" value="{{$category->id}}"> </td>
                        <td>{{$category->name}}</td>
                        <td>{{$category->MainType}}</td>
                        <td>{{$category->user->name}}</td>
                        <td colspan="2">
                         <div class="d-flex justify-content-sm-between p-2">

                            <button type="button" class="btn btn-success m-2" data-id="{{$category->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                              <i class="fas fa-edit text-success text-white "></i>
                           </button>
                            <button type="button" class="btn btn-danger m-2" data-id="{{$category->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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
            <h5 class="modal-title" id="categoryModalLabel"> <i class="fas fa-plus" aria-hidden="true"></i> Add Category</h5>

          </div>

          <div class="modal-body">
            <div class="alert alert-danger alert-error-create alert-dismissible fade show" role="alert" style="display: none;">
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="alert alert-success alert-success-create alert-dismissible fade show" role="alert" style="display: none;">
            <!--<strong>Success!</strong>Category  added successfully.-->
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
            <div class="card">
              <div class="card-header">
                <h5> Add Category</h5>
              </div>
              <div class="card-body">


                    <div class="form-group m-2">
                        <label for="category">Category Name</label>
                        <input id="categoryname" class="form-control" type="text" name="categoryname">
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
            <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button  type="submit" class="btn btn-primary" id="SubmitCreateCategoryForm">Add Category</button>
          </div>

        </div>
      </div>
    </div>

    <!--Edit Modal-->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="editModalLabel"> <i class="fas fa-edit    "></i> Edit Category</h5>

          </div>

          <div class="modal-body">
            <div class="alert alert-danger alert-error-edit alert-dismissible fade show" role="alert" style="display: none;">

          </div>
            <div class="alert alert-success alert-success-edit alert-dismissible fade show" role="alert" style="display: none;">


          </div>
            <div class="card">

               <div class="card-body">

                <div class="form-group m-2 " id="editid">

                  <input id="editcategory_id" class="form-control" type="hidden" name="category_id" value="">
              </div>
                     <div class="form-group m-2 " id="editname">
                         <label for="category">Category Name</label>
                         <input id="editcategoryname" class="form-control" type="text" name="categoryname" value="">
                     </div>
              <div class="form-group m-2">
                            <label for="my-select">Main Type</label>
                            <select id="editmainType" class="form-control" name="mainType" >
                                <option>Select Type</option>
                                <option>Main Course</option>
                                <option >Setup</option>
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
        <form action="" method="POST" id="DeleteCategoryForm">
          @csrf
          @method('DELETE')
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="deleteModalLabel"> <i class="fas fa-trash    "></i> Category Delete</h5>

          </div>
          <div class="modal-body">
            <h4>Are you sure want to delete this Category?</h4>
          </div>
          <div class="modal-footer">

            <button type="button" class="btn btn-default" data-bs-dismiss="modal">No</button>
            <button type="submit" class="btn btn-primary" id="deleteSubmitBtn" >Yes</button>
          </div>
        </div>
        </form>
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

$(document).ready(function (){

  $('#datatable').DataTable();


var deleteId;
   $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeleteCategoryForm');
            form.action='/cateogries/'+deleteId;
    });
   $('body').on('click','#deleteSubmitBtn', function(){
    $('#datatable').DataTable();
    $('#deleteModal').hide();

  });


  // Create article Ajax request.
  $('#SubmitCreateCategoryForm').click(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('cateogries.store') }}",
                method: 'post',
                data: {
                    categoryname: $('#categoryname').val(),
                    mainType: $('#mainType').val(),
                },

                success: function(result) {
                  console.log(result);
                    if(result.errors) {
                        $('.alert-create').html('');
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
            console.log(edit_id);
            $.ajax({
                url: "cateogries/"+edit_id+"/edit",
                method: 'GET',
                dataType:'JSON',
                success: function(data) {
                    console.log(data.MainType);
                    $('#EditArticleModal').show();
                    $('input[name="category_id"]').val(data.id);
                    $('input[name="categoryname"]').val(data.name);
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
             var category=$('#editcategory_id').val();
             console.log($('#editmainType').val());
            $.ajax({
                url: "cateogries/"+category,
                method: 'PUT',
                data: {

                    categoryname: $('#editcategoryname').val(),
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
                            $('#EditCategoryModal').hide();
                            location.reload();
                        }, 2000);
                    }
                }
            });
        });


</script>

@endsection



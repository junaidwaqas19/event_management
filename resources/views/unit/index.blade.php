@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
<section>
    <div class="row ">

     <div class="col-lg-12 mt-2 mb-4 p-2 d-flex justify-content-between bg-dark text-white">

       <h5><span class="me-2"><i class="fas fa-balance-scale"></i></span>
        <span>Item Unit</span></h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
          Add Item Unit
       </button>
     </div>

    <div class="col-12 m-1">

        <!-- Button trigger modal -->
        @include('pitial.message')

     </div>

     <div class="col-lg-12 mt-2 mb-2">
       <div class="card">
           <div class="card-body">

            <div class="brand-records  table-responsive">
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
                 @foreach ($units as $unit)


                    <tr>
                        <td><input class="form-control" type="hidden" name="" value="{{$unit->id}}"> </td>
                        <td>{{$unit->name}}</td>
                        <td>{{$unit->MainType}}</td>
                        <td>{{$unit->user->name}}</td>
                        <td colspan="2">
                         <div class="d-flex justify-content-sm-between">

                            <button type="button" class="btn btn-success m-2" data-id="{{$unit->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                              <i class="fas fa-edit text-success text-white "></i>
                           </button>
                            <button type="button" class="btn btn-danger m-2" data-id="{{$unit->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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
    <!--Create Modal-->
    <div class="modal fade modal-default" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
              <h5 class="modal-title" id="unitModalLabel "> <i class="fas fa-plus-square    "></i> Add Unit Name</h5>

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
                        <label for="unit">Unit Name</label>
                        <input id="unitname" class="form-control" type="text" name="unitname" value="">
                    </div>
                    <div class="form-group m-2">
                      <label for="my-select">Main Type</label>
                      <select id="mainType" class="form-control" name="mainType" >
                          <option  >Select Type</option>
                          <option value="Main Course">Main Course</option>
                          <option value="Setup">Setup</option>
                          <option value="Gernel">Gernel</option>
                      </select>
                </div>



              </div>
          </div>

            <div class="modal-footer form-group">
              <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button  type="submit" class="btn btn-primary" id="SubmitCreateUnitForm">Add Unit Item</button>
            </div>

          </div>
        </div>
      </div>
    </div>

        <!--Edit Modal-->
    <div class="modal fade modal-default" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editModalLabel"> <i class="fas fa-edit    "></i> Edit Brand</h5>

              </div>

              <div class="modal-body">

                <div class="alert alert-danger alert-error-edit alert-dismissible fade show" role="alert" style="display: none;">

                </div>
                <div class="alert alert-success alert-success-edit alert-dismissible fade show" role="alert" style="display: none;">


                </div>
                <div class="card">

                  <div class="card-body">

                    <div class="form-group m-2 " id="editid">

                      <input id="unit_id" class="form-control" type="hidden" name="unit_id" value="">
                  </div>
                        <div class="form-group m-2 " id="editname">
                            <label for="unit">Unit Name</label>
                            <input id="editunitname" class="form-control" type="text" name="unitname" value="">
                        </div>
                        <div class="form-group m-2">
                          <label for="my-select">Main Type</label>
                          <select id="editmainType" class="form-control" name="mainType" >
                              <option  >Select Type</option>
                              <option value="Main Course">Main Course</option>
                              <option value="Setup">Setup</option>
                              <option value="Gernel">Gernel</option>
                          </select>
                    </div>


                  </div>
                </div>
              </div>
              <div class="modal-footer form-group">
                <button  type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button  type="submit" class="btn btn-primary" id="SubmitEditUnitForm">Update Category</button>
              </div>

            </div>
          </div>
    </div>
    <!--Delete Modal-->
    <div class="modal fade modal-default" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form action="" method="POST" id="DeleteUnitForm">
          @csrf
          @method('DELETE')
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="deleteModalLabel"><i class="fas fa-trash    "></i> Brand Delete</h5>

          </div>
          <div class="modal-body">
            <h4>Are you sure want to delete this Unit?</h4>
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

$(document).ready(function (){
  var deleteId;

    $('#datatable').DataTable();
    $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeleteUnitForm');
            form.action='/units/'+deleteId;
    });
    $('body').on('click','#deleteSubmitBtn', function(){
     $('#deleteModal').hide();
      $('#datatable').DataTable();
  });


  // Create article Ajax request.
   $('#SubmitCreateUnitForm').click(function(e) {
            e.preventDefault();
            console.log($('#mainType').val())
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('units.store')}}",
                method: 'post',
                data: {
                    unitname: $('#unitname').val(),
                    mainType: $('#mainType').val(),
                },

                success: function(result) {

                    if(result.errors) {
                        $('.alert-danger').html('');
                        $.each(result.errors, function(key, value) {
                          $('.alert-error-create').show();
                            $('.alert-danger').append('<strong>'+value+'</strong>');
                        });
                    } else {
                        $('.alert-danger').hide();
                        $('.alert-success-create').show();
                        $('.alert-success').append('<strong>'+result.success+'</strong>');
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
                url: "units/"+edit_id+"/edit",
                method: 'GET',
                dataType:'JSON',
                success: function(data) {
                    console.log(data.id);
                    $('#EditUniteModal').show();
                    $('input[name="unit_id"]').val(data.id);
                    $('input[name="unitname"]').val(data.name);
                    $('select[name="mainType"]').val(data.MainType);





                }
            });
   });

  });


  $('#SubmitEditUnitForm').click(function(e) {

    e.preventDefault();
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
     var id=$('#unit_id').val();
     console.log(id);
    $.ajax({
        url: "units/"+id,
        method: 'PUT',
        data: {

            unitname: $('#editunitname').val(),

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


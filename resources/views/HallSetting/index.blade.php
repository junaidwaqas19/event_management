@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
 <section>
   <div class="row ">


      <div class="col-12 mb-2 p-2 d-flex justify-content-between bg-dark text-white">

        <h5><span class="me-2"><i class="fas fa-image"></i></span>
                      <span>Hall Setting</span><h5>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        Add Record
                    </button>

      </div>
      <div class="col-lg-12 mt-2 mb-2">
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
      <div class="col-lg-12 mt-2 mb-2">
        <div class="card">
            <div class="card-body">

              <div class="hall-records table-responsive">
                <table class="table table-bordered table-sm" id="datatable" >

                    <thead class="thead-light mt-3 p-3 border">
                      <tr>
                        <th></th>
                        <th>Portion Category</th>
                        <th>NoOf Halls</th>

                        <th>User Type</th>
                        <th class="text-center">Action</th>
                      </tr>
                    </thead>
                  <tbody>
                  @foreach ($halls as $hall)


                      <tr>
                          <td><input class="form-control" type="hidden" name="" value="{{$hall->id}}"> </td>
                          <td>{{$hall->portionCategory}}</td>
                          <td>{{$hall->NoOfHalls}}</td>
                          <td>{{$hall->user->name}}</td>
                          <td colspan="2">
                          <div class="d-flex justify-content-sm-between p-2">

                              <button type="button" class="btn btn-success m-2" data-id="{{$hall->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                                <i class="fas fa-edit text-success text-white "></i>
                            </button>
                              <button type="button" class="btn btn-danger m-2" data-id="{{$hall->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="hallModalLabel"> <i class="fas fa-plus    "></i>  Add hall</h5>

          </div>

          <div class="modal-body">
            <div class="alert alert-danger alert-error-create alert-dismissible fade show" role="alert" style="display: none;">
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="alert alert-success alert-success-create alert-dismissible fade show" role="alert" style="display: none;">
            <!--<strong>Success!</strong>hall  added successfully.-->
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
            <div class="card">
                    <div class="card-body">

                      <div class="form-group m-2">
                            <label for="my-select">Main Type</label>
                            <select id="portionCategory" class="form-control" name="portionCategory">
                                <option>Basement</option>
                                <option>Ground Floor</option>
                                <option>First Floor</option>
                                <option>Second Floor</option>
                            </select>
                        </div>

                      <div class="form-group m-2">
                          <label for="hall">No Of Halls</label>
                          <input id="noOfHalls" class="form-control" type="text" name="noOfHalls">
                      </div>




              </div>
            </div>
          </div>
          <div class="modal-footer form-group">
            <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button  type="submit" class="btn btn-primary" id="SubmitCreatehallForm">Add hall</button>
          </div>

        </div>
      </div>
    </div>

    <!--Edit Modal-->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="editModalLabel"> <i class="fas fa-edit    "></i> Edit hall</h5>

          </div>

          <div class="modal-body">
            <div class="alert alert-danger alert-error-edit alert-dismissible fade show" role="alert" style="display: none;">

          </div>
            <div class="alert alert-success alert-success-edit alert-dismissible fade show" role="alert" style="display: none;">


          </div>
            <div class="card">

               <div class="card-body">

                <div class="form-group m-2 " id="editid">

                  <input id="edithall_id" class="form-control" type="hidden" name="edithall_id" value="">
              </div>

                        <div class="form-group m-2">
                        <label for="my-select">Portion Category</label>
                        <select id="editportionCategory" class="form-control" name="editportionCategory">
                            <option >Basement</option>
                            <option >Ground Floor</option>
                            <option >First Floor</option>
                            <option >Second Floor</option>
                        </select>
                    </div>

                   <div class="form-group m-2">
                      <label for="hall">No Of Halls</label>
                      <input id="editnoOfHalls" class="form-control" type="text" name="editnoOfHalls" value="">
                   </div>

              </div>
            </div>
          </div>
          <div class="modal-footer form-group">
            <button  type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button  type="submit" class="btn btn-primary" id="SubmitEdithallForm">Update hall</button>
          </div>

        </div>
      </div>
    </div>
 <!--Delete Modal-->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form action="" method="POST" id="DeletehallForm">
          @csrf
          @method('DELETE')
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
            <h5 class="modal-title" id="deleteModalLabel"><i class="fas fa-trash"></i> Hall Delete</h5>

          </div>
          <div class="modal-body">
            <h4>Are you sure want to delete this hall?</h4>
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

  $('#datatable').DataTable();


var deleteId;
   $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeletehallForm');
            form.action='/Hall/'+deleteId;
    });
   $('body').on('click','#deleteSubmitBtn', function(){
    $('#datatable').DataTable();
    $('#deleteModal').hide();

  });


  // Create article Ajax request.
  $('#SubmitCreatehallForm').click(function(e) {
            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('Hall.store') }}",
                method: 'post',
                data: {
                    portionCategory: $('#portionCategory').val(),
                    noOfHalls: $('#noOfHalls').val(),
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
                url: "Hall/"+edit_id+"/edit",
                method: 'GET',
                dataType:'JSON',
                success: function(data) {
                    console.log(data);
                    $('#EditArticleModal').show();
                    $('input[name="edithall_id"]').val(data.id);
                    $('select[name="editportionCategory"]').val(data.portionCategory);
                    $('input[name="editnoOfHalls"]').val(data.NoOfHalls);




                }
            });
        });

  });

  $('#SubmitEdithallForm').click(function(e) {

            e.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
             var hall=$('#edithall_id').val();

            $.ajax({
                url: "Hall/"+hall,
                method: 'PUT',
                data: {
                    id: $('#edithall_id').val(),
                    portionCategory: $('#editportionCategory').val(),
                    noOfHalls: $('#editnoOfHalls').val(),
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
                            $('#EdithallModal').hide();
                            location.reload();
                        }, 2000);
                    }
                }
            });
        });


</script>

@endsection



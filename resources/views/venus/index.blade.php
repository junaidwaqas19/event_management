@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
<section>
    <div class="row ">
       @include('pitial.message')
        <div class="col-lg-12 p-2 mb-2 d-flex justify-content-between bg-dark text-white">

            <h5 class="m-2"><span class="me-2"><i class="fas fa-building"></i></span>
                        <span>Venus</span></h5>
                          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
              Add Event Venu
          </button>
        </div>
        <div class="col-12 m-1">

            <!-- Button trigger modal -->


        </div>

        <div class="col-lg-12 mb-2 mt-2">
          <div class="card">
              <div class="card-body">

                <div class="brand-records  table-responsive">
                  <table class="table table-bordered table-sm" id="datatable" >

                      <thead class="thead-light mt-3 p-3 border">
                        <tr>
                          <th></th>
                          <th>Name</th>

                          <th>User Type</th>
                          <th class="text-center">Action</th>
                        </tr>
                      </thead>
                    <tbody>
                    @foreach ($venues as $venue)


                        <tr>
                            <td><input class="form-control" type="hidden" name="" value="{{$venue->id}}"> </td>
                            <td>{{$venue->venuname}}</td>
                            <td>{{$venue->user->name}}</td>
                            <td colspan="2">
                            <div class="d-flex justify-content-sm-between">

                                <button type="button" class="btn btn-success btn-sm m-2" data-id="{{$venue->id}}"  data-bs-toggle="modal" data-bs-target="#editModal" id="getEditId">
                                  <i class="fas fa-edit text-success text-white "></i>
                              </button>
                                <button type="button" class="btn btn-danger btn-sm m-2" data-id="{{$venue->id}}" data-bs-toggle="modal" data-bs-target="#deleteModal" id="getDeleteId">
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
        <div class="modal fade modal-default" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-dark text-white">
                  <h5 class="modal-title" id="venueModalLabel"> <i class="fas fa-plus    "></i> Add Venue Name</h5>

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
                            <label for="venu">Venu Name</label>
                            <input id="venuename" class="form-control" type="text" name="venuename" value="">
                        </div>



                  </div>
              </div>

                <div class="modal-footer form-group">
                  <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button  type="submit" class="btn btn-primary" id="SubmitCreatevenueForm">Add Venue</button>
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
                    <h5 class="modal-title" id="editModalLabel"> <i class="fas fa-edit    "></i> Edit Venue</h5>

                  </div>

                  <div class="modal-body">

                    <div class="alert alert-danger alert-error-edit alert-dismissible fade show" role="alert" style="display: none;">

                    </div>
                    <div class="alert alert-success alert-success-edit alert-dismissible fade show" role="alert" style="display: none;">


                    </div>
                    <div class="card">

                      <div class="card-body">

                        <div class="form-group m-2 " id="editid">

                          <input id="venue_id" class="form-control" type="hidden" name="venue_id" value="">
                      </div>
                            <div class="form-group m-2 " id="editname">
                                <label for="venue">Venue Name</label>
                                <input id="editvenuename" class="form-control" type="text" name="venuename" value="">
                            </div>


                      </div>
                    </div>
                  </div>
                  <div class="modal-footer form-group">
                    <button  type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button  type="submit" class="btn btn-primary" id="SubmitEditvenueForm">Update </button>
                  </div>

                </div>
              </div>
        </div>
        <!--Delete Modal-->
        <div class="modal fade modal-default" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <form action="" method="POST" id="DeletevenueForm">
              @csrf
              @method('DELETE')
            <div class="modal-content">
              <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="deleteModalLabel"> <i class="fas fa-trash"></i> Venue Delete</h5>

              </div>
              <div class="modal-body">
                <h4>Are you sure want to delete this venue?</h4>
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
  var deleteId;

    $('#datatable').DataTable();
    $('body').on('click', '#getDeleteId', function(){
            deleteId = $(this).data('id');
            console.log(deleteId);
            var form= document.getElementById('DeletevenueForm');
            form.action='/venue/'+deleteId;
    });
    $('body').on('click','#deleteSubmitBtn', function(){
     $('#deleteModal').hide();
      $('#datatable').DataTable();
  });


  // Create article Ajax request.
   $('#SubmitCreatevenueForm').click(function(e) {
            e.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('venue.store')}}",
                method: 'post',
                data: {
                    venuename: $('#venuename').val(),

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
                url: "venue/"+edit_id+"/edit",
                method: 'GET',
                dataType:'JSON',
                success: function(data) {
                    console.log(data.id);
                    $('#EditvenueModal').show();
                    $('input[name="venue_id"]').val(data.id);
                    $('input[name="venuename"]').val(data.venuname);






                }
            });
   });

  });


  $('#SubmitEditvenueForm').click(function(e) {

    e.preventDefault();
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
     var id=$('#venue_id').val();
     console.log(id);
    $.ajax({
        url: "venue/"+id,
        method: 'PUT',
        data: {

            venuename: $('#editvenuename').val(),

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


@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
<!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->

@endsection
@section('contents')
<section>
    <div class="row ">

        <div class="col-12 bg-dark text-white">

          <h5 class="m-2"><span class="me-2"><i class="fas fa-users"></i> </span>
            <span>User Account Setting</span>  </h5>

        </div>

       <div class="col-lg-12 mt-2">
          <div class="message m-1">
                <div class="alert alert-success text-success">

                </div>
                <div class="alert alert-errors text-danger">

                </div>
          </div>
       </div>
        <!-- Button trigger modal -->


    </div>
    <div class="row p-2 mt-2">
      <div class="col-lg-9 mt-4 mb-4 ">
          <div class="card">
              <div class="card-body p-1 d-flex justify-content-between">
                <input id="editUser_id" class="form-control" type="hidden" name="editUser_id" value="">
                  <div class="form-group m-1">
                    <label for="">Username</label>
                    <input type="text"class="form-control form-control-sm" name="username" id="username" placeholder="" value="">
                  </div>
                  <div class="form-group m-1">
                      <label for="">Email</label>
                      <input type="email"class="form-control form-control-sm" name="email" id="email" placeholder="" value="">
                    </div>
                    <div class="form-group m-1">
                      <label for="">Password</label>
                      <input type="password"class="form-control form-control-sm" name="password" id="password" placeholder="" value="">
                    </div>

                  <div class="form-group m-1">
                      <label for="my-select">Status</label>
                      <select id="status" class="form-control form-control-sm" name="status">
                          <option>Active</option>
                          <option>DeActive</option>
                      </select>
                  </div>
              </div>




          </div>

      </div>
      <div class="col-lg-3 mt-4 mb-4">
            <div class="form-group ">
              <button  id="Add-User"class="btn btn-primary btn-sm m-1 form-control ">Add User</button>
            </div>
            <div class="form-group ">
              <button  id="update-User" class="btn btn-success btn-sm m-1 form-control ">Update User</button>
            </div>
      </div>
      <div class="col-lg-12 mt-4 mb-4">
        <div class="card p-2">

            <div class="card-body">

              <div class="brand-records  table-responsive">
                <table class="table table-bordered table-sm" id="datatable" >

                    <thead class="thead-light mt-3 p-3 border">
                      <tr>
                        <th></th>
                        <th>Name</th>
                        <th>email</th>
                        <th>Email Verifed</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                      </tr>
                    </thead>
                  <tbody>
                  @foreach ($users as $user)


                      <tr>
                          <td><input class="form-control" type="hidden" name="" value="{{$user->id}}"> </td>
                          <td>{{$user->name}}</td>
                          <td>{{$user->email}}</td>
                          <td>{{$user->email_verified_at}}</td>
                          <td>{{$user->role }}</td>
                          <td>{{$user->Status  }}</td>
                          <td colspan="2">
                          <div class="d-flex justify-content-sm-between">

                              <button type="button" class="btn btn-success m-2" data-id="{{$user->id}}"  id="edit-User">
                                <i class="fas fa-edit text-success text-white "></i>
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
    <div>
</section>



@endsection
@section('scripts')
<!--
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.2/js/jquery.dataTables.js"defer></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>-->
<script src="{{ asset('plugin/DataTables/datatables.min.js') }}"></script>

<script>
$(window).on('load',function(){
    $('.alert-success').hide();
    $('.alert-errors').hide();

});
$(document).ready(function (){
  var deleteId;
    $('#datatable').DataTable();

 $('body').on('click','#Add-User', function(){
   //create route for inovice-no
      $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
      });
      $.ajax({
              url:"{{ route('addUser') }}",
              method:'post',
              data:{
                username :  $('#username').val() ,
                email    :  $('#email').val(),
                password :  $('#password').val(),
                status   :  $('#status').val(),
              },
              type:'json',
              success:function(data){


                            if(data.success){

                              $('.alert-success').show();
                              $('.alert-success').append('<strong><li>'+data.success+'</li></strong>');
                              $('.alert-success').hide();
                              $('#datatable').DataTable();
                              var interval =2000;
                                setInterval(() => {
                                  location.reload();
                                }, interval);

                            }else{
                              $.each(data.errors, function(key,value){
                                $('.alert-errors').show();
                              $('.alert-errors').append('<strong><li>' +value+'</li></strong>');
                              });





                            }






              },
      });

  });

var edit_id
$('body').on('click','#edit-User',function(){
    edit_id = $(this).data('id');
    var routename ="{{ route('editUser','id') }}";

    $.ajax({
            url:routeUrl(routename,edit_id),
            method:'get',
            dataType:'json',
            success:function(data){
              console.log(data);
              $('input[name="editUser_id"]').val(edit_id);
              $('input[name="username"]').val(data.name);
              $('input[name="email"]').val(data.email);
              $('select[name="status"]').val(data.status);

            },

    });


});

$('body').on('click','#update-User',function(e){
  routename ="{{ route('updateUser','id') }}";
   update = $('#editUser_id').val();
   console.log(update);
  $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
  });
  $.ajax({
          url: routeUrl(routename,update),
          method:'put',
          data:{
            id       :  $('#editUser_id').val(),
            username :  $('#username').val() ,
            email    :  $('#email').val(),
            password :  $('#password').val(),
            status   :  $('#status').val(),
          },
          type:'json',
          success:function(data){



                         if(data.success){

                           $('.alert-success').show();
                           $('.alert-success').append('<strong><li>'+data.success+'</li></strong>');
                           $('.alert-success').hide();
                           $('#datatable').DataTable();
                           var interval =2000;
                            setInterval(() => {
                              location.reload();
                            }, interval);

                         }else{
                           $.each(data.errors, function(key,value){
                            $('.alert-errors').show();
                            $('.alert-errors').append('<strong><li>' +value+'</li></strong>');
                           });





                         }






          },
  });

});
function routeUrl(routename,id){
    let url = routename;
    url = url.replace('id', id);
    console.log(url);
    return url;
}
});


</script>

@endsection


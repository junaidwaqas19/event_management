

<!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    -->
    <!-- Option 2: Separate Popper and Bootstrap JS -->
<!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"  crossorigin="anonymous"></script>
  -->
  <script src="{{ asset('bootstrap/js/bootstrap.js') }}"></script>


  <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<div class="modal fade" id="passwordChange" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Password Setting</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body align-item-center">
                <div class="message">
                        <div class="alert alert-password-success  alert-success" >

                        </div>
                        <div class="alert alert-password-errors  alert-danger" >

                        </div>
                </div>

            <div class="card-body ">

                        <div class="form-group p-1 m-1 ">
                            <input id="user_id" type="hidden" name="user_id" value="{{Auth::user()->id}}">
                            <label for="my-input">New Password</label>
                            <input id="newPassword" class="form-control form-control-sm" type="password" name="newPassword">
                        </div>
                        <div class="form-group p-1 m-1  ">
                            <label for="my-input">Password Confrim</label>
                            <input id="passwordConfrim" class="form-control form-control-sm" type="password" name="passwordConfrim">
                        </div>

                    </div>


      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="passwordSetting" >Save changes</button>
      </div>
    </div>
  </div>
</div>
<script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");

 toggleButton.onclick = function () {
            el.classList.toggle("toggled");
  };

history.pushState(null, null, document.URL);
window.addEventListener('popstate', function () {
    history.pushState(null, null, document.URL);
});
 $(window).on('load',function(){
        $('.alert').hide();
 });
 $('body').on('click','#password-modal',function(){
    $('.alert').hide();
 });

 $('body').on('click','#passwordSetting',function(){
      var newPass = $('#newPassword').val();
      console.log(newPass);
      var passwordConfrim = $('#passwordConfrim').val();
      var routename ="{{route('passwordSetting','id')}}" ;
      var user_id = $('#user_id').val();

      if(newPass==""){
             $('.alert-password-errors').show();
             $('.alert-password-errors').append('<strong><li>New Password cannot enter</li></strong>');
      }
      else if (newPass !== passwordConfrim){
             $('.alert-password-errors').show();
             $('.alert-password-errors').append('<strong><li>Password cannot match</li></strong>');
      }else{
      $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
         });
      $.ajax({

            url:updatePassword(routename,user_id),
            method:'put',
            type:'json',
            data:{

                newPassword :newPass,

            },

            success:function(data){





                            $('.alert-password-success').show();
                            $('.alert-password-success').append('<strong><li>'+data.success+'</li></strong>');






                    },
        });
 }
});

function updatePassword(routename ,id){
    let url = routename;
    url = url.replace('id', id);
    console.log(url);
    return url;

}

     history.go = function(){};



</script>



</body>

</html>

 @yield('scripts')

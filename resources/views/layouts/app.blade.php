






@auth


@include('include.header')



 <nav class="navbar navbar-expand-lg navbar-light bg-dark sticky-top">
    <div class="container-fluid">
      <div class="d-flex justify-content-between ">
         <img class="m-1 img-fluid rounded" src="{{ asset('logo/eventlogo.png') }}" alt="" style="widh:50px; height:40px;">
         <i class="fas fa-align-left text-white fs-4 me-3 m-2" id="menu-toggle"></i>

     </div>
        <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


      <div class="dropdown btn_main">
            <button class="btn btn_main dropdown-toggle " type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>{{ Auth::user()->name}}
            </button>
        <ul class="dropdown-menu btn_main dropdown-menu-end" aria-labelledby="dropdownMenuButton2">
            <li><a class="dropdown-item  btn_main btn p-2"href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                 <i class="far fa-sign-out "></i>Log Out</a>
                <form action="{{ route("logout") }}" method="post" class="d-none" id="logout-form">
                    @csrf
                </form>
            </li>
            <li><a class="dropdown-item  btn_main btn p-2" type="button"  data-bs-toggle="modal" data-bs-target="#passwordChange" id="password-modal">
                <i class="fas fa-key"></i> Password Setting</a>

            </li>
            <li><a class="dropdown-item btn_main btn p-2" href="#">
               <i class="fas fa-meteor"></i> DashBoard</a></li>

        </ul>
        </div>
    </div>
</nav>
<!--End Of Navbar-->

<!--Canvas-->



  <!--End Of Canva-->
      <div class="d-flex" id="wrapper">
         @include('include.sidebar')
         <div class="page-content-wrapper">

             <div class="container-fluid mt-4 shadow box p-4 " >

                  @yield('contents')
             </div>
         </div>
      </div>


@include('include.footer')
@endauth





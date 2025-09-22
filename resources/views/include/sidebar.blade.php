@php
  $prefix = Request::route()->getPrefix();
  $route  = Route::current()->getName();
//  dd($route);

@endphp

<div class=" shadow bg-color bg-gardient  " id="sidebar-wrapper">


  <div class=" border-right min-vh-100  mb-2">

        <div class="list-group list-group-flush overflow-auto vh-100 my-3 ">


                                    <a href="{{url('/dashboard')}}" class=" list-group-item list-group-item-action bg-transparent text-white   px-3  {{ ($route=='dashboard')? 'active':'' }}">
                                     <span class="me-2">  <i class="fas fa-meteor"></i></span>
                                     <span>Dashboard</span>
                                     </a>

                          @if(Auth::user()->isAdmin() )



                                   <a href="{{url('/user')}}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3   {{ ($route=='user.index')? 'active':'' }}">
                                   <span class="me-2"><i class="fas fa-users"></i> </span>
                                   <span>Users</span>
                                   </a>


                                     <a href="{{url('/cateogries')}}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='categories.index')? 'active':'' }}">
                                     <span class="me-2"><i class="fas fa-list"></i></span>
                                     <span>Main Category</span>
                                     </a>


                                     <a href="{{url('/brands') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='brand.index')? 'active':'' }}">
                                     <span class="me-2"><i class="fas fa-archive"></i></span>
                                     <span>Brand Name</span>
                                     </a>


                                     <a href="{{url('units') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='units.index')? 'active':'' }}">
                                     <span class="me-2"><i class="fas fa-balance-scale"></i></span>
                                     <span>Item Unit</span>

                                     </a>


                                     <a href="{{ url('/foods_item') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='food_iten.index')? 'active':'' }}">
                                      <span class="me-2"><i class="fas fa-hamburger"></i></span>
                                      <span>Food Item</span>

                                     </a>




                                     <a href="{{url('/setup') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='setup.index')? 'active':'' }}">
                                     <span class="me-1"><i class="fas fa-cogs"></i></span>
                                     <span>Setup Item</span>
                                     </a>


                                      <a href="{{ url('/venue') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='venue.index')? 'active':'' }}">
                                      <span class="me-1"><i class="fas fa-building"></i></span>
                                      <span>Venus</span>

                                     </a>


                                      <a href="{{ url('/Hall') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='hall.index')? 'active':'' }}">
                                      <span class="me-1"><i class="fas fa-image    "></i></span>
                                      <span>Hall Setting</span>

                                     </a>

                                 @endif

                                   <hr class="dropdown-divider bg-white" />

                                 <a class="text-white px-1 ">

                                      <span><i class="fas fa-calendar-times"></i></span> <span class="bg-bold">Event Booking</span>

                                 </a>

                                   <hr class="dropdown-divider bg-white" />


                                     <a href="{{ url('/qoutation') }}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='qoutation.index')? 'active':'' }}">
                                     <span class="me-1"><i class="fas fa-file-invoice    "></i></span>
                                     <span>Qoutation</span>
                                     </a>





                                   <a href="{{url('/eventReports')}}" class=" list-group-item list-group-item-action bg-transparent text-white  px-3 {{ ($route=='eventReports')? 'active':'' }}">
                                   <span class="me-1"><i class="fas fa-calendar-alt"></i></span>
                                   <span>Event Report</span>
                                   </a>
                                   <hr class="dropdown-divider bg-white mt-4" />



        </div>



  </div>
</div>

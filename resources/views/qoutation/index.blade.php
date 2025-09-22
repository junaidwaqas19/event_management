@extends('layouts.app')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugin/DataTables/datatables.min.css') }}"/>
 <!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->
@endsection

@section('contents')
<section>
    <div class="row ">
       @include('pitial.message')
     <div class="col-12 d-flex justify-content-between bg-dark p-2">

          <h5 class="text-white align-start text-light"><span class="me-2"><i class="fas fa-file-invoice    "></i></span>
                    <span>Qoutation</span></h5>
          <div class="qoutation-setting">
              <!-- Button trigger modal -->
              <button type="button" class="btn btn-primary btn-sm m-1 p-1" data-bs-toggle="modal" data-bs-target="#customerList">
                All Customer
              </button>
                <button type="button" class="btn btn-primary btn-sm m-1 p-1" data-bs-toggle="modal" data-bs-target="#customerModal">
                  <i class="fas fa-user m-1"></i> Add Customer
              </button>
            <button type="button" class="btn btn-primary btn-sm m-1 p-1" data-bs-toggle="modal" data-bs-target="#eventModal">
               <i class="fas fa-venus  m-1  "></i> Add Event
            </button>
            <button type="button" class="btn btn-primary btn-sm m-1 p-1" data-bs-toggle="modal" data-bs-target="#foodModal"><i class="fas fa-cocktail"></i> Food Item</button>
            <button type="button" class="btn btn-primary btn-sm m-1 p-1" data-bs-toggle="modal" data-bs-target="#setupModal"><i class="fas fa-club"></i>  Setup Item</button>

          </div>


     </div>


      <div class="col-lg-12 p-2 ">
                <div class="card border p-2">
                  <div class="card-body">
                        <div class="table-responsive p-2">
              <table class="table display" >
                <thead>

                    <th></th>
                    <th>Qout No</th>
                    <th>Qout Date</th>
                    <th>Customer Name</th>
                    <th>Event Type</th>
                    <th>Event Date</th>
                    <th>Event Status</th>
                    <th>Invoice Amount</th>
                    <th>Total Paid</th>

                    <th>User ID </th>

                    <th>Action</th>

                </thead>
              <tbody>
              @foreach ($qoutations as $qoutation)
                    <tr>
                        <td ><input class="form-control" type="hidden" name="" value="{{$qoutation->id}}"></td>
                        <td id="event-qout-{{$qoutation->eventDetail->id}}">{{$qoutation->qoutNo}}</td>
                        <td>{{$qoutation->created_at}}</td>
                        <td>{{$qoutation->customer->cname}}</td>
                        <td>{{$qoutation->eventDetail->eventType}}</td>
                        <td>{{$qoutation->eventDetail->bookingDate}}</td>
                        <td>{{$qoutation->eventDetail->Status}}</td>
                        <td class="text-end">{{ number_format($foodQout->foodSale($qoutation->id)+$setupQout->setupSale($qoutation->id),2)}}</td>
                        <td class="text-end">{{ isset($qoutation->invoiceGenerator->id)?number_format($invoPay->PaymentReceived($qoutation->invoiceGenerator->id),2):0.00}}</td>
                        <td>{{$qoutation->eventDetail->user->name }}

                        <td colspan="4" class="d-flex justify-content-between">
                          <div class="btn-group">
                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                              Event Action
                            </button>
                            <ul class="dropdown-menu">
                              <li>
                                <a href ="{{ route('eventInvoice',$qoutation->qoutNo) }}"  class="btn btn-warning btn-sm m-1"><i class="fas fa-edit"></i>Event Invoice</a>
                              </li>
                              <li>
                                <a href ="{{ route('PDFInvoice',$qoutation->qoutNo) }}" target="_blank" class="btn btn-danger btn-sm m-1"><i class="fas fa-edit"></i>Qoutation PDF</a>
                              </li>
                              <li>
                                <a href ="{{ route('invoiceInfo',$qoutation->qoutNo) }}"  class="btn btn-info btn-sm m-1"><i class="fas fa-edit"></i>Event Payment</a>
                              </li>
                              <li>
                                <a id ="editEventDetail"  data-id="{{$qoutation->eventDetail->id }}" data-bs-toggle="modal" data-bs-target="#eventModal" class="btn btn-success btn-sm m-1"><i class="fas fa-edit"></i>Event</a>
                              </li>
                              <li>
                                <a id ="eventFoodDetail"    data-id="{{$qoutation->eventDetail->id }}" data-bs-toggle="modal" data-bs-target="#foodModal"  class="btn btn-success btn-sm m-1 "><i class="fas fa-plus"></i>/<i class="fas fa-edit"></i>Food</a>
                              </li>
                              <li>
                                <a id ="eventSetupDetail"   data-id="{{$qoutation->eventDetail->id }}" data-bs-toggle="modal" data-bs-target="#setupModal"  class="btn btn-success btn-sm m-1"><i class="fas fa-plus"></i>/<i class="fas fa-edit"></i>Setup</a>
                              </li>
                            </ul>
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

<!--Customer Registration-->
    <div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
              <h5 class="modal-title" id="customerModalLabel">Add Customer</h5>

            </div>

          <div class="modal-body">
             <div class="alert alert-danger alert-error-customer alert-dismissible fade show" role="alert" style="display: none;">

             </div>
             <div class="alert alert-success alert-success-customer alert-dismissible fade show" role="alert" style="display: none;">


             </div>
              <div class="card">


                   <div class="card-body">

                     <!--<form method="POST" id="#customerDetail" >-->


                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-between">
                                <div class="form-group m-2">
                                  <label for="customer">Customer Name</label>
                                  <input id="customer_id" type="hidden" name="customer_id" value="">
                                  <input id="customername" class="form-control form-control-sm" type="text" name="customername" value="">
                                  <span class="text-danger modal-error-text customername_error"></span>

                                </div>
                                <div class="form-group m-2 " >
                                  <label for="Customer">Email Address</label>
                                  <input id="emailaddress" class="form-control form-control-sm" type="text" name="emailaddress" value="">
                                  <span class="text-danger modal-error-text emailaddress_error"></span>
                              </div>
                              <div class="form-group m-2">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="0321-4447628" pattern="[0-9]{4}-[0-9]{7}" class="form-control form-control-sm" value="">
                                <span class="text-danger modal-error-text phone_error"></span>

                              </div>
                            </div>
                            <div class="col-lg-12 d-flex justify-content-between">


                              <div class="form-group m-2">
                                  <label for="my-select">Customer Type</label>
                                  <select id="customertype" class="form-control form-control-sm" name="customertype" value="">
                                      <option >Walk In Customer</option>
                                      <option >Marriage Hall</option>
                                  </select>
                                  <span class="text-danger modal-error-text customertype_error"></span>
                              </div>
                                <div class="form-group m-2">
                                    <label for="address">Address</label>
                                  <textarea class="form-control form-control-sm" name="address" id="address" cols="40" rows="2"></textarea>
                                  <span class="text-danger modal-error-text address_error"></span>
                                </div>
                            </div>
                          </div>




                        <div class="form-group">
                           <button type="submit" class="btn btn-success" id="SubmitCreateCustomerForm">Save</button>
                           <button type="submit" class="btn btn-success" id="SubmitUpdateCustomerForm">Update</button>
                        </div>
                 <!--     </form>-->
                 </div>
              </div>

             </div>
              <div class="modal-footer ">
                 <div class="form-group">
                    <button id="custBtnClose"type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button   class="btn btn-primary" >Add Event Detail</button>
                    <button   class="btn btn-primary" id="all-customer-show">All Customer</button>
                 </div>
              </div>

          </div>

      </div>
    </div>

    <!--Customer all list -->
    <div class="modal fade" id="customerList" tabindex="-1" aria-labelledby="customerListLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg ">
        <div class="modal-content">
          <div class="modal-header bg-dark text-white">
               <h5 class="modal-title" id="customerModalLabel">All Customer</h5>


          </div>
          <div class="modal-body">
            <div class="card ">
              <div class="card-header bg-dark text-white" style="height:35px;">
                <h6>Customer Record</h6>
              </div>
              <div class="card-body p-1">
                <div class="table-responsive  p-1" id="customer-table">
                  <table class="table display" id="customer-record">
                    <thead>
                      <tr>
                        <th ></th>
                        <th >Name</th>
                        <th >Email</th>
                        <th >MobileNo</th>
                        <th >Customer</th>
                        <th >Location</th>
                        <th class="text-center" >Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($customers as $customer)
                      <tr>


                          <td><input class="form-control" type="hidden" name=""value="{{$customer->id }}"></td>
                          <td>{{$customer->cname }}</td>
                          <td>{{$customer->emailAddress }}</td>
                          <td>{{$customer->phonenumber }}</td>
                          <td>{{$customer->customerType }}</td>
                          <td>{{$customer->Address }}</td>

                      <td colspan="2" class="d-flex justify-content-between">
                        <button class="btn btn-success btn-sm m-1 edit-customer" data-id="{{$customer->id}}"><i class="fas fa-edit    "></i></button>

                      </td>


                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" id="custBtnClose"class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="add-new-Customer">Add Customer</button>
          </div>
        </div>
      </div>
    </div>
<!--Event-->
    <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true" style="margin-top:-5px">
      <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
              <h5 class="modal-title" id="eventModalLabel">Event</h5>
              <div class="customer-info">
                <div class="input-group bg-dark">
                  <input class="form-control form-control-sm" type="tel" name="event-customerphone" placeholder="xxx-xxxxxxx"
                   id="event-customerphone"  pattern="[0-9]{4}-[0-9]{7}" >

                  <div class="input-group-append  ">
                    <span class="input-group-text text-white bg-dark " id="my-addon"><i class="fas fa-search  "></i></span>
                  </div>
                </div>


              </div>
            </div>

          <div class="modal-body">

             <div class="alert alert-danger alert-error-event alert-dismissible fade show" role="alert" style="display: none;">

             </div>
             <div class="alert alert-success alert-success-event alert-dismissible fade show" role="alert" style="display: none;">


             </div>








                    <div class="row  ">
                      <div class="col-lg-12 ">
                        <div class="card Shadow">
                          <div class="card-header bg-dark text-white " style="height:35px">
                             <h6>Customer Information</h6>
                          </div>
                          <div class="card-body d-flex justify-content-between ">
                             <div class=" d-flex justify-content-between" >
                              <span >Name: </span>

                              <span class="" id="event-customername"></span>
                            </div>
                            <div class=" d-flex justify-content-between" >
                              <span  >Customer Type: </span>
                              <span  id="event-customertype"></span>

                            </div>
                             <input class="form-control" type="hidden" name="event-customer_id" id="event-customer_id" value="">
                          </div>

                        </div>


                      </div>
                     <div class="col-lg-12 event-card">
                      <div class="card shadow">
                        <div class="card border">
                          <div class="card-header bg-dark text-white " style="height:35px">
                             <h6>Event Detail</h6>
                          </div>
                          <div class="card-body">

                               <div class="row">
                                     <input type="hidden" name="event_detail_id" id="event_detail_id"value="">
                                   <div class="col-lg-12 d-flex justify-content-between">
                                         <div class="form-group m-1" >
                                            <label for="">Event Date</label>
                                            <input type="date" class="form-control form-control-sm datepicker" name="eventdate" id="eventdate"  placeholder="Enter the booking datepicker" value="" style="width:135px !important">
                                          </div>

                                          <div class="form-group m-1" >
                                            <label for="my-select">Venue Type</label>
                                            <select id="venuType" class="form-control form-control-sm" name="venuType" value="">
                                               <option >Select Event Venu</option>
                                               @foreach ($venues as $venue)
                                                   <option value="{{$venue->id}}">{{$venue->venuname}}</option>
                                               @endforeach

                                            </select>

                                          </div>
                                          <div class="form-group m-1"style="width:100px !important">
                                            <label for="eventperson">N.Of Person</label>
                                            <input type="number" class="form-control form-control-sm" name="eventperson" id="eventperson"  placeholder="Enter the booking date" value="">
                                         </div>
                                   </div>
                                  <div class="col-lg-12 d-flex justify-content-between">
                                      <div class="form-group m-1">
                                        <label for="my-select">Event Type</label>
                                        <select id="eventType" class="form-control form-control-sm" name="eventType" value="">
                                          <option>Custom</option>
                                          <option>In Door</option>
                                          <option>Out Door</option>
                                        </select>
                                      </div>
                                      <div class="form-group m-1">
                                        <label for="my-select">Event Type</label>
                                        <select id="eventshift" class="form-control form-control-sm" name="eventshift" value="">
                                          <option>Event Shift</option>
                                          <option >Morning</option>
                                          <option >AfterNoon</option>
                                          <option >Night</option>
                                        </select>
                                      </div>
                                      <div class="form-group m-1" >
                                      <label for="">Event Time</label>
                                      <input type="text"  class="form-control form-control-sm" name="eventtime" id="eventtime"  placeholder="" value="">

                                    </div>



                                  </div>
                                  <div class="col-lg-12 d-flex flex-inline mt-2">



                                     <div class="form-group m-1">
                                       <label for="my-select">Event Status</label>
                                       <select id="eventstatus" class="form-control form-control-sm" name="eventstatus" value="">
                                         <option>Approved</option>
                                         <option>Pending</option>
                                         <option>Cancel</option>
                                         <option>Finished</option>
                                       </select>
                                     </div>


                                     <div class="form-group m-1 " id="event-hallInfo" style="margin-left: 4.6rem !important;">


                                      <select name="event-hall[]" id="event-hall" class="halls-selector form-control form-control-sm " multiple>
                                       <label for="">Hall Portion</label>
                                        <option >Select Hall Portion</option>
                                         @foreach ($halls as $hall)
                                             <option value="{{ $hall->id }}">{{$hall->portionCategory }}</option>
                                         @endforeach
                                      </select>
                                 </div>
                                  </div>

                              </div>
                          </div>
                        </div>
                      </div>
                     </div>


                    </div>








             </div>
              <div class="modal-footer ">
                 <div class="form-group">
                    <button id="eventBtnClose" type="button"  class="btn btn-secondary"  data-bs-dismiss="modal">Close</button>
                    <button  type="submit" class="btn btn-primary" id="SubmitCreateEventForm">Register Event</button>
                    <button  type="submit" class="btn btn-primary eventFoodQoutNo"  id="" >Add Food</button>
                    <button  type="submit" class="btn btn-primary eventSetupQoutNo" id="" >Add Setup</button>
                    <button  type="submit" class="btn btn-primary" id="SubmitUpdateEventForm">Edit</button>
                 </div>
              </div>

          </div>

      </div>
    </div>
<!--Food-->
    <div class="modal fade" id="foodModal" tabindex="-1" aria-labelledby="foodModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
              <h5 class="modal-title" id="qoutationModalLabel">Food Item</h5>

            </div>

          <div class="modal-body">

             <div class="alert alert-danger alert-error-food alert-dismissible fade show" role="alert" style="display: none;">

             </div>
             <div class="alert alert-success alert-success-food alert-dismissible fade show" role="alert" style="display: none;">


             </div>





                  <div class="row p-0 ">
                    <div class="col-lg-12 p-0 mt-2 ">
                      <div class="card Shadow p-o">
                        <div class="card-header bg-dark text-white " style="height:35px">
                           <h6>Event Information</h6>
                        </div>
                        <div class="card-body ">

                          <div class="customer-information   m-0">
                            <table class="table">
                              <thead class="">
                                <tr>
                                  <th>Customer Name</th>
                                  <th>Qout No</th>
                                  <th>Venu Type</th>
                                  <th>Event Person</th>
                                  <th>Event Date</th></tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td id="food-eventcname"></td>
                                  <td id="food-eventqoutNo"></td>
                                  <td id="food-eventvenu"></td>
                                  <td id="food-eventperson"></td>
                                  <td id="food-eventDate"></td>
                                </tr>
                              </tbody>
                            </table>


                          </div>


                        </div>
                      </div>


                    </div>

                   <div class="col-lg-12  qoutation-item mt-2">
                    <div class="card shadow">
                      <div class="card-header bg-dark text-white" style="height:35px">
                         <h6 id="qoutation-item">Food Item</h6>
                      </div>
                      <div class="card-body">
                        <div class="row">

                          <div class="col-lg-12 d-flex justify-content-between">

                            <div class="form-group m-1">
                              <label for="Category">Category</label>

                              <select id="foodcategory" class="form-control form-control-sm" name="foodcategory">
                               <option id="foodcategory">Select Category</option>
                                @foreach ($foodCate as $fc)
                                    <option name="foodcategory[]" value="{{$fc->id}}">{{$fc->name}}</option>
                                @endforeach
                             </select>
                            </div>

                            <div class="form-group m-1">
                              <label for="foodItem">FoodItem</label>
                              <select id="foodItem" class="form-control form-control-sm" name="foodItem">

                             </select>
                            </div>
                            <div class="form-group m-1" style="width:150px">
                              <label for="Unit">Unit</label>
                              <input type="text" class="form-control form-control-sm" name="foodunit" id="foodunit"  placeholder="">

                             </div>

                          </div>
                          <div class="col-lg-12 d-flex justify-content-between mt-1">
                            <div class="form-group m-1">
                              <label for="my-input">Quantity</label>
                              <input id="foodQuantity" class="form-control form-control-sm" type="number" name="foodQuantity">
                            </div>
                         @if (Auth::user()->isAdmin())
                            <div class="form-group m-1" >
                              <label for="cost-price">Cost Price</label>
                              <input type="number"
                                class="form-control form-control-sm" name="foodcostPrice" id="foodcostPrice"  placeholder="">

                            </div>
                         @endif

                             <div class="form-group m-1" >
                              <label for="Unit">Sale Price</label>
                              <input type="number"
                                class="form-control form-control-sm" name="foodsalePrice" id="foodsalePrice"  placeholder="">

                            </div>
                          @if (Auth::user()->isAdmin())
                              <div class="form-group m-1" >
                                <label for="Unit">Profit Ratio</label>
                                <input type="number"
                                  class="form-control form-control-sm" name="foodprofitRatio" id=""  placeholder="">

                              </div>
                          @endif


                          </div>
                          <div class="col-lg-12 d-flex flex-inline ">
                            <div class="form-group m-1">
                               <button value="submit" id="SubmitCreateFoodForm" data-id="" class="btn btn-primary btn-sm ">Save</button>
                            </div>

                            <div class="form-group m-1">
                             <button class="btn btn-danger btn-sm ">Reset</button>
                            </div>
                         </div>
                      </div>

                      </div>

                    </div>



                   </div>
                   <div class="col-lg-12">
                       <div class="card">
                         <div class="card-header bg-dark text-white " style="height:35px;">
                             <h6>Food Records</h6>

                         </div>
                         <div class="card-body table-responsive">
                            <table id="qoutfoodOrder" class="table table-light">
                              <thead class="thead-light food-heading">

                              </thead>
                              <tbody class="food-table-data">

                              </tbody>

                            </table>
                            <div class="  border-outline food-summary text-center bg-dark ">

                                   <table class="table  ">
                                     <thead class="thead-light text-white">
                                       <tr>
                                         <th>Total Item</th>
                                         <th>Total Amount</th>
                                       </tr>
                                     </thead>
                                     <tbody>
                                       <tr class="text-white">

                                         <td id="food-item"></td>
                                         <td id="food-Amount"></td>
                                       </tr>
                                     </tbody>
                                   </table>




                            </div>
                         </div>

                       </div>
                   </div>

                  </div>












             </div>
              <div class="modal-footer ">
                 <div class="form-group">
                    <button  id="foodBtnClose" type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button  id=""  class="btn btn-primary addSetup" >Add Setup</button>
                    <a  id="qoutationEventFood"    href="" class="btn btn-success" >Invoice</a>
                    <a  id="qoutationEventPdf"     href="" class="btn btn-danger" target="_blank" >PDF Print</a>
                    <a  id="qoutationEventPayment" href="" class="btn btn-warning" >Payment</a>
                 </div>
              </div>

          </div>

      </div>
    </div>
<!--Setup-->
    <div class="modal fade" id="setupModal" tabindex="-1" aria-labelledby="setupModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                  <h5 class="modal-title" id="qoutationModalLabel">Setup</h5>
                  <div class="customer-info">
                    <div class="input-group bg-dark">
                      <input class="form-control form-control-sm" type="text" name="" placeholder="Recipient's text" aria-label="Recipient's " aria-describedby="my-addon">
                      <div class="input-group-append  ">
                        <span class="input-group-text text-white bg-dark " id="my-addon"><i class="fas fa-search  "></i></span>
                      </div>
                    </div>


                  </div>
                </div>

              <div class="modal-body">

                <div class="alert alert-danger alert-error-setup alert-dismissible fade show" role="alert" style="display: none;">

                </div>
                <div class="alert alert-success alert-success-setup alert-dismissible fade show" role="alert" style="display: none;">


                </div>








                        <div class="row  ">
                          <div class="col-lg-12 ">
                            <div class="card Shadow">
                              <div class="card-header bg-dark text-white " style="height:35px">
                                <h6>Customer Information</h6>
                              </div>
                              <div class="card-body ">
                              <div class="customer-information   m-0">
                                <table class="table">
                                  <thead class="">
                                    <tr>
                                      <th>Customer Name</th>
                                      <th>Qout No</th>
                                      <th>Venu Type</th>
                                      <th>Event Person</th>
                                      <th>Event Date</th></tr>
                                  </thead>
                                  <tbody>
                                    <tr>
                                      <td id="setup-eventcname"></td>
                                      <td id="setup-eventqoutNo"></td>
                                      <td id="setup-eventvenu"></td>
                                      <td id="setup-eventperson"></td>
                                      <td id="setup-eventDate"></td>
                                    </tr>
                                  </tbody>
                                </table>


                              </div>


                              </div>
                            </div>


                          </div>

                        <div class="col-lg-12  qoutation-item mt-2">
                          <div class="card shadow">
                            <div class="card-header bg-dark text-white" style="height:35px">
                              <h6 id="qoutation-item">Setup Item</h6>
                            </div>
                            <div class="card-body">
                              <div class="row">

                                <div class="col-lg-12 d-flex justify-content-between">
                                  <div class="form-group m-1">
                                    <label for="Input"> Brand</label>
                                    <select id="brandname" class="form-control form-control-sm" name="brandname">
                                      <option id="selectItem">Select Brand</option>
                                      @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                      @endforeach
                                  </select>
                                  </div>
                                  <div class="form-group m-1">
                                    <label for="setupcategory">Category</label>

                                    <select id="setupcategory" class="form-control form-control-sm" name="setupcategory">

                                  </select>
                                  </div>

                                  <div class="form-group m-1">
                                    <label for="setupitem">Setup Item</label>
                                    <select id="setupitem" class="form-control form-control-sm"  name="setupitem">

                                  </select>
                                  </div>

                                </div>
                                <div class="col-lg-12 d-flex justify-content-between mt-1">
                                  <div class="form-group m-1">
                                    <label for="setupQuantity"> Quantity</label>
                                    <input type="text" class="form-control form-control-sm" name="setupQuantity" id="setupQuantity" value=""  placeholder="" style="width:4rem;">

                                  </div>
                                  <div class="form-group m-1">
                                    <label for="setupunit"> Unit</label>
                                    <input type="text" class="form-control form-control-sm" name="setupunit" id="setupunit" value=""  placeholder="" style="width:3rem;">

                                  </div>
                               @if (Auth::user()->isAdmin())
                                 <div class="form-group m-1" >
                                  <label for="setupcostPrice">Cost Price</label>
                                  <input type="number"
                                    class="form-control form-control-sm" name="setupcostPrice" id="setupcostPrice" style="width:5rem;" placeholder="">

                                </div>
                              @endif

                                  <div class="form-group m-1" >
                                    <label for="setupsalePrice">Sale Price</label>
                                    <input type="number"
                                      class="form-control form-control-sm" name="setupsalePrice" id="setupsalePrice"  placeholder=""  style="width:5rem;">

                                  </div>
                                @if (Auth::user()->isAdmin())
                                <div class="form-group m-1" >
                                  <label for="setupprofitratio">Profit Ratio</label>
                                  <input type="number"
                                    class="form-control form-control-sm" name="setupprofitRatio" id=""  placeholder="">

                                </div>
                                @endif

                                </div>

                                <div class="col-lg-12 d-flex flex-inline ">
                                  <div class="form-group m-1">
                                      <button id="SubmitCreatesetupForm" class="btn btn-primary btn-sm " value="submit" id="">Save</button>
                                  </div>
                                  <div class="form-group m-1">
                                    <button class="btn btn-danger btn-sm ">Reset</button>
                                </div>
                                </div>
                            </div>

                            </div>

                          </div>



                        </div>
                        <div class="col-lg-12">
                            <div class="card">
                              <div class="card-header bg-dark text-white" style="height: 35px;">
                                  <h6>Setup Record</h6>
                              </div>
                              <div class="card-body table-responsive">
                                  <table id="qoutsetupOrder" class="table table-light">
                                    <thead class="thead-light setup-heading">

                                    </thead>
                                    <tbody class="setup-table-data">



                                    </tbody>

                                  </table>
                                  <div class="  border-outline setup-summary text-center bg-dark ">

                                      <table class="table  ">
                                        <thead class="thead-light text-white">
                                          <tr>
                                            <th>Total Item</th>
                                            <th>Total Amount</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                          <tr class="text-white">

                                            <td id="setup-item"></td>
                                            <td id="setup-Amount"></td>
                                          </tr>
                                        </tbody>
                                      </table>




                                </div>
                              </div>

                            </div>
                        </div>

                        </div>








                </div>
                  <div class="modal-footer ">
                    <div class="form-group">
                        <button  id="eventBtnClose" type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <a href="" id="EventSetupQoutation"  type="submit" class="btn btn-primary" >Show </a>
                        <a  id="setupEventPdf"     href="" class="btn btn-danger" target="_blank">PDF Print</a>
                        <a  id="setupEventPayment" href="" class="btn btn-warning" >Payment</a>
                    </div>
                  </div>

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
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
 var qoutNo;


$(window).on('load',function(){
    $('#event-hallInfo,select[name="hall-event"]').hide();
});
$('body').on('click','#qoutationEvent',function(){
    $('#eventQoutationModal').modal('show');
});
$('#eventDetail, select[name="eventshift"]').on('change',function(){
    var eventShift = $(this).val();
    var morningTime ="10:00am To 11:30am";
    var afterNoonTime ="12:00pm To 04:00pm";
    var NightTime ="07:00PM To 10:00PM";
    console.log(eventShift);
    if(eventShift =='Morning'){

      $('input[name="eventtime"]').val(morningTime);
    }else if(eventShift=='AfterNoon'){
      $('input[name="eventtime"]').val(afterNoonTime);
    }else if(eventShift=='Night'){
      $('input[name="eventtime"]').val(NightTime);
    }else{
       $('.alert-error-event').show();
       $('.alert-error-event').append('<i>PLease Enter the shift</i>');
    }
});

// Food Qoutation
  $(document).ready(function(){
      $('#setupDetail, select[name="brandname"]').on('change', function() {
            var brand_id = $(this).val();
            console.log(brand_id);
            var routename = "{{ route('setupcategory','id') }}"
            if(brand_id) {
                $.ajax({url: routeUrl(routename,brand_id),
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                        console.log(data);

                        $('select[name="setupcategory"]').empty();
                        $('select[name="setupcategory"]').append('<option> Select Category</option>');
                        $.each(data, function(key, value) {
                            console.log(key);
                            console.log(value);
                            $('select[name="setupcategory"]').append('<option name="setupcategory[]" value="'+ value['id'] +'">'+ value['name'] +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="setupcategory]').empty();
            }
    });
        $('#setupDetail, select[name="setupcategory"]').on('change', function() {
            var setupcategory_id = $(this).val();
            var routename ="{{ route('setuplist','id') }}"
            if(setupcategory_id) {
                $.ajax({url:routeUrl(routename,setupcategory_id),
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                        console.log(data);

                        $('select[name="setupitem"]').empty();
                        $('select[name="setupitem"]').append('<option> Select setup item</option>');
                        $.each(data.setupitem, function(key, value) {
                            console.log(key);
                            console.log(value);

                            $('select[name="setupitem"]').append('<option name="setupitem[]" value="'+ value['id'] +'">'+ value['pname'] +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="setupitem]').empty();
            }
        });
    $('#setupDetail,select[name="setupitem"]').on('change',function(){

          // get order no value
            var setup_id = $(this).val();
            // test the value
            routename="{{ route('SetupItemDetail','id') }}";
            //condition id value is not null
            if(setup_id){
                // call ajax and pass order id variable
                $.ajax({url:routeUrl(routename,setup_id),
                      type:"GET",
                      dataType:"json",
                      // message if result get successfully
                      success:function(data){
                        console.log(data);
                          // assgin value to order id
                          $('input[name="setupunit"]').val(data.name);
                          // assgin value to order no
                          $('input[name="setupcostPrice"]').val(data.costPrice);
                          // assgin value to order by
                          $('input[name="setupsalePrice"]').val (data.salePrice);
                          // assgin value to created at

                          $('input[name="setupprofitRatio"]').val (data.salePrice-data.costPrice);
                      }
            });
            }
        });
    });

/***** Customer crud***/

    $(document).ready( function () {
              $('table.display').DataTable();

    });
$('body').on('click','#eventBtnClose',function(){
  //$('table.display').DataTable();



                         location.reload();


});
$('body').on('click','#foodBtnClose',function(){
  location.reload();
});
$('body').on('click','#setupBtnClose',function(){
  location.reload();
});
$('body').on('click','#custBtnClose',function(){
  location.reload();
});
var customer_id;
$('#SubmitCreateCustomerForm').click(function(e) {
              e.preventDefault();

              console.log($('#customertype').val());
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });
              $.ajax({
                  url: "{{ route('customerRegistration') }}",
                  method: 'post',
                  data: {
                    customername: $('#customername').val(),
                    emailaddress: $('#emailaddress').val(),
                    phone:        $('#phone').val(),
                    customertype:$('#customertype').val(),
                    address:$('#address').val(),
                  },

                  success: function(result) {
                    console.log(result);
                      if(result.errors) {
                          $('.alert-customer').html('');
                          $.each(result.errors, function(key, value) {
                              $('.alert-error-customer').show();
                              $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                          });
                      } else {
                          $('.alert-danger').hide();
                          $('.alert-success-customer').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                        // $('table.display').DataTable().ajax.reload();

                          // after insert hide success message

                          $('.alert-success-customer').hide();
                          $('#customerModal').modal('hide');
                          // send customer information

                          $('#event-customername').text(result.lastRecord.cname);
                          $('#event-customertype').text(result.lastRecord.customerType);
                          $('input[name="event-customer_id"]').val(result.lastRecord.id);
                          $('#eventModal').modal('show');


                      }
                  },
              });

});
$('body').on('click','#add-new-Customer',function(){
  $('#customerList').modal('hide');
  $('#customerModal').modal('show');
});
$('body').on('click','#all-customer-show',function(){

  $('#customerModal').modal('hide');
  $('#customerList').modal('show');
  $('table.display').DataTable().ajax.reload();
});
$('body').on('click','.edit-customer',function(){
    var edit_id =$(this).data('id');
    console.log(edit_id);
        routename ="{{route('editCustomer','id')}}";
    $.ajax({
         url:routeUrl(routename,edit_id),
         method:'get',
         type:'json',
         success:function(data){
                $('input[name="customer_id"]').val(data.id);
                $('input[name="customername"]').val(data.cname);
                $('input[name="emailaddress"]').val(data.emailAddress);
                $('input[name="phone"]').val(data.phonenumber);
                $('select[name="customerType"]').val(data.customerType);
                $('textarea[name="address"]').val(data.Address);
                $('#customerList').modal('hide');
                $('#customerModal').modal('show');

         }
    });
});
$('#SubmitUpdateCustomerForm').click(function(e) {
              e.preventDefault();

            var customer_id = $('#customer_id').val();
            console.log(customer_id);
            routename ="{{route('updateCustomer','id')}}"
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });
              $.ajax({
                  url: routeUrl(routename,customer_id),
                  method: 'put',
                  data: {
                    customername: $('#customername').val(),
                    emailaddress: $('#emailaddress').val(),
                    phone:        $('#phone').val(),
                    customertype: $('#customertype').val(),
                    address:      $('#address').val(),
                  },
                  time:100,
                  success: function(result) {
                    console.log(result);
                      if(result.errors) {
                          $('.alert-customer').html('');
                          $.each(result.errors, function(key, value) {
                              $('.alert-error-customer').show();
                              $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                          });
                      } else {
                          $('.alert-danger').hide();
                          $('.alert-success-customer').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                        // $('table.display').DataTable().ajax.reload();

                          // after insert hide success message

                          $('.alert-success-customer').hide();
                          $('#customerModal').modal('hide');
                          // send customer information

                          $('#event-customername').text(result.customer.cname);
                          $('#event-customertype').text(result.customer.customerType);
                          $('input[name="event-customer_id"]').val(result.customer.id);
                          $('#eventModal').modal('show');


                      }
                  },
              });

});

/*******Event Detail Ajax jquery crud***/
var eventroute ="{{route('eventInvoice','id')}}";
var paymentRoute = "{{route('invoiceInfo','id')}}";
var pdfRoute = "{{route('PDFInvoice','id') }}";


$('#SubmitCreateEventForm').click(function(e) {
              e.preventDefault();

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });
              $.ajax({
                  url: "{{ route('createEvent') }}",
                  method: 'post',
                  data: {
                    eventdate: $('#eventdate').val(),
                    eventperson: $('#eventperson').val(),
                    venuType:$('#venuType').val(),
                    eventtype:$('#eventType').val(),
                    eventshift:$('#eventshift').val(),
                    eventtime:$('#eventtime').val(),
                    eventStatus:$('#eventstatus').val(),
                    customer_id:$('#event-customer_id').val(),
                    eventHall:$('#event-hall').val(),
                  },

                  success: function(result) {
                    console.log(result);
                      if(result.errors) {
                          $('.alert-event').html('');
                          $.each(result.errors, function(key, value) {
                              $('.alert-error-event').show();
                              $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                          });
                        }
                        else if (result.error){
                              $('.alert-error-event').show();
                              $('.alert-danger').append('<strong><li>'+result.error+'</li></strong>');
                        }
                        else {
                          $('.alert-danger').hide();
                          $('.alert-success-event').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                          qoutNo = result.qoutNo;
                          $('.eventFoodQoutNo').attr('id',result.qoutNo);

                          $('.eventSetupQoutNo').attr('id',result.qoutNo);

                         // $('.eventPdfQoutNo').attr('id'.result.qoutNo);
                          // after insert hide success message

                       /*
                          */


                      }
                  }
              });





});

$('body').on('click','#editEventDetail',function(e){

  var event_id =$(this).data('id');

  qoutNo =$("#event-qout-"+event_id+"").text();  // get qoutation no for that event
  console.log(qoutNo);
  console.log(event_id);
  var routename="{{route('editEvent','id')}}";
  var hallevent="{{route('eventHall','id')}}";

  $.ajax({url: routeUrl(routename,event_id),
             type:"GET",

             dataType:"JSON",
             success:function(data){
                   console.log(data);//for testing


                 $('#event-customername').text(data.cname);
                 $('#event-customertype').text(data.customerType);
                 $('input[name="event_detail_id"]').val(data.id);
                 $('input[name="eventdate"]').val(data.bookingDate);
                 $('input[name="eventperson"]').val(data.noPerson);
                 $('select[name="venuType"]').val(data.venu_id);
                 $('select[name="eventType"]').val(data.eventType);
                 $('input[name="eventshift"]').val(data.eventShift);
                 $('input[name="eventtime"]').val(data.eventTime);
                 $('select[name="eventstatus"]').val(data.Status);
                 $('input[name="event-customer_id"]').val(data.customer_id);

                 if(data.eventType === 'In Door'){

                      $('#event-hallInfo, select[name="event-hall"]').show();
                   }

       },

 });

  $.ajax({url: routeUrl(hallevent,event_id),
             type:"GET",

             dataType:"JSON",
             success:function(data){
                   console.log(data);//for testing
               ("#event-hall").val(data.hall_id);


       },

 });

});
$('body').on('click','#SubmitUpdateEventForm',function(e) {
 e.preventDefault();
 var event_id = $('#event_detail_id').val();
 var routename="{{route('updateEvent','id')}}";

 $.ajaxSetup({
     headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
 });

 $.ajax({
     url: routeUrl(routename,event_id),
     method: 'post',
     data: {
       id:event_id,
       eventdate: $('#eventdate').val(),
       eventperson: $('#eventperson').val(),
       venuType:$('#venuType').val(),
       eventtype:$('#eventType').val(),
       eventshift:$('#eventshift').val(),
       eventtime:$('#eventtime').val(),
       eventStatus:$('#eventstatus').val(),
       customer_id:$('#event-customer_id').val(),
       eventHall:$('#event-hall').val(),
     },

     success: function(result) {
       console.log(result);
         if(result.errors) {
             $('.alert-event').html('');
             $.each(result.errors, function(key, value) {
                 $('.alert-error-event').show();
                 $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
             });
         } else {
             $('.alert-danger').hide();
             $('.alert-success-event').show();
             $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');

           // $('table.display').DataTable().ajax.reload();

             // after insert hide success message

           //  $('.alert-success-event').hide();
             //$('#eventModal').modal('hide');
             // send customer information


          /*   $('input[name="event-customername"]').val(result.lastRecord.cname);
             $('input[name="event-customerType"]').val(result.lastRecord.customerType);
             $('#eventModal').modal('show');*/

             /*setInterval(function(){

                 $('.alert-success').hide();

                 $('#createModal').modal('hide');


             }, 2000);*/
         }
     },
 });





});

$('body').on('click','.eventFoodQoutNo',function(){

        routename  = "{{ route('getLastEvent','id') }}";

   $.ajax({
          url:routeUrl(routename,qoutNo),
          method:'get',
          type:'json',
          success:function(result){
           $('#eventModal').modal('hide');
           $('.alert-success-event').hide();
                   // send customer information



                   $('#food-eventcname').text(result.lastRecord.eventCustomer);
                   $('#food-eventqoutNo').text(result.lastRecord.eventQoutataionNo);
                   $('#food-eventvenu').text(result.lastRecord.eventVenu);
                   $('#food-eventperson').text(result.lastRecord.eventPerson);
                   $('#food-eventDate').text(result.lastRecord.eventDate);

                  $('#qoutationEventFood').attr('href',routeUrl(eventroute,result.lastRecord.eventQoutataionNo));
                  $('#qoutationEventPdf').attr('href',routeUrl(pdfRoute,result.lastRecord.eventQoutataionNo));
                  $('#qoutationEventPayment').attr('href',routeUrl(paymentRoute,result.lastRecord.eventQoutataionNo));
                  $('.addSetup').attr('id',result.eventQoutataionNo);
                   $('#foodModal').modal('show');


          }
   });



});
$('body').on('click','.eventSetupQoutNo',function(){

        routename  = "{{ route('getLastEvent','id') }}";
       $.ajax({
          url:routeUrl(routename,qoutNo),
          method:'get',
          type:'json',
          success:function(result){
           $('#foodModal').modal('hide');
                   $('.alert-success-event').hide();
                   // send customer information



                          $('#setup-eventcname').text(result.lastRecord.eventCustomer);
                          $('#setup-eventqoutNo').text(result.lastRecord.eventQoutataionNo);
                          $('#setup-eventvenu').text(result.lastRecord.eventVenu);
                          $('#setup-eventperson').text(result.lastRecord.eventPerson);
                          $('#setup-eventDate').text(result.lastRecord.eventDate);

                          $('#EventSetupQoutation').attr('href',routeUrl(eventroute,result.lastRecord.eventQoutataionNo));
                          $('#setupEventPdf').attr('href',routeUrl(pdfRoute,result.lastRecord.eventQoutataionNo));
                          $('#setupEventPayment').attr('href',routeUrl(paymentRoute,result.lastRecord.eventQoutataionNo));

                          $('#setupModal').modal('show');
          }
   });


});
$('body').on('click','.addSetup', function(){

    var event_id =$(this).attr('id');
    var routename  = "{{ route('getLastEvent','id') }}";
    console.log(event_id);

       $.ajax({
          url:routeUrl(routename,event_id),
          method:'get',
          type:'json',
          success:function(result){
            $('#foodModal').modal('hide');

                          console.log(result);

                          $('#setup-eventcname').text(result.lastRecord.eventCustomer);
                          $('#setup-eventqoutNo').text(result.lastRecord.eventQoutataionNo);
                          $('#setup-eventvenu').text(result.lastRecord.eventVenu);
                          $('#setup-eventperson').text(result.lastRecord.eventPerson);
                          $('#setup-eventDate').text(result.lastRecord.eventDate);

                          $('#EventSetupQoutation').attr('href',routeUrl(eventroute,result.lastRecord.eventQoutataionNo));
                          $('#setupEventPdf').attr('href',routeUrl(pdfRoute,result.lastRecord.eventQoutataionNo));
                          $('#setupEventPayment').attr('href',routeUrl(paymentRoute,result.lastRecord.eventQoutataionNo));

                          $('#setupModal').modal('show');
          }
   });
});
$('body').on('click','#eventFoodDetail',function(e){
  e.preventDefault();

     var event_id =$(this).data('id');

     console.log(event_id);
     var routename="{{route('getCurEventInfo','id')}}";

      if(event_id !=""){
          $.ajax({url: routeUrl(routename,event_id),
                  type:"GET",

                  dataType:"JSON",
                  success:function(result){
                        console.log(result);//for testing
                          $('#food-eventcname').text(result.eventCustomer);
                          $('#food-eventqoutNo').text(result.eventQoutataionNo);
                          $('#food-eventvenu').text(result.eventVenu);
                          $('#food-eventperson').text(result.eventPerson);
                          $('#food-eventDate').text(result.eventDate);

                          var eventroute ="{{route('eventInvoice','id')}}";


                          $('#qoutationEventFood').attr('href',routeUrl(eventroute,result.eventQoutataionNo));
                          $('#qoutationEventPdf').attr('href',routeUrl(pdfRoute,result.eventQoutataionNo));
                          $('#qoutationEventPayment').attr('href',routeUrl(paymentRoute,result.eventQoutataionNo));
                          $('.addSetup').attr('id',result.eventQoutataionNo);

            },

      });
   }

});

/******Food Detail Ajax JQuery ***/
$(document).ready(function(){

    $('#customerdetail, select[name="foodcategory"]').on('change', function() {
        var category_id = $(this).val();
        var routename = "{{route('foodlist','id')}}";
        if(category_id) {
            $.ajax({url:routeUrl(routename,category_id),
                type: "GET",
                dataType: "JSON",
                success:function(data) {
                    console.log(data);

                    $('select[name="foodItem"]').empty();
                    $('select[name="foodItem"]').append('<option> Select Food Item</option>');
                    $.each(data.foodItems, function(key, value) {
                        console.log(key);
                        console.log(value);
                        $('select[name="foodItem"]').append('<option name="foodItem[]" value="'+ value['id'] +'">'+ value['pname'] +'</option>');
                    });


                }
            });
        }else{
            $('select[name="foodItem"]').empty();
        }
    });

    $('select[name="foodItem"]').on('change',function(){
       // get order no value
        var food_id = $(this).val();
        // test the value
        console.log(food_id);

        var routename = "{{ route('FoodItemDetail','id') }}";
        //condition id value is not null

        if(food_id){
            // call ajax and pass order id variable
            $.ajax({url:routeUrl(routename,food_id),
                   type:"GET",
                   dataType:"json",
                   // message if result get successfully
                   success:function(data){
                     console.log(data);
                       // assgin value to order id
                       $('input[name="foodunit"]').val( data.name);
                       // assgin value to order no
                       $('input[name="foodcostPrice"]').val( data.costPrice);
                       // assgin value to order by
                       $('input[name="foodsalePrice"]').val (data.salePrice);
                       // assgin value to created at
                       console.log(data.salePrice-data.costPrice);
                       $('input[name="foodprofitRatio"]').val (data.salePrice-data.costPrice);
                   }
        });
        }
    });
});
$('#SubmitCreateFoodForm').click(function(e) {
              e.preventDefault();
              $("#qoutfoodOrder").find("th").remove();

              $("#qoutfoodOrder").find("tr").remove();
              console.log($('#food-eventqoutNo').html());
              $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
              });
             $.ajax({
                  url: "{{ route('createFood') }}",
                  method: 'post',
                  data: {
                    event_id:     $('#food_event_id').val(),
                    qoutNo:       $('#food-eventqoutNo').html(),
                    category_id:  $('#foodcategory').val(),
                    fooditem_id:  $('#foodItem').val(),
                    unit:         $('#foodunit').val(),
                    food_quantity:$('#foodQuantity').val(),
                    costPrice:    $('#foodcostPrice').val(),
                    salePrice:    $('#foodsalePrice').val(),
                  },
                  success: function(result) {
                    console.log(result);
                      if(result.errors) {
                          $('.alert-danger').html('');
                          $.each(result.errors, function(key, value) {
                              $('.alert-error-food').show();
                              $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                          });
                      } else {
                          $('.alert-danger').hide();
                          $('.alert-success-food').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');


                 }
                },
              });


               return qoutFoodTable($('#food-eventqoutNo').html());

});

function qoutFoodTable(QoutNo){
      var routename ="{{ route('qoutFoodOrder','id')}}";
      $.ajax({
        url:routeUrl(routename,QoutNo),
        method:'Get',
        success:function(data){
           console.log(data);
            var tr_str;

            $('#qoutfoodOrder thead').append("<th class='foodtable'> Category </th>");
            $('#qoutfoodOrder thead').append("<th class='foodtable'> Food Item  </th>");
            $('#qoutfoodOrder thead').append("<th class='foodtable'> Unit</th>");
            $('#qoutfoodOrder thead').append("<th class='foodtable'>Qty</th>");
            $('#qoutfoodOrder thead').append("<th class='foodtable'> SalePrice </th> ");
            $('#qoutfoodOrder thead').append("<th class='foodtable'> Action  </th>");

           $.each(data,function(key,value){
               tr_str="<tr class='foodtable'>"+

                "<td align=' class='foodtable' center'>"+value.name +"</td>"+
                "<td align=' class='foodtable' center'>"+value.pname+"</td>"+
                "<td align=' class='foodtable' center'>"+value.unit +"</td>"+
                "<td align=' class='foodtable' center'>"+value.qunatity +"</td>"+
                "<td align=' class='foodtable' center'>"+value.salePrice +"</td>"+
                "<td align=' class='foodtable' center'><a href='javascript:void(0)' data-toggle='tooltip'  data-id="+ value.id+" data-original-title='Delete' class='btn btn-danger btn-sm foodItemDelete'><i class='far fa-trash-alt fa-1x'></a>"+
                  "</td></tr>";

              $('#qoutfoodOrder tbody').append(tr_str);
           });

           console.log(tr_str);

           getFoodSummary(QoutNo);

        },
  });
}

function getFoodSummary(QoutNo){
      var routename ="{{ route('getFoodSummary','id')}}";
      $.ajax({
        url:routeUrl(routename,QoutNo),
        method:'Get',
        success:function(data){
           console.log(data)
           $('#food-item').text(data.totalItem);
           $('#food-Amount').text(data.TotalAmount);
        },
      });
}


$('body').on('click','#eventFoodDetail',function(e){
  e.preventDefault();

     var event_id =$(this).data('id');

     $("#qoutfoodOrder").find("th").remove();

     $("#qoutfoodOrder").find("tr").remove();
     console.log(event_id);
     var routename="{{route('getCurEventInfo','id')}}";

      if(event_id !=""){
          $.ajax({url: routeUrl(routename,event_id),
                  type:"GET",

                  dataType:"JSON",
                  success:function(result){

                          $('#food-eventcname').text(result.eventCustomer);
                          $('#food-eventqoutNo').text(result.eventQoutataionNo);
                          $('#food-eventvenu').text(result.eventVenu);
                          $('#food-eventperson').text(result.eventPerson);
                          $('#food-eventDate').text(result.eventDate);

                          qoutFoodTable(result.eventQoutataionNo);
                          $('#qoutationEventFood').attr('href',routeUrl(eventroute,result.eventQoutataionNo));
                          $('#qoutationEventPdf').attr('href',routeUrl(pdfRoute,result.eventQoutataionNo));
                          $('#qoutationEventPayment').attr('href',routeUrl(paymentRoute,result.eventQoutataionNo));
                          $('.addSetup').attr('id',result.eventQoutataionNo);

            },

      });
   }

});

$('body').on('click','.foodItemDelete',function(e){

            var id = $(this).data('id');
            var routename ="{{route('deleteQoutFood','id')}}"
            $.ajax({url: routeUrl(routename,id),
                   type:"GET",
                   dataType:"JSON",
                   time:100,
                   success:function(result){

                          $('.alert-danger').hide();
                          $('.alert-success-food').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                          $('.foodtable').remove();
                          $('tr,td').remove('.foodtable');
                          return qoutFoodTable($('#food-eventqoutNo').html());
                   },
            });
});

/******setup Detail Ajax JQuery ***/
$(document).ready(function(){

    $('#customerdetail, select[name="setupcategory"]').on('change', function() {
        var category_id = $(this).val();
        var routename = "{{route('setuplist','id')}}";
        if(category_id) {
            $.ajax({url:routeUrl(routename,category_id),
                type: "GET",
                dataType: "JSON",
                success:function(data) {
                    console.log(data);

                    $('select[name="setupItem"]').empty();
                    $('select[name="setupItem"]').append('<option> Select setup Item</option>');
                    $.each(data.setupItems, function(key, value) {
                        console.log(key);
                        console.log(value);
                        $('select[name="setupItem"]').append('<option name="setupItem[]" value="'+ value['id'] +'">'+ value['pname'] +'</option>');
                    });


                }
            });
        }else{
            $('select[name="setupItem"]').empty();
        }
    });

    $('select[name="setupItem"]').on('change',function(){
       // get order no value
        var setup_id = $(this).val();
        // test the value
        console.log(setup_id);

        var routename = "{{ route('SetupItemDetail','id') }}";
        //condition id value is not null

        if(setup_id){
            // call ajax and pass order id variable
            $.ajax({url:routeUrl(routename,setup_id),
                   type:"GET",
                   dataType:"json",
                   // message if result get successfully
                   success:function(data){
                     console.log(data);
                       // assgin value to order id
                       $('input[name="setupunit"]').val( data.name);
                       // assgin value to order no
                       $('input[name="setupcostPrice"]').val( data.costPrice);
                       // assgin value to order by
                       $('input[name="setupsalePrice"]').val (data.salePrice);
                       // assgin value to created at
                       console.log(data.salePrice-data.costPrice);
                       $('input[name="setupprofitRatio"]').val (data.salePrice-data.costPrice);
                   }
        });
        }
    });
});
$('#SubmitCreatesetupForm').click(function(e) {
              e.preventDefault();

              console.log($('#setup-eventqoutNo').html());
              $("#qoutsetupOrder").find("th").remove();

              $("#qoutsetupOrder").find("tr").remove();
              $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
              });
             $.ajax({
                  url: "{{ route('createSetup') }}",
                  method: 'post',
                  data: {
                    event_id: $('#setup_event_id').val(),
                    qoutNo:$('#setup-eventqoutNo').html(),
                    brand_id: $('#brandname').val(),
                    category_id: $('#setupcategory').val(),
                    setupitem_id: $('#setupitem').val(),
                    unit:$('#setupunit').val(),
                    setup_quantity:$('#setupQuantity').val(),
                    costPrice:$('#setupcostPrice').val(),
                    salePrice:$('#setupsalePrice').val(),
                  },
                  success: function(result) {
                    console.log(result);
                      if(result.errors) {
                          $('.alert-danger').html('');
                          $.each(result.errors, function(key, value) {
                              $('.alert-error-setup').show();
                              $('.alert-danger').append('<strong><li>'+value+'</li></strong>');
                          });
                      } else {
                          $('.alert-danger').hide();
                          $('.alert-success-setup').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');


                 }
                },
              });
                return qoutsetupTable($('#setup-eventqoutNo').html());

});

function qoutsetupTable(QoutNo){

      var routename ="{{ route('qoutSetupOrder','id')}}";
      $.ajax({
        url:routeUrl(routename,QoutNo),
        method:'Get',
        success:function(data){
           console.log(data);
            var tr_str;

            $('#qoutsetupOrder thead').append("<th class='setuptable'> Category </th>");
            $('#qoutsetupOrder thead').append("<th class='setuptable'> setup Item  </th>");
            $('#qoutsetupOrder thead').append("<th class='setuptable'> Unit</th>");
            $('#qoutsetupOrder thead').append("<th class='setuptable'>Qty</th>");
            $('#qoutsetupOrder thead').append("<th class='setuptable'> SalePrice </th> ");
            $('#qoutsetupOrder thead').append("<th class='setuptable'> Action  </th>");

           $.each(data,function(key,value){
               tr_str="<tr>"+

                "<td align=' class='setuptable' center'>"+value.name +"</td>"+
                "<td align=' class='setuptable' center'>"+value.pname+"</td>"+
                "<td align=' class='setuptable' center'>"+value.unit +"</td>"+
                "<td align=' class='setuptable' center'>"+value.qunatity +"</td>"+
                "<td align=' class='setuptable' center'>"+value.salePrice +"</td>"+
                "<td align=' class='setuptable' center'><a href='javascript:void(0)' data-toggle='tooltip'  data-id="+ value.id+" data-original-title='Delete' class='btn btn-danger btn-sm setupItemDelete'><i class='far fa-trash-alt fa-1x'></a>"+
                  "</td></tr>";

              $('#qoutsetupOrder tbody').append(tr_str);
           });

           console.log(tr_str);

           getsetupSummary(QoutNo);

        },
  });
}

function getsetupSummary(QoutNo){
      var routename ="{{ route('getSetupSummary','id')}}";
      $.ajax({
        url:routeUrl(routename,QoutNo),
        method:'Get',
        success:function(data){

           $('#setup-item').text(data.totalItem);
           $('#setup-Amount').text(data.TotalAmount);

        },
      });
}

$('body').on('click','#eventSetupDetail',function(e){
  e.preventDefault();
     $('#qoutsetupOrder').find('th').remove();
     $('#qoutsetupOrder').find('th').remove();
     var event_id =$(this).data('id');

     console.log(event_id);
     var routename="{{route('getCurEventInfo','id')}}";

      if(event_id !=""){
          $.ajax({url: routeUrl(routename,event_id),
                  type:"GET",

                  dataType:"JSON",
                  success:function(result){
                          console.log(result);
                          $('#setup-eventcname').text(result.eventCustomer);
                          $('#setup-eventqoutNo').text(result.eventQoutataionNo);
                          $('#setup-eventvenu').text(result.eventVenu);
                          $('#setup-eventperson').text(result.eventPerson);
                          $('#setup-eventDate').text(result.eventDate);



                          $('#EventSetupQoutation').attr('href',routeUrl(eventroute,result.eventQoutataionNo));
                          $('#setupEventPdf').attr('href',routeUrl(pdfRoute,result.eventQoutataionNo));
                          $('#setupEventPayment').attr('href',routeUrl(paymentRoute,result.eventQoutataionNo));
                          qoutsetupTable(result.eventQoutataionNo);

            },

      });
   }

});

$('body').on('click','.setupItemDelete',function(e){
                          $('.alert-danger').hide();
                          $('.alert-success-setup').hide()
      var qoutNO=$('#setup-eventqoutNo').html();
            var id = $(this).data('id');
            var routename ="{{route('deleteQoutSetup','id')}}"
            $.ajax({url: routeUrl(routename,id),
                   type:"GET",
                   dataType:"JSON",
                   time:100,
                   success:function(result){

                          $('.alert-danger').hide();
                          $('.alert-success-setup').show();
                          $('.alert-success').append('<strong><li>'+result.success+'</li></strong>');
                          $("#qoutsetupOrder").find("th").remove();

                          $("#qoutsetupOrder").find("tr").remove();
                          return qoutsetupTable(qoutNO);
                   },
            });
});


//*******End setup Ajax
$(document).ready(function(){

    // fetch order detail
     $('#event-customerphone').on('keyup',function(){



             var mobile_no =$(this).val();

             console.log(mobile_no);
             var routename="{{route('getEventDetail','id')}}";

              if(mobile_no !=""){
                  $.ajax({url: routeUrl(routename,mobile_no),
                          type:"GET",

                          dataType:"JSON",
                          success:function(data){
                                console.log(data);//for testing
                              $('#event-customername').text(data.cname);
                              $('#event-customertype').text(data.customerType);
                              $('input[name="event-customer_id"]').val(data.id);

                    },

              });
           }




        // Print entered value in a div box


    });
});



// get information for indoor and outdoor event type
$(document).ready(function(){
  $('#event-detail,select[name="eventType"]').on("change",function(){
    var eventType= $(this).val();


      if(eventType === 'In Door'){


          $('#event-hallInfo, select[name="event-hall"]').show();
      }
  });
});


function routeUrl(routename,id){
  let url = routename;
    url = url.replace('id', id);
    console.log(url);
    return url;
}


</script>

@endsection

@section('styles')

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.3/jquery.timepicker.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


@endsection

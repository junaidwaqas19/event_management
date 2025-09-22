@extends('layouts.app')
@section('styles')
   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>
@endsection

@section('contents')




<div class="dashboard-status ">
   
         <div class="row ">
            <div class="col-xl-12 bg-dark text-white">
               <h5 class="m-2"><span class="me-4">  <i class="fas fa-meteor"></i></span>Dashboard</h5>
            </div>
            <div class="col-xl-12 ">
               <div class="row ">
                  <div class="col-sm-6">
                     <div class="d-flex justify-content-around">
                              <div class="card m-3 text-white bg-success" style="width:16rem;">
                              <div class="card-header text-center">
                                    Sales
                              </div>
                              <div class="card-body text-center">
                                 <h5 class="card-title">Total Sale</h5>
                                 <h6 class="card-subtitle mb-2  ">{{($summary!=="")? number_format($summary,2) :'0.00' }}</h6>
                                 
                              </div>
                              <div class="card-footer">
                                 <small> {{ number_format($MonthlySale,2) }} Sale in This Month</small>
                              </div>
                              </div>
                              <div class="card bg-secondary text-white m-3" style="width:16rem;">
                              <div class="card-header text-center">
                                   Event
                              </div>
                              <div class="card-body text-center">
                                 <h5 class="card-title">Total Event</h5>
                                 <h6 class="card-subtitle mb-2  ">{{$TotalEvent }}</h6>
                                 
                              </div>
                              <div class="card-footer">
                                 <small>{{$MonthlyEvent}} Event in This Month </small>
                              </div>
                              </div>
                     </div>
                  </div>   
                  <div class="col-sm-6">
                     <div class="d-flex justify-content-around">
                              <div class="card bg-primary text-white m-3 " style="width:16rem;">
                              <div class="card-header text-center">
                                  Food 
                              </div>
                              <div class="card-body  text-center">
                                 <h5 class="card-title">Total Food</h5>
                                 <h6 class="card-subtitle mb-2   ">{{ ($TotalFood)? number_format($TotalFood,2):'0.00' }}</h6>
                                 
                              </div>
                              <div class="card-footer">
                                 <small> {{ number_format($MonthlyFood,2) }} Food Sale in This Month</small>
                              </div>
                              </div>
                              <div class="card m-3 bg-info text-white" style="width:16rem;">
                              <div class="card-header text-center">
                                     Setup 
                              </div>
                              <div class="card-body text-center">
                                 <h5 class="card-title"> Setup Sale</h5>
                                 <h6 class="card-subtitle mb-2">{{ ($TotalSetup)?number_format($TotalSetup,2):'0.00' }}</h6>
                                 
                              </div>
                              <div class="card-footer">
                                 <small>{{number_format($MonthlySetup,2)}} Setup Sale in This Month</small>
                              </div>
                              </div>
                     </div>     
                           
                  </div>   
               </div>       
                  
            </div>   
         </div>            
         <div class="row ">
            <div class="col-xl-12 ">
               <div class="row shadow-box mt-2">
                   
                  <div class="col-xl-12 mt-2  mb-2 bg-dark text-white border text-center">
                      <h4>Today  Event</h4>   
                  </div>
                  
                  <div class="col-xl-4">
                      <div class="card  border-danger  ">
                         <div class="card-header bg-transparent text-muted text-center">
                           <h5>In Door</h5>
                         </div>
                         <div class="card-body">
                           <table class="table text-danger">
                              <thead class="thead-light">
                                 <tr>
                                       
                                       <th>Venu  Type</th>
                                       <th>Event Type</th>
                                                                           
                                       <th>Shift</th>
                                         
                                 </tr>
                              </thead>
                              <tbody>
                                 @if ($IndoorEvent)
                                    @foreach ($IndoorEvent as $ind )
                                    <tr>
                                       <td>{{ $ind->venu->venuname }}</td>
                                       <td>{{ $ind->eventType }}</td>
                                       
                                       <td>{{ $ind->eventshift }}</td>
                                       
                                    </tr>
                                    @endforeach
                                          
                                    @else
                                       <tr>
                                          <td colspan="5">
                                             <p>Not Found Result </p>
                                          </td>
                                       </tr>
                                    @endif
                              </tbody>
                              
                           </table>
       
                         </div>
                         
                      </div>
                        
                  </div>
                  <div class="col-xl-4">
                     
                           
                      
                     <div class="card bg-transparent border-info ">
                        
                           <div class="card-header text-center text-muted bg-transparent">
                              <h5>Out Door</h5>
                           </div>
                           
                        <div class="card-body ">
                           
                           <table class="table text-info">
                              <thead class="thead-light">
                                 <tr>
                                       
                                       <th>Venu  Type</th>
                                       <th>Event Type</th>
                                                                           
                                       <th>Shift</th>
                                         
                                 </tr>
                              </thead>
                              <tbody>
                                 @if ($OutDoorEvent)
                                    @foreach ($OutDoorEvent as $ode )
                                    <tr>
                                       <td>{{ $ode->venu->venuname }}</td>
                                       <td>{{ $ode->eventType }}</td>
                                       
                                       <td>{{ $ode->eventshift }}</td>
                                       
                                    </tr>
                                    @endforeach
                                          
                                 @else
                                       <tr>
                                          <td colspan="5">
                                             <p>Not Found Result </p>
                                          </td>
                                       </tr>
                                 @endif
                              </tbody>
                                 
                           </table>
      
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4">
                     
                           
                      
                     <div class="card border-warning">
                        
                           <div class="card-header card-header bg-transparent text-muted text-center">
                              <h5>Customer Location</h5>
                           </div>
                           
                        <div class="card-body ">
                           
                           <table class="table text-warning ">
                              <thead class="thead-light">
                                 <tr>
                                       
                                       <th>Venu  Type</th>
                                       <th>Event Type</th>
                                                                           
                                       <th>Shift</th>
                                         
                                 </tr>
                              </thead>
                              <tbody>
                                 @if ($CustomerLocation)
                                    @foreach ($CustomerLocation as $cl )
                                    <tr>
                                       <td>{{ $cl->venu->venuname }}</td>
                                       <td>{{ $cl->eventType }}</td>
                                       
                                       <td>{{ $cl->eventshift }}</td>
                                       
                                    </tr>
                                    @endforeach
                                          
                                 
                                  @else  
                                       <tr>
                                          <td colspan="4">
                                             <p>Not Found Result </p>
                                          </td>
                                       </tr>
                                  @endif
                              </tbody>
                              
                           </table>
      
                        </div>
                     </div>
                  </div>   
               </div>       
                  
            </div>   
         </div>
       @if (Auth::user()->isAdmin())
       <div class="row mt-2 ">
         <div class="col-xl-12 mt-2 bg-dark text-white border text-center">
            <h4>Input Data</h4>
         </div>
         <div class="col-xl-12 ">
            <div class="row ">
               <div class="col-sm-6">
                  <div class="d-flex justify-content-around">
                           <div class="card bg-primary text-white m-3" style="width:16rem;">
                           <div class="card-header text-center">
                               Total Category 
                           </div>
                           <div class="card-body text-center">
                              <h2 class="card-subtitle mb-2 ">{{ $category}}</h2>
                              
                           </div>
                          
                           </div>
                           <div class="card bg-success text-white m-3" style="width:16rem;">
                           <div class="card-header text-center">
                                Total Brand 
                           </div>
                           <div class="card-body text-center">
                              
                              <h2 class="card-subtitle mb-2  ">{{ $brand }}</h2>
                              
                           </div>
                           
                           </div>
                  </div>     
                        
               </div>
               <div class="col-sm-6">
                  <div class="d-flex justify-content-around">
                           <div class="card bg-warning text-white m-3" style="width:16rem;">
                           <div class="card-header text-center">
                                 Total Food Item
                           </div>
                           <div class="card-body text-center">
                             
                              <h2 class="card-subtitle mb-2 ">{{$foodItem}}</h2>
                              
                           </div>
                           
                           </div>
                           <div class="card bg-danger text-white m-3" style="width:16rem;">
                           <div class="card-header text-center">
                                Setup Item
                           </div>
                           <div class="card-body text-center">
                            
                              <h2 class="card-subtitle mb-2 ">{{$setupItem }}</h2>
                              
                           </div>
                           
                           </div>
                  </div>
               </div>   
                  
            </div>       
               
         </div>   
      </div>     
    @endif
         
</div>

@endsection



    


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!--   <link rel="stylesheet" href="">
      <script src=""></script>-->
    
  <title>Document</title>
  <style>
    .page-break {
        page-break-after: always;
    }
    </style>
</head>
<body>
  
  

  <section>
    <div class="invoice-box" style="max-width: 800px;margin: auto;padding: 30px;border: 1px solid #eee;box-shadow: 0 0 10px rgba(0, 0, 0, .15);font-size: 16px;line-height: 24px;font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;color: #555;">
      <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">
          <tr class="top">
              <td colspan="3" style="padding: 5px;vertical-align: top;">
                  <table style="width: 100%;line-height: inherit;text-align: left;">
                      <tr>
                          <td class="title" style="padding: 5px;vertical-align: top;padding-bottom: 20px;font-size: 45px;line-height: 45px;color: #333;">
                              <img src="{{ public_path('logo/logo.jpg') }}" style="width:100px;">
                          </td>
                          
                          <td style="padding: 5px;vertical-align: top;text-align: right;padding-bottom: 20px;">
                            QoutNo: {{ $qoutEvents->qoutNo }} <br>
                            InvoiceNo:{{ isset($qoutEvents->invoiceGenerator->invoiceNo)? $qoutEvents->invoiceGenerator->invoiceNo : '' }} <br>
                            
                          </td>
                      </tr>
                  </table>
              </td>
          </tr>
          
          <tr class="information">
              <td colspan="3" style="padding: 5px;vertical-align: top;">
                  <table style="width: 100%;line-height: inherit;text-align: left;">
                      
                      <tr>
                          <td style="padding: 5px;vertical-align: top;padding-bottom: 40px;">
                            <span>{{$qoutEvents->customer->cname}}</span><br>
                            <span>{{$qoutEvents->customer->Address}}</span><br>
                            <span>{{$qoutEvents->customer->phonenumber}}</span><br>
                            <span>{{$qoutEvents->customer->emailAddress}}</span><br>
                          </td>
                          
                          <td style="padding: 5px;vertical-align: top;text-align: right;padding-bottom: 40px;">
                            <span style="margin-right: 3.5rem">Event Date:</span><span >{{$qoutEvents->eventDetail->bookingDate}}</span><br>
                            <span style="margin-right: 5.8rem">No Of Person:</span><span >{{$qoutEvents->eventDetail->noPerson}}</span><br>
                            <span style="margin-right: 4.9rem">Event Type:</span><span >{{$qoutEvents->eventDetail->eventType}}</span><br>
                            <span style="margin-right: 5.9rem">Venu Name:</span><span >{{$qoutEvents->eventDetail->venu->venuname}}</span>
                          </td>
                          
                      </tr>
                  </table>
              </td>
          </tr>
          
          
          
          <tr class="heading">
              <td style="padding: 5px;vertical-align: top;background: #eee;border-bottom: 1px solid #ddd;font-weight: bold;">
                  Item
              </td>
              <td style="padding: 2px;vertical-align: top;background: #eee;border-bottom: 1px solid #ddd;font-weight: bold;">
                 Quantity
            </td>
              
              <td style="padding: 5px;vertical-align: top;text-align: right;background: #eee;border-bottom: 1px solid #ddd;font-weight: bold;">
                  Price
              </td>
          </tr>
          <tr><td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" colspan="3"><h3>Food Item</h3></td></tr>
          
            <?php $t=1;?>
                    @if ($qoutFoods->isNotEmpty() )
                       
                    
                    @foreach ($qoutFoods as $qoutFood)
                     
                    
                       <tr>
                          
                        <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;">{{$qoutFood->foodItem->pname }}</td>
                        <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;">{{$qoutFood->qunatity }}{{$qoutFood->unit }}</td>                       
                        <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" colspan='{{$t++ }}'></td>
                       </tr> 
                    @endforeach
                    @else
                    <tr> <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" colspan="2"> Not Booking</td></tr>
                                  
                    @endif
                    @if ($qoutSetups->isNotEmpty() && $qoutFoods->isNotEmpty())
                    <tr><td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" colspan="2"> Total Amount</td> <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" > {{ !empty($foodTotalAmount)?$foodTotalAmount:0.00 }}</td></tr>
                    @endif
                    <tr><td colspan="3" style="margin-top: 1rem; margin-bottom: 1rem;"><h3>Setup Item</h3></td></tr>      
                    @if ($qoutSetups->isNotEmpty())
                                        
                  
                      
                    
                          @foreach ($qoutSetups as $qoutSetup)
                        
                          <tr>
                          
                            <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;">{{$qoutSetup->SetupItem->pname }}</td>
                            <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;">{{$qoutSetup->unit }}{{$qoutSetup->qunatity }}</td>
                            
                            <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;"colspan='{{$t++ }}'></td>
                          </tr> 
                        @endforeach
                           
                   @else
                        <tr><td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" colspan="3">Setup Not Booking</td></tr>
                              
                   @endif
                   @if ($qoutSetups->isNotEmpty() && $qoutFoods->isNotEmpty())
                   <tr><td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" colspan="2"> Total Amount</td> <td style="padding: 5px;vertical-align: top;border-bottom: 1px solid #eee;" > {{ !empty($setupTotalAmount)?$setupTotalAmount:0.00 }}</td></tr>
                   @endif         
                 <tr class="BalanceAmount">
                   
                    <td colspan="2"style="padding: 5px;vertical-align: top;">Net Payable Amount: </td>
                    
                    <td style="padding: 5px;vertical-align: top;text-align: right;border-top: 2px solid #eee;font-weight: bold;">
                       {{number_format(($foodTotalAmount +$setupTotalAmount),2) }}
                    </td>
                </tr>   
          
          
          
          
          
          <tr class="heading">
            <td style="padding: 5px;vertical-align: top;background: #eee;border-bottom: 1px solid #ddd;font-weight: bold;">
              Date
          </td>
            <td style="padding: 5px;vertical-align: top;background: #eee;border-bottom: 1px solid #ddd;font-weight: bold;">
                Payment Type
            </td>
            
            <td style="padding: 5px;vertical-align: top;text-align: right;background: #eee;border-bottom: 1px solid #ddd;font-weight: bold;">
                Amount
            </td>
        </tr>
        
        
          @if ($InvoicePayment!='')                          
                        
            @foreach ($InvoicePayment as $ip)
                <tr class="details">
                  <td style="padding: 5px;vertical-align: top;padding-bottom: 20px;">{{ $ip->Received_Date}}</td>
                  <td style="padding: 5px;vertical-align: top;padding-bottom: 20px;">{{ $ip->PaymentTypes }}</td>
                  <td style="padding: 5px;vertical-align: top;padding-bottom: 20px; text-align:right">{{ number_format( $ip->Amount,2) }}</td>
                </tr>
            @endforeach     
         @endif

        
          <tr class="BalanceAmount">
              <td style="padding: 5px;vertical-align: top;padding-bottom: 20px;">
                <h4 class="text-heading">Terms & Condition</h4><br>
                    <small>Lorem ipsum dolor sit amet consectetur adipisicing elit.</small><br>
                    <small>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Odit nostrum dolorum dolore.</small><br>  
              </td>
              <td style="padding: 5px;vertical-align: top;">Balance Amount: </td>
              
              <td style="padding: 5px;vertical-align: top;text-align: right;border-top: 2px solid #eee;font-weight: bold;">
                 {{number_format(($foodTotalAmount +$setupTotalAmount)-$getPaidAmount,2) }}
              </td>
          </tr>
      </table>
    </div>
  </section>
  
    
</body>
</html>

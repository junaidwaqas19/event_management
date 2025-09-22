<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoicePayment extends Model
{
    use HasFactory;

    protected $fillable =(['invoice_generator_id','Received_Date','PaymentTypes','Amount',
                            'remarks','user_id']);

   public function user(){
        return $this->belongsTo(User::class);
   }
   public function qoutationEvent(){
        return $this->belongsTo(qoutationEvent::Class);
   }

   public function invoiceGenerator () {
        
      return $this->belongsTo(invoiceGenerator::class);
   }
   public function paymentReceived($invoice_id){
      return InvoicePayment::where('invoice_generator_id',$invoice_id)->sum('Amount');    
   }
   
}

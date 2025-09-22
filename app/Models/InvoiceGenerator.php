<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceGenerator extends Model
{
    use HasFactory;

    protected $fillable =['invoiceNo','qoutation_event_id','user_id'];

    protected   $setup ;
    protected   $food ;
    
    public function setFood(){
      return   $this->setup =  new QoutSetupSale();
    }
    public function setSetup(){
      return  $this->food = new QoutSetupFood();
    }
    

    public function qoutationEvent(){
        return $this->belongsTo(qoutationEvent::Class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function invoicePayment(){
        return $this->hasMany(invoicePayment::Class);
    }
    public function totalCost($qout_id){
        return $this->food->foodCost($qout_id)+$this->setup->setupCost($qout_id);   
    }
    public function totalSale($qout_id){
        dd($this->food->foodSale($qout_id));
        return ($this->food->foodSale($qout_id)+$this->setup->setupSale($qout_id));
    }   
    
    
    public function profitRatio($qout_id){         
    
        return ($this->food->foodProfitRatio($qout_id)+$this->setup->setupProfitRatio($qout_id));
    }

}

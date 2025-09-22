<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QoutationEvent extends Model
{
    protected $fillable = ['customer_id','user_id','event_detail_id','qoutNo'];
    use HasFactory;
    
    public function customer(){        
       
            return $this->belongsTo(Customer::class);
       
    }
    public function eventDetail(){
        
       
             return $this->belongsTo(EventDetail::class);
     
    }
    public function user(){
        return $this->belongsTo(User::Class);
    }
    public function invoiceGenerator(){
        return $this->hasOne(invoiceGenerator::Class);
    }
    public function qoutFoodSale(){
        return $this->hasMany(QoutFoodSale::class);
    }
    public function qoutSetupSale(){
        return $this->hasMany(QoutSetupSale::class);
    }
    
    

    
}

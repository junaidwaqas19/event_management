<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EventDetail extends Model
{
   
    use HasFactory;

    protected $fillable =['bookingDate','customer_id','noPerson','venu_id',
    'eventType','eventshift','eventtime','Status','user_id'];
    public function user(){
         return $this->belongsTo(User::class);
    }
    public function qoutationEvent(){
         
         return $this->hasOne(QoutationEvent::class);
    }
    public function venu(){
        return $this->belongsTo(EventVenu::class);
    }
    public function customer(){
        return $this->belongsTo(Customer::class);
    }

    public function halls(){
        
        return $this->belongsToMany(Hall::class,'event_detail_halls','event_detail_id','hall_id');
    }
    /*
    public function hasHall//($hallid){
        
        return in_array($hallid,$this->halls->pluck('id')->toArray());
    }*/
    public function monthDate($date){
        
        $month_year = Carbon::createFromFormat('Y-m-d',$date)->format('F').'-'.Carbon::createFromFormat('Y-m-d',$date)->format('Y');
        return $month_year;
    }
}

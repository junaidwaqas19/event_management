<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QoutFoodSale extends Model
{
    use HasFactory;

    protected $fillable=(['qunatity','costPrice','salePrice','category_id','food_item_id','unit',
                         'qoutation_event_id','user_id']);

    
    public function user(){
        
        return   $this->belongsTo(User::class);
    }

    public function foodItem(){
        return $this->belongsTo(FoodItem::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function qoutationEvent(){
        return $this->belongsTo(QoutationEvent::class);
    }
    public function foodCost($qout_id){
       $value =(int)QoutFoodSale::where('qoutation_event_id',$qout_id)->selectRaw('SUM(costPrice * qunatity) as total')->pluck('total')->first();
       return  $value;   

    }
    public function foodSale($qout_id){
        $value =(int)QoutFoodSale::where('qoutation_event_id',$qout_id)->selectRaw('SUM(salePrice * qunatity) as total')->pluck('total')->first();
        return  $value;
    }
    public function foodProfitRatio($qout_id){
        return $this->foodSale($qout_id)-$this->foodCost($qout_id); 
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodPrice extends Model
{
    protected $fillable =['category_id','food_id','cost_price','sale_price','user_id'];
    use HasFactory;

    public function foodItem() 
    {
        return $this->belongsTo(FoodItem::class);
        
    }
    
    public function user(){
        return $this->belongsToMany(User::class);
    }
    public function category() 
    {
        return $this->belongsTo(Category::class);
    }
     
}

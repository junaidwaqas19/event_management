<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable=['name','MainType','user_id'];   
        
         /**
          * Get the user that owns the Category
          *
          * @return \Illuminate\Database\Eloquent\Relations\
          */
         public function user()
         {
             return $this->belongsTo(User::class);
         }

         public function foodItem()
         {
           return $this->hasMany(FoodItem::class);
         }    
         public function setupItem()
         {
           return $this->hasMany(SetupItem::class);
         }
         public function foodPrice()
         {
           return $this->hasMany(FoodPrice::class);
         }
         public function qoutFoodSale(){
          return $this->hasMany(QoutFoodSale::class);
         }
         public function qoutSetupSale(){
           return $this->hasMany(QoutSetupSale::class);
         }     
    

}

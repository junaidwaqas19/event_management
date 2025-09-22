<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class FoodItem extends Model
{
    use HasFactory;

    protected $fillable =['id','pname','category_id','unit_id','user_id','costPrice','salePrice', 'status','remark','image'];
                
    /* category   ser that owns the FoodItem
     *
     * @return \Illuminate\Database\Eloquent\Relations\
     */
    public function category() 
    {
        return $this->belongsTo(Category::class);
    }
    public function brand() 
    {
        return $this->belongsTo(Brand::class);
    }
    public function unit() 
    {
        return $this->belongsTo(Unit::class);
    }
    public function foodPrice()
    {
      return $this->hasOne(FoodPrice::class);
    }    
    public function user()
    {
      return $this->belongsTo(User::class);
    }
    public function qoutFoodSale(){
      return $this->hasMany(QoutFoodSale::class);
     }
    
    
    

}

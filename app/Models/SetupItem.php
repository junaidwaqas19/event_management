<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetupItem extends Model
{
    protected $fillable =['pname','category_id','unit_id','brand_id','user_id', 'status','remark','image','costPrice','salePrice'];
    use HasFactory;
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
      return $this->belongsToMany(FoodPrice::class);
    }    
    public function user()
    {
      return $this->belongsTo(User::class);
    } 
   
    public function qoutSetupSale(){
       return $this->hasMany(QoutSetupSale::class);
    }   

}

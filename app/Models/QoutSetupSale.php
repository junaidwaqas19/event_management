<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QoutSetupSale extends Model
{
    use HasFactory;

    protected $fillable=(['qunatity','costPrice','salePrice','brand_id','category_id','setup_item_id','unit',
                         'qoutation_event_id','user_id']);

    
    public function user(){
        
        return   $this->belongsTo(User::class);
    }
    public function setupItem(){
        
        return   $this->belongsTo(SetupItem::class);
    }
    public function qoutationEvent(){
        return $this->belongsTo(QoutationEvent::class);
    }
    public function setupSale($qout_id){
        $value =(int)QoutSetupSale::where('qoutation_event_id',$qout_id)->selectRaw('SUM(salePrice * qunatity) as total')->pluck('total')->first();
        return  $value;
    }
    public function setupCost($qout_id){
        $value =(int)QoutSetupSale::where('qoutation_event_id',$qout_id)->selectRaw('SUM(costPrice * qunatity) as total')->pluck('total')->first();
        return  $value;  
 
     }
    public function setupProfitRatio($qout_id){
        return $this->setupSale($qout_id)-$this->setupCost($qout_id); 
    }

}

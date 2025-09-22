<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    use HasFactory;

    protected $fillable= ['portionCategory','NoOfHalls','user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function eventDetails(){
        
        return $this->belongsToMany(EventDetail::class,'event_detail_halls','event_detail_id','hall_id');
    }
    
}

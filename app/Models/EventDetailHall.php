<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventDetailHall extends Model
{
    use HasFactory;
    protected $fillable =['event_detail_id','hall_id'];
}

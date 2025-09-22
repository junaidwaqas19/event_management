<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable =['cname','emailAddress','phonenumber','customerType','Address','user_id'];
    
    /**
     * Get the user that owns the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get all of the customer for the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\
     */
    public function qoutation()
    {
        return $this->hasMany(QoutationEvent::class);
    }

    public function customer()
    {
        return $this->hasMany(EventDetail::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventVenu extends Model
{
    use HasFactory;
    protected $fillable=['venuname','user_id'];
    /**
 * Get the user that owns the EventVenu
 *
 * @return \Illuminate\Database\Eloquent\Relations\
 */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all of the event for the event
     *
     * @return \Illuminate\Database\Eloquent\
     */
    public function event()
    {
        return $this->hasMany(EventDetail::class);
    }
}

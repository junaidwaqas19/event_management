<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\EventDetail;
use carbon\carbon;
class EventDetailFactory extends Factory
{
    protected $model = EventDetail::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'bookingDate' => Carbon::now()->format('Y-m-d') ,
            'customer_id' => 1,
            'noPerson'    => 200,
            'venu_id'     => 1,
            'eventType'   => 'InDoor',
            'eventshift'  => 'After Noon',
            'eventtime'   => '12:00 AM : 12:00 PM',
            'Status'      => 'Active',
            'user_id'     => 1,
        ];
    }
}

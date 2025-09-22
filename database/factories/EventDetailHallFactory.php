<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\EventDetailHall;

class EventDetailHallFactory extends Factory
{
    protected $model = EventDetailHall::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
              
            'event_detail_id' => 1,
            'hall_id' => 1,
        ];
    }
}

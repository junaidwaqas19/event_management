<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\EventVenu;

class EventVenuFactory extends Factory
{

    protected $model =EventVenu::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'venuname' => 'Walima',
            'user_id'  => 1,
        ];
    }
}

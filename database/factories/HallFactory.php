<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Hall;
class HallFactory extends Factory
{

    protected $model = Hall::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'portionCategory' => $this->faker->name ,
            'NoOfHalls' => 2,
            'user_id' => 1,
        ];
    }
}

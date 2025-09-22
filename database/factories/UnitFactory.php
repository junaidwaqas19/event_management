<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Unit;
class UnitFactory extends Factory
{
    protected $model =Unit::Class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' =>$this->faker->name,
            'MainType'=> $this->faker->name,
            'user_id' =>  1,
        ];
    }
}

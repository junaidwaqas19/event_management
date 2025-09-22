<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\SetupItem;
class SetupItemFactory extends Factory
{
    protected $model = SetupItem::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'pname'=> $this->faker->name,
            'category_id'=> 1,
            'unit_id'=>1,
            'brand_id' =>1,
            'user_id'=>1,
            'costPrice'=>300, 
            'salePrice' => 350, 
            'status'=> 'Active',
            'remarks' => 'Good',
            'image' => 'jpeg.img',    
        ];
    }
}

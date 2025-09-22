<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\QoutFoodSale;

class QoutFoodSaleFactory extends Factory
{
    protected $model = QoutFoodSale::class;    
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'qunatity'      => 5,
            'costPrice'     => 300,
            'salePrice'     => 350,
            'category_id'   => 1,
            'food_item_id'  => 1,
            'unit'          => 'kg',
            'qoutation_event_id' => 1,
            'user_id' => 1,
        ];
    }
}

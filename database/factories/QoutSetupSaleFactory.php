<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\QoutSetupSale;
class QoutSetupSaleFactory extends Factory
{
    protected $model = QoutSetupSale::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'qunatity'      => 5,
            'brand_id'      => 1,
            'costPrice'     => 300,
            'salePrice'     => 350,
            'category_id'   => 1,
            'setup_item_id'  => 1,
            'unit'          => 'kg',
            'qoutation_event_id' => 1,
            'user_id' => 1,
        ];
    }
}

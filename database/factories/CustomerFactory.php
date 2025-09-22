<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;
    /**
     * Define the model's default state.
     *
     * 
     * @return array
     */
    public function definition()
    {
        return [
            'cname'         => $this->faker->name,
            'emailAddress'  => 'customer@email.com',
            'phonenumber'   => '031-4568999',
            'customerType'  => 'other',
            'Address'       => 'address',
            'user_id'       => '1',
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use carbon\carbon;
use App\Models\InvoicePayment;
class InvoicePaymentFactory extends Factory
{
    protected $model = InvoicePayment::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'invoice_generator_id' => 1,
            'Received_Date' => Carbon::now()->format('Y-m-d'),
            'PaymentTypes'=> 'Token',
            'Amount' => 2000,
            'remarks'=>'Acha ha',
            'user_id' => 1,
        ];
    }
}

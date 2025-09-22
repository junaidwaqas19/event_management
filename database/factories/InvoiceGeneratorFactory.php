<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\InvoiceGenerator;

class InvoiceGeneratorFactory extends Factory
{
    protected $model = InvoiceGenerator::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'invoiceNo' => 1,
            'qoutation_event_id' => 1,
            'user_id' => 1,
        ];
    }
}

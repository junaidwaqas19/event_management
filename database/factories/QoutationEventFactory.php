<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\QoutationEvent;
class QoutationEventFactory extends Factory
{
    protected $model = QoutationEvent::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
             
            'customer_id' => 1,
            'user_id'     => 1,
            'event_detail_id' =>1,
            'qoutNo' => 'Q-2',
        ];
    }
}

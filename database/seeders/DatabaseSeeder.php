<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
          \App\Models\User::factory(1)->create();
          \App\Models\Category::factory()->create();
          \App\Models\Brand::factory()->create();
          \App\Models\Unit::factory()->create(); 
          \App\Models\EventVenu::factory()->create();         
          \App\Models\Hall::factory()->create();
          \App\Models\FoodItem::factory()->create();
          \App\Models\SetupItem::factory()->create();
          \App\Models\Customer::factory()->create();
          \App\Models\EventDetail::factory()->create();
          \App\Models\EventDetailHall::factory()->create();
          \App\Models\QoutationEvent::factory()->create();
          \App\Models\QoutFoodSale::factory()->create();
          \App\Models\QoutSetupSale::factory()->create();
          \App\Models\InvoiceGenerator::factory()->create();
          \App\Models\InvoicePayment::factory()->create();
          
        
    }
}

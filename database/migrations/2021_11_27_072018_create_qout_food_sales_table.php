<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQoutFoodSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qout_food_sales', function (Blueprint $table) {
            
            $table->bigIncrements('id')->unsigned();
            $table->decimal('costPrice', 10, 2)->nullable();
            $table->decimal('salePrice', 10, 2)->nullable();
            $table->bigInteger('category_id')->unsigned();
            $table->bigInteger('food_item_id')->unsigned();
            $table->string('unit');            
            
            $table->bigInteger('qoutation_event_id')->unsigned();           
            $table->bigInteger('user_id')->unsigned();
            $table->timestamps();

            
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('food_item_id')->references('id')->on('food_items')->onDelete('cascade');           
            $table->foreign('qoutation_event_id')->references('id')->on('qoutation_events')->onDelete('cascade');            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('qout_food_sales');
    }
}

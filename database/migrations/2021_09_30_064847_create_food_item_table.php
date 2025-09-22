<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFoodItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('food_items', function (Blueprint $table) {
            // create food item table 
            $table->bigIncrements('id')->unsigned();
            $table->string('pname');
            $table->BigInteger('category_id')->unsigned();
            $table->BigInteger('unit_id')->unsigned();
            $table->BigInteger('user_id')->unsigned();            
            $table->string('status');
            $table->decimal('costPrice', 10, 2)->nullable();
            $table->decimal('salePrice', 10, 2)->nullable();
            $table->string('image')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
            // create food item foriegn key 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('food_item');
    }
}

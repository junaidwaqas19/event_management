<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventDetailHallsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_detail_halls', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->bigInteger('event_detail_id')->unsigned();
            $table->bigInteger('hall_id')->unsigned();
            
            $table->timestamps();

            $table->foreign('event_detail_id')->references('id')->on('event_details')->onDelete('cascade');
            $table->foreign('hall_id')->references('id')->on('halls')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_detail_hall');
    }
}

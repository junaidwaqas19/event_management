<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('bookingDate');
            $table->bigInteger('customer_id')->unsigned();
            $table->integer('noPerson')->unsigned();
            $table->bigInteger('venu_id')->unsigned();
            $table->string('eventType');
            $table->string('eventshift');
            $table->string('eventtime');
            $table->string('Status');
            $table->bigInteger('user_id')->unsigned();
            $table->timestamps();
            // Create foriegn key for customer and user 
            $table->foreign('venu_id')->references('id')->on('event_venus')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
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
        Schema::dropIfExists('event_details');
    }
}

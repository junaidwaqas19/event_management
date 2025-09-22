<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceGeneratorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_generators', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoiceNo', 255)->nullable();
            $table->bigInteger('qoutation_event_id')->unsigned();
            $table->bigInteger('user_id')->unsigned();
            $table->timestamps();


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
        Schema::dropIfExists('invoice_generators');
    }
}

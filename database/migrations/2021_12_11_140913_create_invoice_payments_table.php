<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('invoice_generator_id')->unsigned();
            $table->date('Received_Date');
            $table->string('PaymentTypes');
            $table->decimal('Amount', 10, 2);
            $table->string('Remarks', 255)->nullable();
            $table->bigInteger('user_id')->unsigned();

            $table->timestamps();


            $table->foreign('invoice_generator_id')->references('id')->on('invoice_generators')->onDelete('cascade');            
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
        Schema::dropIfExists('invoice_payments');
    }
}

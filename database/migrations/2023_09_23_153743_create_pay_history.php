<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pay_history', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('customer_id'); // Foreign key to customers (custom_payments)
            $table->integer('total_fee')->nullable();
            $table->integer('paid_amount')->nullable();
            $table->integer('fee_remain')->nullable();
            $table->string('heading')->nullable();
            $table->date('pay_date')->nullable();
            $table->date('next_pay')->nullable();
            // $table->time('time')->nullable();
            $table->foreign('customer_id')
            ->references('id')
            ->on('custom_payments')
            ->onDelete('cascade'); 

            // $table->foreignIdFor(CustomPayment::class);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pay_history');
    }
};

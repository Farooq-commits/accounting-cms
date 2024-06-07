<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction_out', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('type');
            $table->date('Date_out')->nullable(); 

            $table->unsignedBigInteger('vendor_id')->nullable(); // Assuming a foreign key relationship with vendors table
            $table->foreign('vendor_id')->references('id')->on('vendors');

            $table->unsignedBigInteger('moneyOut_id')->nullable(); // Assuming a foreign key relationship with customers table
            $table->foreign('moneyOut_id')->references('id')->on('accounts');

            $table->unsignedBigInteger('bank_id')->nullable(); // Assuming a foreign key relationship with customers table
            $table->foreign('bank_id')->references('id')->on('accounts');

            $table->unsignedBigInteger('vendorAcc_id')->nullable(); // Assuming a foreign key relationship with customers table
            $table->foreign('vendorAcc_id')->references('id')->on('accounts');

            
            
            $table->string('for_what_money_out')->nullable();
            $table->decimal('amount_now_out', 10, 2)->nullable();
            $table->decimal('amount_later_out', 10, 2)->nullable();

            $table->string('out_main')->nullable();
            $table->string('out_sub')->nullable();
            $table->string('out_cat')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_out');
    }
};

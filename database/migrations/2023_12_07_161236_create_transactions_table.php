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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('type')->nullable();
            $table->date('Date'); 

            $table->unsignedBigInteger('customer_id')->nullable(); // Assuming a foreign key relationship with customers table
            $table->foreign('customer_id')->references('cus_id')->on('customers');

            $table->unsignedBigInteger('vendor_id')->nullable(); // Assuming a foreign key relationship with vendors table
            $table->foreign('vendor_id')->references('id')->on('vendors');

           

            // $table->unsignedBigInteger('bank_id')->nullable(); // Assuming a foreign key relationship with customers table
            // $table->foreign('bank_id')->references('id')->on('accounts');

            // $table->unsignedBigInteger('customerAcc_id')->nullable(); // Assuming a foreign key relationship with customers table
            // $table->foreign('customerAcc_id')->references('id')->on('accounts');

            
            $table->decimal('Debit', 10, 2)->nullable();
            $table->decimal('Credit', 10, 2)->nullable();

            $table->string('account_name');
            
            $table->unsignedBigInteger('account_id'); // Assuming a foreign key relationship with customers table
            $table->foreign('account_id')->references('id')->on('accounts');
            $table->string('main');
            $table->string('sub');
            $table->string('cat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

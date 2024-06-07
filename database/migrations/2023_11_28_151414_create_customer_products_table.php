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
        Schema::create('customer_products', function (Blueprint $table) {
            $table->id();


            $table->unsignedBigInteger("customer_id");
            $table->foreign('customer_id')->references('cus_id')->on('customers')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();

            $table->string('Product_type');
            $table->string('CarrierVendor');
            $table->string('PolicyNumber_product');
            $table->string('Product');
            $table->date('EffectiveDate');
            $table->date('EFTDate');
            $table->integer('#ofInsureds');
            $table->integer('InsuredItems');
            $table->integer('Lien');
            $table->decimal('BasePremium', 10, 2);
            $table->decimal('Totalfees', 10, 2);
            $table->decimal('TermPremium', 10, 2);
            $table->integer('Term');
            $table->decimal('AnnualPremium', 10, 2);
            $table->decimal('AmountDue', 10, 2);
            $table->decimal('PymtBasePrem', 10, 2);
            $table->date('DueDate');
            $table->date('PaidDate');
            $table->decimal('NextAmount', 10, 2);
            $table->date('Dueon');
            $table->string('ReceivedBy');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_products');
    }
};

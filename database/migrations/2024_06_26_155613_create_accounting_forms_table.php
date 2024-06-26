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
        Schema::create('accounting_forms', function (Blueprint $table) {
            $table->id();
            $table->string('your_name');
            $table->string('your_email');
            $table->string('your_phone')->nullable();
            $table->string('business_name')->nullable();
            $table->string('business_phone')->nullable();
            $table->string('your_position')->nullable();
            $table->string('business_activity')->nullable();
            $table->string('website_address')->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_address')->nullable();
            $table->string('annual_turnover')->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->integer('number_of_invoices')->nullable();
            $table->integer('number_of_receipts')->nullable();
            $table->integer('estimated_transactions')->nullable();
            $table->string('accounting_system')->nullable();
            $table->string('accounting_system_type')->nullable();
            $table->string('payroll_management')->nullable();
            $table->string('sales_tax')->nullable();
            $table->string('employee_benefits')->nullable();
            $table->string('business_logo')->nullable();
            $table->string('insurance')->nullable();
            $table->string('professional_business_email')->nullable();
            $table->string('website')->nullable();
            $table->string('social_media')->nullable();
            $table->string('digital_marketing')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_forms');
    }
};

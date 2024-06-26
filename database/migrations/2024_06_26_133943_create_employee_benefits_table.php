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
        Schema::create('employee_benefits', function (Blueprint $table) {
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
            $table->string('life_health_coverage')->nullable();
            $table->string('retirement_pension_plans')->nullable();
            $table->string('provident_fund_gratuity')->nullable();
            $table->string('eobi_management')->nullable();
            $table->string('payroll_management')->nullable();
            $table->string('sales_tax_assistance')->nullable();
            $table->string('accounting_assistance')->nullable();
            $table->string('business_logo')->nullable();
            $table->string('insurance_assistance')->nullable();
            $table->string('business_email_professional')->nullable();
            $table->string('website_need')->nullable();
            $table->string('social_media_pages')->nullable();
            $table->string('digital_marketing_assistance')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_benefits');
    }
};

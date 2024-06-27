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
        Schema::create('business_registers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('cell_number')->nullable();
            $table->string('email');
            $table->string('type_of_business')->nullable();
            $table->integer('start_up_capital')->nullable();
            $table->string('name_1')->nullable();
            $table->string('name_2')->nullable();
            $table->string('name_3')->nullable();
            $table->string('business_cell_number')->nullable();
            $table->string('service_provider')->nullable();
            $table->string('service_provider2')->nullable();
            $table->string('business_address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('is_office_address')->nullable();
            $table->string('partner_name_cnic')->nullable();
            $table->string('partner_cnic')->nullable();
            $table->string('partner_phone')->nullable();
            $table->string('partner_service_provider')->nullable();
            $table->string('partner_ownership_percent')->nullable();
            $table->string('partner_number_on_cnic')->nullable();
            $table->string('partner_address')->nullable();
            $table->string('partner_address_line2')->nullable();
            $table->string('partner_city')->nullable();
            $table->string('partner_province')->nullable();
            $table->string('partner_postal_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_registers');
    }
};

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
        Schema::create('insurance_customer2_models', function (Blueprint $table) {
            $table->id();
            $table->string('policy_status')->nullable();
            $table->string('autopay')->nullable();
            $table->string('next_due_date')->nullable();
            $table->string('amount_due')->nullable();
            $table->string('carrier')->nullable();
            $table->string('policy_number')->nullable();
            $table->string('dob')->nullable();
            $table->string('type_of_id')->nullable();
            $table->string('dl_id')->nullable();
            $table->string('ssn')->nullable();
            $table->string('zip')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->date('effective_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->string('term')->nullable();
            $table->string('base_premium')->nullable();
            $table->string('state_fee')->nullable();
            $table->string('policy_fee')->nullable();
            $table->string('roadside_assistance_fee')->nullable();
            $table->string('sr22')->nullable();
            $table->string('other_fee')->nullable();
            $table->string('total_premium')->nullable();
            $table->string('annual_premium')->nullable();
            $table->text('insured_items')->nullable();
            $table->text('insured_drivers')->nullable();
            $table->text('excluded_drivers')->nullable();
            $table->string('lien')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurance_customer2_models');
    }
};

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
        Schema::create('lead_info', function (Blueprint $table) {
            $table->id();
            $table->string('affiliate')->nullable();
            $table->string('cnic')->nullable();
            $table->string('ntn')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('iris_username')->nullable();
            $table->string('iris_password')->nullable();
            $table->string('pta_username')->nullable();
            $table->string('pta_password')->nullable();
            $table->string('business_name')->nullable();
            $table->string('business_phone')->nullable();
            $table->string('work_type')->nullable();
            $table->string('secp_username')->nullable();
            $table->string('secp_password')->nullable();
            $table->string('pseb_username')->nullable();
            $table->string('pseb_password')->nullable();
            $table->date('lead_date')->nullable();
            $table->string('lead_source')->nullable();
            $table->dateTime('follow_up_datetime')->nullable();
            $table->string('follow_up_type')->nullable();
            $table->decimal('retainer_payment', 8, 2)->nullable();
            $table->date('payment_date')->nullable();
            $table->date('invoice_date')->nullable();
            $table->decimal('balance_due', 8, 2)->nullable();
            $table->date('balance_due_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_info');
    }
};

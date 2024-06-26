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
        Schema::create('sole_proprietors', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('address_type')->nullable();
            $table->string('unit')->nullable();
            $table->string('complex_street')->nullable();
            $table->string('area_locality')->nullable();
            $table->string('district')->nullable();
            $table->string('town')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('telephone')->nullable();
            $table->string('cell_phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('email')->nullable();
            $table->string('full_name');
            $table->string('nationality')->nullable();
            $table->string('cnic_nicop')->nullable();
            $table->string('passport_no')->nullable();
            $table->string('relationship')->nullable();
            $table->string('father_husband_name')->nullable();
            $table->string('address')->nullable();
            $table->string('country')->nullable();
            $table->string('occupation')->nullable();
            $table->string('ntn')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sole_proprietors');
    }
};

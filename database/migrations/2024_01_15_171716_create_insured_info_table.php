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
        Schema::create('insured_info', function (Blueprint $table) {
            $table->id();
            $table->string('individualOrCommercial');
            $table->string('product1')->nullable();
            $table->string('product2')->nullable();
            $table->string('firstname')->nullable();
            $table->string('middleInitial')->nullable();
            $table->string('lastname')->nullable();
            $table->string('suffix')->nullable();
            $table->string('maritalStatus')->nullable();
            $table->date('dateOfBirth')->nullable();
            $table->string('gender')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('homeAddress')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zipCode')->nullable();
            $table->string('mailingSameAsHome')->nullable();
            $table->text('mailingAddress')->nullable();
            $table->string('mailingCity')->nullable();
            $table->string('mailingState')->nullable();
            $table->string('mailingZipCode')->nullable();
            $table->string('recentMove')->nullable();
            $table->text('priorMailingAddress')->nullable();
            $table->string('priorCity')->nullable();
            $table->string('priorState')->nullable();
            $table->string('priorZipCode')->nullable();
            $table->timestamps();       
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insured_info');
    }
};

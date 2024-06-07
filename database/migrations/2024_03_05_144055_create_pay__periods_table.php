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
        Schema::create('pay__periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('add_team_member_id');
            $table->foreign('add_team_member_id')->references('id')->on('add_team_members')->onDelete('cascade');
            $table->string('Pay_Period');
            $table->string('selectPeriod');
            $table->string('From_Calendar');
            $table->string('To_Calendar');
            $table->string('Date');
            $table->string('Login');
            $table->string('Logout');
            $table->string('Total_Today');
            $table->string('Total_Pay_Period');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('pay__periods');
    }
};

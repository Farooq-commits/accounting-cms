<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('rates', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('add_team_member_id');
        $table->foreign('add_team_member_id')->references('id')->on('add_team_members')->onDelete('cascade');
        $table->string('Hourly_Rate');
        $table->string('Monthly_Rate');
        $table->string('Annual_Rate');
        $table->string('Hourly_Over_Time_Rate');
        $table->string('Minimum_Weekly_Hours');
        $table->string('Minimum_Monthly_Hours');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rates');
    }
};

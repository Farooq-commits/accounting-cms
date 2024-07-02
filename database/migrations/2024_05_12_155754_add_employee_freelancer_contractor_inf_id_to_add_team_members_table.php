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
        // Schema::table('add_team_members', function (Blueprint $table) {
        //     $table->unsignedBigInteger('employee_freelancer_contractor_inf_id')->nullable();
        //     $table->foreign('employee_freelancer_contractor_inf_id')->references('id')->on('employee__freelancer__contractor__infs')->onDelete('cascade');
        // });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('add_team_members', function (Blueprint $table) {
            //
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('user_id');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('add_team_members')->onDelete('cascade');
            $table->string('task_name');
            $table->integer('time_estimate')->nullable();

            $table->string('priority')->nullable();

            $table->string('DueDate')->nullable();
            // $table->string('Start_time')->nullable();
            // $table->string('End_time')->nullable();
            $table->timestamp('Start_time')->nullable();
            $table->timestamp('End_time')->nullable();

            $table->string('total_time')->nullable();
            $table->text('Notes')->nullable();

            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

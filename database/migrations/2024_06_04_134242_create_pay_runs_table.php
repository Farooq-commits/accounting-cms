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
        Schema::create('pay_runs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_member_id');
            $table->unsignedBigInteger('user_id');

            $table->foreign('team_member_id')->references('id')->on('add_team_members')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->integer('total_hours_work');
            $table->decimal('hourly_rate', 8, 2);
            $table->decimal('base_salary', 10, 2);
            $table->integer('over_time_hours');
            $table->decimal('over_time_rate', 8, 2);
            $table->decimal('total_over_amount', 10, 2);

            $table->decimal('bonus_comm', 10, 2)->nullable();
            $table->decimal('flat_rate', 10, 2)->nullable();
            $table->decimal('gift', 10, 2)->nullable();
            $table->decimal('allowances', 10, 2)->nullable();

            $table->decimal('gross_salary', 10, 2)->nullable();
            $table->decimal('insurance', 10, 2)->nullable();
            $table->decimal('other_deductions', 10, 2)->nullable();
            $table->decimal('payout_w', 10, 2)->nullable();
            $table->decimal('income_tax', 10, 2)->nullable();
            $table->decimal('net_pay_out_w', 10, 2)->nullable();
            
            $table->string('Duration')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pay_runs');
    }
};

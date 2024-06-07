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
        Schema::create('employees_two', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number');
            $table->string('employee_name');
            $table->date('hired_date');
            $table->date('birthdate');
            $table->string('religion');
            $table->string('gender');
            $table->string('cnic');
            $table->string('father_husband');
            $table->string('nationality');
            $table->string('city');
            $table->string('state');
            $table->string('email');
            $table->string('phone');
            $table->string('zipcode');
            $table->string('address');
            $table->string('POSCustomer');
            $table->string('POSCashAccount');
            $table->string('designation');
            $table->string('department_name');
            $table->string('employee_type');
            $table->string('subsidiary');
            $table->string('location_name');
            $table->string('work_calendar');
            $table->string('employee_machine_number');
            $table->string('define_payroll');
            $table->string('working_status');
            $table->string('employee_grade');
            $table->string('employee_job');
            $table->string('image'); // You might want to store the file path instead of the actual image
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_two');
    }
};

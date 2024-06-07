<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Employee;


return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_work', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->string('Day');
            $table->time('Clock_in');
            $table->time('Clock_out');
            $table->decimal('Total_Hours', 8, 2); // Adjust precision and scale as needed
            $table->text('Daily_Report')->nullable();
            $table->text('Weekly_Report')->nullable();

            $table->foreignIdFor(Employee::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_work');
    }
};

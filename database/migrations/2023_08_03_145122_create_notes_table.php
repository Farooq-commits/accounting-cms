<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\CustomPayment;
use App\Models\Employee;
use App\Models\Customer;



return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('heading')->nullable();
            $table->enum('status', ['Complete', 'Pending', 'Process',])->nullable();

            $table->string('customer_email');
            $table->enum('record_of', ['Call', 'Text', 'Fax', 'Mail', 'Email', 'Meeting'])->nullable();
            $table->time('time')->nullable();
            $table->text('details')->nullable();
            $table->boolean('todo_list')->default(false);
            $table->boolean('remainder')->default(false);

            $table->decimal('Actual_Time', 8, 2)->nullable(); 
            $table->decimal('Estimated_Time', 8, 2)->nullable(); // Adjust precision and scale as needed
            $table->time('Start_Time')->nullable();
            $table->time('End_Time')->nullable();

            $table->date('date')->nullable();

            $table->integer('Amount')->nullable();
            $table->string('Posted_by')->nullable();
            $table->string('Type')->nullable();





            $table->foreignIdFor(Employee::class)->nullable();
            $table->foreignIdFor(Customer::class)->nullable();
        });
    }

         // $table->unsignedBigInteger('customer_id');
         // $table->foreign('customer_id')->references('id')->on('custom_payments');
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notes');
    }
};

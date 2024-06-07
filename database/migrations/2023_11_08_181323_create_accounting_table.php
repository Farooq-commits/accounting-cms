<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('AccountDr')->nullable();
            $table->decimal('Debit', 10, 2)->nullable();
            $table->string('AccountCr')->nullable();
            $table->decimal('Credit', 10, 2)->nullable();
            $table->text('Description')->nullable();
            
            $table->bigInteger('acr_id');
            $table->bigInteger('adr_id');

            $table->string('acr_main')->nullable();
            $table->string('acr_sub')->nullable();
            $table->string('acr_cat')->nullable();


            $table->string('adr_main')->nullable();
            $table->string('adr_sub')->nullable();
            $table->string('adr_cat')->nullable();

            $table->timestamps();
        });
    }

        // New fields
            //   $table->string('name_acc')->nullable();
            //   $table->integer('AccountsNumber_acc')->nullable();
            //   $table->string('TypeOfAccount_acc')->nullable();
            //   $table->string('SubType_acc')->nullable();
            //   $table->string('Category_acc')->nullable();
            //   $table->date('StartingDate_acc')->nullable();
            //   $table->decimal('Balance_acc', 10, 2)->nullable();
            //   $table->date('Date_acc')->nullable();
            //   $table->text('Description_acc')->nullable();
            //   $table->decimal('Debit_acc', 10, 2)->nullable();
            //   $table->decimal('Credit_acc', 10, 2)->nullable();
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('accounting');
    }
};

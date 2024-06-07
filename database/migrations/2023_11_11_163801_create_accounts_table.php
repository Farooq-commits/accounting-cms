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
        
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('Code')->unique()->nullable();
            $table->enum('Account', ['Assets', 'Liabilities', 'Equity', 'Income', 'Expense']);
            $table->string('Type');
            $table->string('Category')->nullable();
            $table->date('StartingDate')->nullable();
            $table->decimal('Balance', 10, 2)->nullable();
            // added field 
            $table->decimal('StartingBalance', 10, 2)->nullable();
            
            $table->decimal('Debit', 10, 2)->nullable();
            $table->decimal('Credit', 10, 2)->nullable();
            $table->timestamps();
        });
    }
            // $table->text('Description')->nullable();  
            // $table->enum('Enabled', ['Yes', 'No']);
             // $table->decimal('ClosingBalance', 10, 2)->nullable();
            // $table->date('Date')->nullable();
            // $table->decimal('Debit', 10, 2)->nullable();
            // $table->decimal('Credit', 10, 2)->nullable();


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('accounts');
    }
};

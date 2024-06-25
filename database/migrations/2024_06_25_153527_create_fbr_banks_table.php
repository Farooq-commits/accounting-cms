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
        Schema::create('fbr_banks', function (Blueprint $table) {
            $table->id();
            $table->string('timeLine')->nullable();
            $table->unsignedBigInteger('fbr_tax_id');
            $table->foreign('fbr_tax_id')->references('id')->on('fbr_taxes')->onDelete('cascade');
            $table->string('IBN')->nullable();
            $table->text('detail')->nullable();
            $table->decimal('Balance', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fbr_banks');
    }
};

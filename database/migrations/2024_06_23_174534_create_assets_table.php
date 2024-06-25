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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fbr_tax_id');
            $table->foreign('fbr_tax_id')->references('id')->on('fbr_taxes')->onDelete('cascade');
            $table->integer('asset_value')->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('asset_type')->nullable();
            $table->string('timeLine')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};

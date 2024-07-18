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
        Schema::create('fbr_taxes', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->string('cnic')->nullable();
            $table->string('fbr_password')->nullable();
            $table->string('cell_number')->nullable();
            $table->string('email')->nullable();
            $table->decimal('total_annual_salary', 15, 2)->nullable();
            $table->decimal('total_salary_tax_withheld', 15, 2)->nullable();
            $table->decimal('annual_pension_one_source', 15, 2)->nullable();
            $table->decimal('pension_another_source', 15, 2)->nullable();
            $table->decimal('pension_tax_withheld', 15, 2)->nullable();
            $table->decimal('total_annual_commissions_life', 15, 2)->nullable();
            $table->decimal('tax_withheld_life', 15, 2)->nullable();
            $table->decimal('total_annual_commissions_non_life', 15, 2)->nullable();
            $table->decimal('tax_withheld_non_life', 15, 2)->nullable();
            $table->decimal('total_annual_commissions_advertising', 15, 2)->nullable();
            $table->decimal('tax_withheld_advertising', 15, 2)->nullable();
            $table->decimal('total_annual_commissions_other', 15, 2)->nullable();
            $table->decimal('tax_withheld_other', 15, 2)->nullable();
            $table->decimal('total_income_pakistan', 15, 2)->nullable();
            $table->decimal('total_foreign_income', 15, 2)->nullable();
            $table->decimal('agricultural_rental_income', 15, 2)->nullable();
            $table->decimal('tax_withheld_agricultural_rental', 15, 2)->nullable();
            $table->decimal('other_rental_income', 15, 2)->nullable();
            $table->decimal('tax_withheld_other_rental', 15, 2)->nullable();

            $table->string('bank_name')->nullable();
            $table->string('bank_address')->nullable();
            $table->string('iban')->nullable();
            $table->decimal('total_amount_profit_bank', 15, 2)->nullable();
            $table->decimal('tax_withheld_bank', 15, 2)->nullable();
            $table->string('another_bank_name')->nullable();
            $table->string('another_bank_address')->nullable();
            $table->string('another_iban')->nullable();
            $table->decimal('total_amount_profit_another_bank', 15, 2)->nullable();
            $table->decimal('tax_withheld_another_bank', 15, 2)->nullable();
            $table->decimal('total_amount_dividend', 15, 2)->nullable();
            $table->decimal('tax_withheld_dividend', 15, 2)->nullable();
            $table->string('type_of_asset_sold')->nullable();
            $table->date('date_of_purchase')->nullable();
            $table->date('date_of_sale')->nullable();
            $table->decimal('amount_of_profit', 15, 2)->nullable();
            $table->decimal('amount_of_loss', 15, 2)->nullable();
            $table->decimal('tax_withheld_asset_sale', 15, 2)->nullable();
            $table->string('name_of_bond')->nullable();
            $table->decimal('total_amount_profit_bonds', 15, 2)->nullable();
            $table->decimal('tax_withheld_bonds', 15, 2)->nullable();
            $table->decimal('beginning_value', 15, 2)->nullable();
            $table->string('beginning_balance')->nullable();
            $table->string('end_balance')->nullable();
            $table->decimal('funds_received_abroad', 15, 2)->nullable();

            $table->decimal('commission_life', 15, 2)->nullable();
            $table->decimal('commission_life_held', 15, 2)->nullable();
            $table->decimal('commission_non_life', 15, 2)->nullable();
            $table->decimal('commission_non_life_held', 15, 2)->nullable();
            $table->decimal('commission_ad', 15, 2)->nullable();
            $table->decimal('commission_ad_held', 15, 2)->nullable();
            $table->decimal('commission_other', 15, 2)->nullable();
            $table->decimal('commission_other_held', 15, 2)->nullable();
            $table->decimal('freelance_pak', 15, 2)->nullable();
            $table->decimal('freelance_pak_held', 15, 2)->nullable();
            $table->decimal('freelance_out', 15, 2)->nullable();
            $table->decimal('freelance_out_held', 15, 2)->nullable();
            $table->decimal('pension1', 15, 2)->nullable();
            $table->decimal('pension1_held', 15, 2)->nullable();
            $table->decimal('bonds', 15, 2)->nullable();
            $table->decimal('bonds_held', 15, 2)->nullable();
            $table->decimal('dividend', 15, 2)->nullable();
            $table->decimal('dividend_held', 15, 2)->nullable();
            $table->decimal('debt', 15, 2)->nullable();
            $table->decimal('debt_held', 15, 2)->nullable();
            $table->decimal('asset_sale', 15, 2)->nullable();
            $table->decimal('asset_sale_held', 15, 2)->nullable();
            $table->decimal('rental_ag', 15, 2)->nullable();
            $table->decimal('rental_ag_held', 15, 2)->nullable();
            $table->decimal('rental_no', 15, 2)->nullable();
            $table->decimal('rental_no_held', 15, 2)->nullable();

            $table->string('taxFiler')->nullable();
            $table->string('passAsk')->nullable();

            
            $table->string('type')->nullable();
            $table->string('form')->nullable();
            $table->string('measurement_unit')->nullable();
            $table->decimal('total_area', 10, 2)->nullable();
            $table->integer('unit_no')->nullable();
            $table->string('complex_street')->nullable();
            $table->string('area_locality')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('capacity')->nullable();
            $table->decimal('share_percentage', 5, 2)->nullable();

            
            $table->string('TextYear')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fbr_taxes');
    }
};

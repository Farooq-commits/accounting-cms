<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbrTax extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'cnic', 'fbr_password', 'cell_number', 'email',
        'total_annual_salary', 'total_salary_tax_withheld', 'annual_pension_one_source', 
        'pension_another_source', 'pension_tax_withheld', 'total_annual_commissions_life', 
        'tax_withheld_life', 'total_annual_commissions_non_life', 'tax_withheld_non_life', 
        'total_annual_commissions_advertising', 'tax_withheld_advertising', 
        'total_annual_commissions_other', 'tax_withheld_other', 'total_income_pakistan', 
        'total_foreign_income', 'agricultural_rental_income', 'tax_withheld_agricultural_rental', 
        'other_rental_income', 'tax_withheld_other_rental', 'bank_name', 'bank_address', 'iban', 
        'total_amount_profit_bank', 'tax_withheld_bank', 'another_bank_name', 'another_bank_address', 
        'another_iban', 'total_amount_profit_another_bank', 'tax_withheld_another_bank', 
        'total_amount_dividend', 'tax_withheld_dividend', 'type_of_asset_sold', 'date_of_purchase', 
        'date_of_sale', 'amount_of_profit', 'amount_of_loss', 'tax_withheld_asset_sale', 'name_of_bond', 
        'total_amount_profit_bonds', 'tax_withheld_bonds', 'beginning_value', 'beginning_balance', 
        'end_balance', 'funds_received_abroad', 'commission_life', 'commission_life_held', 
        'commission_non_life', 'commission_non_life_held', 'commission_ad', 'commission_ad_held', 
        'commission_other', 'commission_other_held', 'freelance_pak', 'freelance_pak_held', 
        'freelance_out', 'freelance_out_held', 'pension1', 'pension1_held', 'bonds', 'bonds_held', 
        'dividend', 'dividend_held', 'debt', 'debt_held', 'asset_sale', 'asset_sale_held', 
        'rental_ag', 'rental_ag_held', 'rental_no', 'rental_no_held', 'taxFiler',
        'type', 'passAsk',
        'form',
        'measurement_unit',
        'total_area',
        'unit_no',
        'complex_street',
        'area_locality',
        'city',
        'district',
        'capacity',
        'share_percentage','TextYear',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
    public function fbrLoans()
    {
        return $this->hasMany(FbrLoan::class);
    }
    public function fbrBank()
    {
        return $this->hasMany(FbrBank::class);
    }
}

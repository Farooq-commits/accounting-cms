<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'Product_type',
        'CarrierVendor',
        'PolicyNumber_product',
        'Product',
        'EffectiveDate',
        'EFTDate',
        '#ofInsureds',
        'InsuredItems',
        'Lien',
        'BasePremium',
        'Totalfees',
        'TermPremium',
        'Term',
        'AnnualPremium',
        'AmountDue',
        'PymtBasePrem',
        'DueDate',
        'PaidDate',
        'NextAmount',
        'Dueon',
        'ReceivedBy',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}

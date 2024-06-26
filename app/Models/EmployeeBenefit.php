<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBenefit extends Model
{
    use HasFactory;
    protected $fillable = [
        'your_name',
        'your_email',
        'your_phone',
        'business_name',
        'business_phone',
        'your_position',
        'business_activity',
        'website_address',
        'business_email',
        'business_address',
        'annual_turnover',
        'number_of_employees',
        'life_health_coverage',
        'retirement_pension_plans',
        'provident_fund_gratuity',
        'eobi_management',
        'payroll_management',
        'sales_tax_assistance',
        'accounting_assistance',
        'business_logo',
        'insurance_assistance',
        'business_email_professional',
        'website_need',
        'social_media_pages',
        'digital_marketing_assistance',
    ];
}

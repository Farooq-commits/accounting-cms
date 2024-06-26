<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingForm extends Model
{
    use HasFactory;
    protected $fillable = [
        'your_name', 'your_email', 'your_phone', 'business_name', 'business_phone', 'your_position', 'business_activity',
        'website_address', 'business_email', 'business_address', 'annual_turnover', 'number_of_employees',
        'number_of_invoices', 'number_of_receipts', 'estimated_transactions', 'accounting_system',
        'accounting_system_type', 'payroll_management', 'sales_tax', 'employee_benefits', 'business_logo',
        'insurance', 'professional_business_email', 'website', 'social_media', 'digital_marketing'
    ];
}

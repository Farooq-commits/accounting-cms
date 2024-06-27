<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessRegister extends Model
{
    use HasFactory;
    protected $fillable = [
        'full_name',
        'cell_number',
        'email',
        'type_of_business',
        'start_up_capital',
        'name_1',
        'name_2',
        'name_3',
        'business_cell_number',
        'service_provider',
        'service_provider2',
        'business_address',
        'city',
        'province',
        'postal_code',
        'is_office_address',
        'partner_name_cnic',
        'partner_cnic',
        'partner_phone',
        'partner_service_provider',
        'partner_ownership_percent',
        'partner_number_on_cnic',
        'partner_address',
        'partner_address_line2',
        'partner_city',
        'partner_province',
        'partner_postal_code',
    ];
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessRegister extends Model
{
    use HasFactory;
    protected $fillable = [
        'address_type',
        'unit',
        'complex_street',
        'area_locality',
        'district',
        'town',
        'city',
        'province',
        'postal_code',
        'telephone',
        'cell_phone',
        'fax',
        'email',
        'full_name',
        'nationality',
        'cnic_nicop',
        'passport_no',
        'relationship',
        'father_husband_name',
        'address',
        'res_city',
        'res_province',
        'country',
        'res_postal_code',
        'occupation',
        'ntn',
    ];
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoleProprietor extends Model
{
    use HasFactory;
    protected $fillable = [
        'business_name',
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
        'country',
        'occupation',
        'ntn',
    ]; 
}

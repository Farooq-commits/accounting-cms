<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomPayment extends Model
{
    use HasFactory;

    // protected $table ="custom_payments";
    // protected $primaryKey ="id";

    protected $fillable = [
        'f_name',
        'm_name',
        'l_name',
        'email',
        'phone',
        'bus_phone',
        'gender',
        'dob',
        'ss#',
        'id#',
        'id_type',
        'address',
        'city',
        'country',
        'state',
        'zip_code',
        'bus_own',
        'bus_type',
        'bus_name',
        'ein',
        'bus_website',
        'bus_address',
        'bus_city',
        'bus_country',
        'bus_zip',
        
        'customer_type',
        'referral',
        'marital_status',

        // spouse fields start   
        'f_name_sp',
        'm_name_sp',
        'l_name_sp',
        'email_sp',
        'phone_sp',
        'bus_phone_sp',
        'gender_sp',
        'dob_sp',
        'ss#_sp',
        'id#_sp',
        'id_type_sp',
        'address_sp',
        'city_sp',
        'country_sp',
        'state_sp',
        'zip_sp',
        'bus_own_sp',
        'bus_type_sp',
        'bus_name_sp',
        'ein_sp',
        'bus_website_sp',
        'bus_address_sp',
        'bus_city_sp',
        'bus_country_sp',
        'bus_zip_sp',
    ];
    

    public function notes()
    {
        return $this->hasMany(Notes::class, 'customer_email', 'email');
    }
}

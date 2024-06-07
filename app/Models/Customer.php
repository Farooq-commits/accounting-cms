<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $primaryKey = "cus_id";
    protected $fillable = [
        'Active',
        'FIRSTNAME',
        'MIDDLE',
        'LASTNAME',
        'DOB',
        'SSN',
        'TypeofID',
        'Phone',
        'CellPhone',
        'email',
        // business
        'BusinessName',
        'BusinessForm',
        'BusinessPhone',
        'TypeofBusines',
        'BusinessEmail',
        'AnnRevenues',
        'ContactName',
        'NoofEmployees',
        'Contact#',
        'EIN',
        // Partner/Spouse Fields
        'sp_FIRSTNAME',
        'sp_MIDDLE',
        'sp_LASTNAME',
        'sp_DOB',
        'sp_SSN',
        'sp_TypeofID',
        'sp_Phone',
        'sp_CellPhone',
        'sp_Email',
    ];
    

    public function payment_detail(){
        return $this->hasMany(PaymentDetail::class,'customer_id');
    }

    public function driver_detail(){
        return $this->hasMany(DriverDetail::class,'customer_id');
    }

    public function physical_address(){
        return $this->hasMany(PhysicalAddress::class,'customer_id');
    }

    public function mailing_address(){
        return $this->hasMany(MailingAddress::class,'customer_id');
    }

    public function work_bussiness_address(){
        return $this->hasMany(WorkBussinessAddress::class,'customer_id');
    }

    public function insured_items(){
        return $this->hasMany(InsuredItem::class,'customer_id');
    }
    
    public function lien_info(){
        return $this->hasMany(LienInfo::class,'customer_id');
    }

    public function premium_calculation(){
        return $this->hasMany(PremiumCalculation::class,'customer_id');
    }
    
    public function date_and_amount(){
        return $this->hasMany(DatesAndAmount::class,'customer_id');
    }

    public function customer_products(){
        return $this->hasMany(CustomerProduct::class,'customer_id');
    }

    public function customer_vehicles(){
        return $this->hasMany(CustomerVehicle::class,'customer_id');
    }

    public function customer_properties(){
        return $this->hasMany(CustomerProperty::class,'customer_id');
    }

    public function customer_driver(){
        return $this->hasMany(CustomerDriver::class,'customer_id');
    }

    public function customer_notes(){
        return $this->hasMany(CustomerNotes::class,'customer_id');
    }

    public function customer_reminder(){
        return $this->hasMany(CustomerReminder::class,'customer_id');
    }

    public function customer_record(){
        return $this->hasMany(CustomerRecord::class,'customer_id');
    }

    public function transaction(){
        return $this->hasMany(Transaction::class,'customer_id');
    }
    
   

    public function notes()
    {
        return $this->hasMany(Notes::class, 'customer_email', 'email');
    }
}
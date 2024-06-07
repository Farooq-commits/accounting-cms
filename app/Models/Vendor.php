<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Vendor extends Model
{
    use HasFactory;
    protected $guarded = [];  
    public function vendorLoginInfo()
    {
        return $this->hasOne(VendorLoginInfo::class);
    }
    public function vendorPointOfContact()
    {
        return $this->hasMany(VendorPointOfContact::class);
    }

    public function transaction(){
        return $this->hasMany(Transaction::class,'vendor_id');
    }
}

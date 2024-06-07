<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerVehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'Vin',
        'YrMakeModel',
        'LienHolder',
        'LienNo',
        'LienholderPhone',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerProperty extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'street_and_no',
        'city',
        'state',
        'zip',
        'lien_holder_info',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDriver extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'excluded',
        'first_name',
        'last_name',
        'dob',
        'id_type',
        'id_dl_no',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}

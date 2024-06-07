<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'Date',
        'account_id',
        'vendor_id',
        'customer_id',
        'account_name',
        'Debit',
        'Credit',
        'type',
        'main',
        'sub',
        'cat',

        // Add other columns if needed
    ];


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}


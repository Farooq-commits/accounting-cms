<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbrLoan extends Model
{
    use HasFactory;
    protected $fillable = [
        'fbr_tax_id',
        'NIC',
        'Amount',
        'Detail',
        'type'
    ];

    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class);
    }
}

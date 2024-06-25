<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbrBank extends Model
{
    use HasFactory;
    protected $fillable = [
        'timeLine',
        'fbr_tax_id',
        'IBN',
        'detail',
        'Balance'
    ];

    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class);
    }
}

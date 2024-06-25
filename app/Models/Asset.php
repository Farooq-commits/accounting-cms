<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    protected $fillable = [
        'fbr_tax_id',
        'asset_value',
        'purchase_date',
        'asset_type',
        'timeLine',
    ];

    public function fbrTax()
    {
        return $this->belongsTo(FbrTax::class);
    }
}

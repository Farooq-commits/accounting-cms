<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerImport extends Model
{
    use HasFactory;
    protected $table = 'customer_import';

    protected $fillable = [
        'name',
        'type',
        'file_name',
        'file_path',

    ];
}

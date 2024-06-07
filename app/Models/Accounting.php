<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accounting extends Model
{
    use HasFactory;
    protected $table = 'accounting';
    public $timestamps = true;

    protected $fillable = [
        'date',
        'AccountDr',
        'Debit',
        'AccountCr',
        'Credit',
        'Description',
        
        // 'name_acc',
        // 'AccountsNumber_acc',
        // 'TypeOfAccount_acc',
        // 'SubType_acc',
        // 'Category_acc',
        // 'StartingDate_acc',
        // 'Balance_acc',
        // 'Date_acc',
        // 'Description_acc',
        // 'Debit_acc',
        // 'Credit_acc',
        
        'acr_id',
        'acr_main',
        'acr_sub',

        'adr_id',
        'adr_main',
        'adr_sub',

        'acr_cat',
        'adr_cat',

        // 'created_at',


    ];
}

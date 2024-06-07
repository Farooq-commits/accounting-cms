<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    protected $table = 'accounts';
    protected $fillable = [
        'name',
        'Code',
        'Account',
        'Type',
        'StartingBalance',
        'Category',
        'StartingDate',
        'Balance',
        // 'ClosingBalance',
        // 'Date',
        'Debit',
        'Credit',
    ];

    public function transaction(){
        return $this->hasMany(Transaction::class,'account_id');
    }

    // public function transactionOut()
    // {
    //     return $this->hasMany(TransactionOut::class, 'moneyOut_id');
    // }
  
}

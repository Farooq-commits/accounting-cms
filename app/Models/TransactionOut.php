<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionOut extends Model
{
    use HasFactory;
    protected $table ="transaction_out";
    protected $fillable = [
        'type',
        'Date_out',
        'vendor_id',
        'bank_id',
        'vendorAcc_id',
        'moneyOut_id',
        'for_what_money_out',
        'amount_now_out',
        'amount_later_out',
        'out_main',
        'out_sub',
        'out_cat',
    ];

      public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

     public function transactionOut()
    {
        return $this->belongsTo(Account::class, 'moneyOut_id');
    }

    public function bank()
    {
        return $this->belongsTo(Account::class, 'bank_id');
    }
}

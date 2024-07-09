<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadInfo extends Model
{
    protected $table = 'lead_info';
    use HasFactory;
    protected $fillable = [
        'affiliate', 'cnic', 'ntn', 'phone', 'email', 'contact_name', 
        'iris_username', 'iris_password', 'pta_username', 'pta_password', 
        'business_name', 'business_phone', 'work_type', 'secp_username', 
        'secp_password', 'pseb_username', 'pseb_password', 'lead_date', 
        'lead_source', 'follow_up_datetime', 'follow_up_type', 
        'retainer_payment', 'payment_date', 'invoice_date', 'balance_due', 
        'balance_due_date'
    ];

    public function services()
    {
        return $this->hasMany(LeadService::class);
    }
}

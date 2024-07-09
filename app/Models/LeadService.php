<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadService extends Model
{
    protected $table = 'lead_services';
    use HasFactory;
    protected $fillable = ['lead_info_id', 'name', 'amount'];

    public function leadInfo()
    {
        return $this->belongsTo(LeadInfo::class);
    }
}

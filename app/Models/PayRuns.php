<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayRuns extends Model
{
    use HasFactory;
    protected $table = 'pay_runs';

    protected $fillable = [
        'team_member_id',
        'user_id',
        'total_hours_work',
        'hourly_rate',
        'base_salary',
        'over_time_hours',
        'over_time_rate',
        'total_over_amount',
        'bonus_comm',
        'flat_rate',
        'gift',
        'allowances',
        'gross_salary',
        'insurance',
        'other_deductions',
        'payout_w',
        'income_tax',
        'net_pay_out_w',
        'Duration',
    ];

    public function teamMember()
    {
        return $this->belongsTo(AddTeam_Member::class, 'team_member_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pay_Period extends Model
{
    use HasFactory;
    protected $table = 'pay__periods';
    protected $fillable = [
        'Pay_Period',
        'selectPeriod',
        'From_Calendar',
        'To_Calendar',
        'Date',
        'Login',
        'Logout',
        'Total_Today',
        'Total_Pay_Period',
        'add_team_member_id'
    ];

    public function addTeamMember()
    {
        return $this->belongsTo(AddTeam_Member::class, 'add_team_member_id');
    }
}

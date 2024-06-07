<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    use HasFactory;

    protected $table = 'rates';
    protected $fillable = [
        'Hourly_Rate',
        'Monthly_Rate',
        'Annual_Rate',
        'Hourly_Over_Time_Rate',
        'Minimum_Weekly_Hours',
        'Minimum_Monthly_Hours',
        'add_team_member_id'
    ];

    public function addTeamMember()
    {
        return $this->belongsTo(AddTeam_Member::class, 'add_team_member_id');
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSheet extends Model
{
    use HasFactory;
    protected $table = 'timesheet';


    protected $fillable = [
        'Date',
        'Hours',
        'Login',
        'Logout',
        'member_id',
    ];

    public function teamMember()
    {
        return $this->belongsTo(AddTeam_Member::class, 'member_id');
    }

}

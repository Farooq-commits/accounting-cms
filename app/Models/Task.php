<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'task_name',
        'status',
        'time_estimate',
        'total_time',
        'Start_time',
        'End_time',
        'Notes',
        'DueDate',
        
        'user_id',
        'priority',

    ];

    public function project() 
    {
        return $this->belongsTo(Project::class);
    }
    public function user()
    {
        return $this->belongsTo(AddTeam_Member::class);
    }
}

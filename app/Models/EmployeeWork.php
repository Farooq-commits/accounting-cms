<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeWork extends Model
{
    use HasFactory;
    protected $table ="employee_work";



    protected $fillable = [
        'Date',
        'Day',
        'Clock_in',
        'Clock_out',
        'Total_Hours',
        'Daily_Report',
        'Weekly_Report',
        'employee_id',
    ];



    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee_two extends Model
{
    use HasFactory;

        protected $table = 'employees_two';
        protected $fillable = [
            'employee_number',
            'employee_name',
            'hired_date',
            'birthdate',
            'religion',
            'gender',
            'cnic',
            'father_husband',
            'nationality',
            'city',
            'state',
            'email',
            'phone',
            'zipcode',
            'address',
            'POSCustomer',
            'POSCashAccount',
            'designation',
            'department_name',
            'employee_type',
            'subsidiary',
            'location_name',
            'work_calendar',
            'employee_machine_number',
            'define_payroll',
            'working_status',
            'employee_grade',
            'employee_job',
            'image',
        ];

}

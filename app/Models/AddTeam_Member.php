<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee_Freelancer_Contractor_Inf;

class AddTeam_Member extends Model
{
    use HasFactory;
    protected $table = 'add_team_members';

    protected $fillable = [
        'user_id',
        'start_date',
        'First_Name',
        'Middle_Name',
        'Surname',
        'Company_Name',
        'CNIC_NTN',
        'Cell',
        'Email',
        'Address_Line_1',
        'Address_Line_2',
        'City',
        'Province',
        'status',
        'salary_type',
        'Tax_Accountant',
        'Life_Insurance',
        'Non_Life_Insurance',
        'Wordpress',
        'PHP_Laravel',
        'MySQL',
        'On_Page_SEO',
        'Off_Page_SEO',
        'Technical_SEO',
        'PPC',
        'Non_LifeInsurance',
        'Content_Writer',
        'Notes',
        'Social_Media',
        'Graphic_Designer',
        'image',
        'employee_freelancer_contractor_inf_id',
        'EmployeeID',
        'EmployeeJobDept',
        'EmployeeBankName',
        'EmployeeAccount',
        'EmployeeIBAN',
        'Bonus',
        'Commission',
        'Allowance',
        'Gift',
        'Insurance',
        'EmployerPF',
        'Gratuity',
        'BaseSalary',
        'TotalOvetime',
        'flatRateWithCommision',
        'addPension',
        'Extra1',
        'Extra2',
        'Extra3',
    ];
    
    protected $casts = [
        'Tax_Accountant' => 'boolean',
        'Life_Insurance' => 'boolean',
        // Add other boolean fields...
    ];

    public function rate()
{
    return $this->hasOne(Rate::class, 'add_team_member_id');
}

    
public function payPeriod()
{
    return $this->hasOne(Pay_Period::class, 'add_team_member_id');
}

public function user()
{
    return $this->belongsTo(User::class);
}

public function employeeFreelancerContractorInf() {
    return $this->belongsTo(Employee_Freelancer_Contractor_Inf::class, 'employee_freelancer_contractor_inf_id');
}


}

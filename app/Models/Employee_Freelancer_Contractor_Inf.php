<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AddTeam_Member;


class Employee_Freelancer_Contractor_Inf extends Model
{
    use HasFactory;
    protected $table = 'employee__freelancer__contractor__infs';

    protected $fillable = [
        'HR_Manager',
        'Corporate_Law',
        'Tax_Accountant',
        'Quickbooks',
        'MySQL',
        'Python_Django',
        'MERN',
        'MEAN',
        'GraphicDesigner',
        'VirtualAssitant',
        'CustomerSupport',
        'Sales',
        'Telemarketing',
        'Life_Insurance',
        'Non_Life_Insurance',
        'WordPress',
        'PHP_Laravel',
        'OnpageSEO',
        'OffPageSEO',
        'TechnicalSEO',
        'ContentWriter',
        'SocialMedia',
        'Model',
        'Actress',
        'Videographer',
        'VideoAnimation',
        'full_name',
        'cnic_number',
        'business_name',
        'ntn',
        'PhoneNumber',
        'Website',
        'LinkedinID',
        'Email',
        'FiverrID',
        'FacebookID',
        'project_type',
        'MinimumHourlyRate',
        'MinimumMonthlySalary',
        'CompanyName',
        'Salary',
        'EndingDate',
        'ManagerPhoneNumber',
        'about_yourself',
        'JobTitle',
        'StartingDate',
        'Reasonforleaving',
        'other_job_experience',
        'other_job_experience1',
        'JobTitle1',
        'Salary1',
        'StartingDate1',
        'EndingDate1',
        'ReasonForLeaving1',
        'ManagerPhoneNumber1',
        'other_job_experience_01',
        'CompanyName2',
        'JobTitle2',
        'Salary2',
        'StartingDate2',
        'EndingDate2',
        'ReasonForLeaving2',
        'ManagerPhoneNumber2',
        'ReferredBy',
        'addedTo_Team_Member',
    ];

    public function teamMembers() {
        return $this->hasMany(AddTeam_Member::class, 'employee_freelancer_contractor_inf_id');
    }
    

}

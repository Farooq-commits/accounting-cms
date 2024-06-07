<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee_Freelancer_Contractor_Inf;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Models\AddTeam_Member;

class Employee_Freelancer_ContractorInfo extends Controller
{
    public function index(){
        return view('ali/Employee_Freelancer_ContractorInfo');
    }

    public function create(Request $request){
        $Employee_Freelancer_Contractor = new Employee_Freelancer_Contractor_Inf;

        $Employee_Freelancer_Contractor->Corporate_Law = $request->Corporate_Law;
        $Employee_Freelancer_Contractor->Tax_Accountant = $request->Tax_Accountant;
        $Employee_Freelancer_Contractor->MySQL = $request->MySQL;
        $Employee_Freelancer_Contractor->Python_Django = $request->Python_Django;
        $Employee_Freelancer_Contractor->MERN = $request->MERN;
        $Employee_Freelancer_Contractor->MEAN = $request->MEAN;
        $Employee_Freelancer_Contractor->GraphicDesigner = $request->GraphicDesigner;
        $Employee_Freelancer_Contractor->VirtualAssitant = $request->VirtualAssitant;
        $Employee_Freelancer_Contractor->CustomerSupport = $request->CustomerSupport;
        $Employee_Freelancer_Contractor->Sales = $request->Sales;
        $Employee_Freelancer_Contractor->Telemarketing = $request->Telemarketing;
        $Employee_Freelancer_Contractor->Life_Insurance = $request->Life_Insurance;
        $Employee_Freelancer_Contractor->Non_Life_Insurance = $request->Non_Life_Insurance;
        $Employee_Freelancer_Contractor->WordPress = $request->WordPress;
        $Employee_Freelancer_Contractor->PHP_Laravel = $request->PHP_Laravel;
        $Employee_Freelancer_Contractor->OnpageSEO = $request->OnpageSEO;
        $Employee_Freelancer_Contractor->OffPageSEO = $request->OffPageSEO;
        $Employee_Freelancer_Contractor->TechnicalSEO = $request->TechnicalSEO;
        $Employee_Freelancer_Contractor->ContentWriter = $request->ContentWriter;
        $Employee_Freelancer_Contractor->SocialMedia = $request->SocialMedia;
        $Employee_Freelancer_Contractor->Model = $request->Model;
        $Employee_Freelancer_Contractor->Actress = $request->Actress;
        $Employee_Freelancer_Contractor->Videographer = $request->Videographer;
        $Employee_Freelancer_Contractor->VideoAnimation = $request->VideoAnimation;
        $Employee_Freelancer_Contractor->full_name = $request->full_name;
        $Employee_Freelancer_Contractor->cnic_number = $request->cnic_number;
        $Employee_Freelancer_Contractor->business_name = $request->business_name;
        $Employee_Freelancer_Contractor->ntn = $request->ntn;
        $Employee_Freelancer_Contractor->PhoneNumber = $request->PhoneNumber;
        $Employee_Freelancer_Contractor->Website = $request->Website;
        $Employee_Freelancer_Contractor->LinkedinID = $request->LinkedinID;
        $Employee_Freelancer_Contractor->Email = $request->Email;
        $Employee_Freelancer_Contractor->FiverrID = $request->FiverrID;
        $Employee_Freelancer_Contractor->FacebookID = $request->FacebookID;
        $Employee_Freelancer_Contractor->project_type = $request->project_type;
        $Employee_Freelancer_Contractor->MinimumHourlyRate = $request->MinimumHourlyRate;
        $Employee_Freelancer_Contractor->MinimumDailyRate = $request->MinimumDailyRate;
        $Employee_Freelancer_Contractor->MinimumMonthlySalary = $request->MinimumMonthlySalary;
        $Employee_Freelancer_Contractor->CompanyName = $request->CompanyName;
        $Employee_Freelancer_Contractor->Salary = $request->Salary;
        $Employee_Freelancer_Contractor->EndingDate = $request->EndingDate;
        $Employee_Freelancer_Contractor->ManagerPhoneNumber = $request->ManagerPhoneNumber;
        $Employee_Freelancer_Contractor->about_yourself = $request->about_yourself;
        $Employee_Freelancer_Contractor->JobTitle = $request->JobTitle;
        $Employee_Freelancer_Contractor->StartingDate = $request->StartingDate;
        $Employee_Freelancer_Contractor->Reasonforleaving = $request->Reasonforleaving;
        $Employee_Freelancer_Contractor->other_job_experience = $request->other_job_experience;

        $Employee_Freelancer_Contractor->other_job_experience1 = $request->other_job_experience1;
        $Employee_Freelancer_Contractor->JobTitle1 = $request->JobTitle1;
        $Employee_Freelancer_Contractor->Salary1 = $request->Salary1;
        $Employee_Freelancer_Contractor->StartingDate1 = $request->StartingDate1;
        $Employee_Freelancer_Contractor->EndingDate1 = $request->EndingDate1;
        $Employee_Freelancer_Contractor->ReasonForLeaving1 = $request->ReasonForLeaving1;
        $Employee_Freelancer_Contractor->ManagerPhoneNumber1 = $request->ManagerPhoneNumber1;
        $Employee_Freelancer_Contractor->other_job_experience_01 = $request->other_job_experience_01;
        $Employee_Freelancer_Contractor->CompanyName2 = $request->CompanyName2;
        $Employee_Freelancer_Contractor->JobTitle2 = $request->JobTitle2;
        $Employee_Freelancer_Contractor->Salary2 = $request->Salary2;
        $Employee_Freelancer_Contractor->StartingDate2 = $request->StartingDate2;
        $Employee_Freelancer_Contractor->EndingDate2 = $request->EndingDate2;
        $Employee_Freelancer_Contractor->ReasonForLeaving2 = $request->ReasonForLeaving2;
        $Employee_Freelancer_Contractor->ManagerPhoneNumber2 = $request->ManagerPhoneNumber2;

        $Employee_Freelancer_Contractor->ReferredBy = $request->ReferredBy;

        $Employee_Freelancer_Contractor->save();

        return back()->with('success', 'Employee/Freelancer/ Contractor Info added successfully.');
        
    }

    public function show(){
        $Employee_Freelancer_Contractor_Inf = Employee_Freelancer_Contractor_Inf::all();
        return view('ali.Employee_Freelancer_Contractor_Info', compact('Employee_Freelancer_Contractor_Inf'));
    }

    public function View($id){
        $Employee = Employee_Freelancer_Contractor_Inf::findOrFail($id);
        return view('ali.ViewEmployee_Freelancer_Contractor_Info', compact('Employee'));
    }
    
    public function delete($id){
        $id = Employee_Freelancer_Contractor_Inf::findorfail($id)->delete();
        return back()->with('success', 'Employee/Freelancer/ Contractor Info deleted successfully.');
    }

    public function edit($id){
        $Employee_Freelancer_Contractor = Employee_Freelancer_Contractor_Inf::findorfail($id);
        return view('ali.Edit_Employee_Freelancer_ContractorInfo',compact('Employee_Freelancer_Contractor'));   
    }

    public function update(Request $request, $id) {
        $Employee_Freelancer_Contractor = Employee_Freelancer_Contractor_Inf::find($id);

        // print_r($Employee_Freelancer_Contractor->all()); die;
        
        $Employee_Freelancer_Contractor->Corporate_Law = $request->Corporate_Law;
        $Employee_Freelancer_Contractor->Tax_Accountant = $request->Tax_Accountant;
        $Employee_Freelancer_Contractor->MySQL = $request->MySQL;
        $Employee_Freelancer_Contractor->Python_Django = $request->Python_Django;
        $Employee_Freelancer_Contractor->MERN = $request->MERN;
        $Employee_Freelancer_Contractor->MEAN = $request->MEAN;
        $Employee_Freelancer_Contractor->GraphicDesigner = $request->GraphicDesigner;
        $Employee_Freelancer_Contractor->VirtualAssitant = $request->VirtualAssitant;
        $Employee_Freelancer_Contractor->CustomerSupport = $request->CustomerSupport;
        $Employee_Freelancer_Contractor->Sales = $request->Sales;
        $Employee_Freelancer_Contractor->Telemarketing = $request->Telemarketing;
        $Employee_Freelancer_Contractor->Life_Insurance = $request->Life_Insurance;
        $Employee_Freelancer_Contractor->Non_Life_Insurance = $request->Non_Life_Insurance;
        $Employee_Freelancer_Contractor->WordPress = $request->WordPress;
        $Employee_Freelancer_Contractor->PHP_Laravel = $request->PHP_Laravel;
        $Employee_Freelancer_Contractor->OnpageSEO = $request->OnpageSEO;
        $Employee_Freelancer_Contractor->OffPageSEO = $request->OffPageSEO;
        $Employee_Freelancer_Contractor->TechnicalSEO = $request->TechnicalSEO;
        $Employee_Freelancer_Contractor->ContentWriter = $request->ContentWriter;
        $Employee_Freelancer_Contractor->SocialMedia = $request->SocialMedia;
        $Employee_Freelancer_Contractor->Model = $request->Model;
        $Employee_Freelancer_Contractor->Actress = $request->Actress;
        $Employee_Freelancer_Contractor->Videographer = $request->Videographer;
        $Employee_Freelancer_Contractor->VideoAnimation = $request->VideoAnimation;
        $Employee_Freelancer_Contractor->full_name = $request->full_name;
        $Employee_Freelancer_Contractor->cnic_number = $request->cnic_number;
        $Employee_Freelancer_Contractor->business_name = $request->business_name;
        $Employee_Freelancer_Contractor->ntn = $request->ntn;
        $Employee_Freelancer_Contractor->PhoneNumber = $request->PhoneNumber;
        $Employee_Freelancer_Contractor->Website = $request->Website;
        $Employee_Freelancer_Contractor->LinkedinID = $request->LinkedinID;
        $Employee_Freelancer_Contractor->Email = $request->Email;
        $Employee_Freelancer_Contractor->FiverrID = $request->FiverrID;
        $Employee_Freelancer_Contractor->FacebookID = $request->FacebookID;
        $Employee_Freelancer_Contractor->project_type = $request->project_type;
        $Employee_Freelancer_Contractor->MinimumHourlyRate = $request->MinimumHourlyRate;
        $Employee_Freelancer_Contractor->MinimumDailyRate = $request->MinimumDailyRate;
        $Employee_Freelancer_Contractor->MinimumMonthlySalary = $request->MinimumMonthlySalary;
        $Employee_Freelancer_Contractor->CompanyName = $request->CompanyName;
        $Employee_Freelancer_Contractor->Salary = $request->Salary;
        $Employee_Freelancer_Contractor->EndingDate = $request->EndingDate;
        $Employee_Freelancer_Contractor->ManagerPhoneNumber = $request->ManagerPhoneNumber;
        $Employee_Freelancer_Contractor->about_yourself = $request->about_yourself;
        $Employee_Freelancer_Contractor->JobTitle = $request->JobTitle;
        $Employee_Freelancer_Contractor->StartingDate = $request->StartingDate;
        $Employee_Freelancer_Contractor->Reasonforleaving = $request->Reasonforleaving;
        $Employee_Freelancer_Contractor->other_job_experience = $request->other_job_experience;

        $Employee_Freelancer_Contractor->other_job_experience1 = $request->other_job_experience1;
        $Employee_Freelancer_Contractor->JobTitle1 = $request->JobTitle1;
        $Employee_Freelancer_Contractor->Salary1 = $request->Salary1;
        $Employee_Freelancer_Contractor->StartingDate1 = $request->StartingDate1;
        $Employee_Freelancer_Contractor->EndingDate1 = $request->EndingDate1;
        $Employee_Freelancer_Contractor->ReasonForLeaving1 = $request->ReasonForLeaving1;
        $Employee_Freelancer_Contractor->ManagerPhoneNumber1 = $request->ManagerPhoneNumber1;
        $Employee_Freelancer_Contractor->other_job_experience_01 = $request->other_job_experience_01;
        $Employee_Freelancer_Contractor->CompanyName2 = $request->CompanyName2;
        $Employee_Freelancer_Contractor->JobTitle2 = $request->JobTitle2;
        $Employee_Freelancer_Contractor->Salary2 = $request->Salary2;
        $Employee_Freelancer_Contractor->StartingDate2 = $request->StartingDate2;
        $Employee_Freelancer_Contractor->EndingDate2 = $request->EndingDate2;
        $Employee_Freelancer_Contractor->ReasonForLeaving2 = $request->ReasonForLeaving2;
        $Employee_Freelancer_Contractor->ManagerPhoneNumber2 = $request->ManagerPhoneNumber2;

        $Employee_Freelancer_Contractor->ReferredBy = $request->ReferredBy;

        $Employee_Freelancer_Contractor->save();

        return back()->with('success', 'Employee/Freelancer/ Contractor Info Updated successfully.');


    }


    // public function sendWelcomeEmail(Request $request)
    // {
    //     print_r($request->all()); die;
    //     // Send the email
    //     Mail::to('momij299@gmail.com')->send(new WelcomeEmail());

    //     return 'Email sent successfully!';
    // }



    public function AddEmployee_Freelancer_Contractor_Inf0(Request $request, $id) {
        
        try {
            $employee = Employee_Freelancer_Contractor_Inf::findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Employee not found'], 404);
        }
        // print_r($employee->full_name); die;


        $full_name = $employee->full_name;
        $email = $employee->Email;
        $cnic_number = $employee->cnic_number;
        $phone_number = $employee->PhoneNumber;
    
        $member = new AddTeam_Member;
        $employee->addedTo_Team_Member = '1';
        $employee->save();

    
        $member->user_id = $employee->id;
        $member->Email = $email;
        $member->First_Name = $full_name;
        $member->CNIC_NTN = $cnic_number;
        $member->Cell = $phone_number;
    
        $member->start_date = '2024-05-12';
        $member->Middle_Name = 'John';
        $member->Surname = 'Doe';
        $member->Company_Name = 'ABC Inc.';
        $member->Address_Line_1 = '123 Main St';
        $member->Address_Line_2 = 'Apt 101';
        $member->City = 'New York';
        $member->Province = 'NY';
        $member->status = '0';
        $member->salary_type = 'Hourly';
        $member->Tax_Accountant = '1';
        $member->Life_Insurance = '1';
        $member->Non_Life_Insurance = '0';
        $member->Wordpress = '1';
        $member->PHP_Laravel = '0';
        $member->MySQL = '1';
        $member->On_Page_SEO = '1';
        $member->Off_Page_SEO = '0';
        $member->Technical_SEO = '1';
        $member->PPC = '0';
        $member->Non_LifeInsurance = '1';
        $member->Content_Writer = '0';
        $member->Notes = 'Lorem ipsum dolor sit amet';
        $member->Social_Media = '1';
        $member->Graphic_Designer = '0';

    
        $member->save();
    
        return redirect()->back()->with('success', 'Member added successfully');
    }
    


}

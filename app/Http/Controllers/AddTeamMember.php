<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddTeam_Member;
use App\Models\Rate;
use App\Models\Pay_Period;
use App\Models\User;



class AddTeamMember extends Controller
{
    public function AddTeamMember(Request $request){
        $user = User::all(); 

        return view('ali.AddTeamMember' ,compact('user'));
    }
    public function AddTeamMemberPost(Request $request){
        // print_r($request->all()); die;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('images'), $imageName);
        } else {
            // Handle file upload failure
            // return back()->withErrors(['image' => 'The image is required and must be valid.']);
            $imageName = null;
        }
        
    
        $teamMember = new AddTeam_Member();
        $teamMember->user_id = $request->user_id;
        $teamMember->start_date = $request->start_date;
        $teamMember->First_Name = $request->First_Name;
        $teamMember->Middle_Name = $request->input('Middle_Name', null);
        $teamMember->Surname = $request->Surname;
        $teamMember->Company_Name = $request->input('Company_Name', null);
        $teamMember->CNIC_NTN = $request->input('CNIC_NTN', null);
        $teamMember->Cell = $request->input('Cell', null);
        $teamMember->Email = $request->input('Email', null);
        $teamMember->Address_Line_1 = $request->input('Address_Line_1', null);
        $teamMember->Address_Line_2 = $request->input('Address_Line_2', null);
        $teamMember->City = $request->input('City', null);
        $teamMember->Province = $request->input('Province', null);
        $teamMember->status = $request->status;
        $teamMember->salary_type = $request->salary_type;
        $teamMember->Tax_Accountant = $request->input('Tax_Accountant', null);
        $teamMember->Life_Insurance = $request->input('Life_Insurance', null);
        $teamMember->Non_Life_Insurance = $request->input('Non_Life_Insurance', null);
        $teamMember->Wordpress = $request->input('Wordpress', null);
        $teamMember->PHP_Laravel = $request->input('PHP_Laravel', null);
        $teamMember->MySQL = $request->input('MySQL', null);
        $teamMember->On_Page_SEO = $request->input('On_Page_SEO', null);
        $teamMember->Off_Page_SEO = $request->input('Off_Page_SEO', null);
        $teamMember->Technical_SEO = $request->input('Technical_SEO', null);
        $teamMember->PPC = $request->input('PPC', null);
        $teamMember->Non_LifeInsurance = $request->input('Non_LifeInsurance', null);
        $teamMember->Content_Writer = $request->input('Content_Writer', null);
        $teamMember->Notes = $request->input('Notes', null);
        $teamMember->Social_Media = $request->input('Social_Media', null);
        $teamMember->Graphic_Designer = $request->input('Graphic_Designer', null);
        $teamMember->image = $imageName;
        
        $teamMember->EmployeeID = $request->EmployeeID;
        $teamMember->EmployeeJobDept = $request->EmployeeJobDept;
        $teamMember->EmployeeBankName = $request->EmployeeBankName;
        $teamMember->EmployeeAccount = $request->EmployeeAccount;
        $teamMember->EmployeeIBAN = $request->EmployeeIBAN;

        $teamMember->Bonus = $request->Bonus;
        $teamMember->Commission = $request->Commission;
        $teamMember->Allowance = $request->Allowance;
        $teamMember->Gift = $request->Gift;
        $teamMember->Insurance = $request->Insurance;
        $teamMember->EmployerPF = $request->EmployerPF;
        $teamMember->Gratuity = $request->Gratuity;
        $teamMember->BaseSalary = "BaseSalary";
        $teamMember->TotalOvetime = $request->IncomeTax;
        $teamMember->flatRateWithCommision = $request->flatRateWithCommision;
        $teamMember->addPension = $request->addPension;
        $teamMember->Extra1 = "Extra1";
        $teamMember->Extra2 = "Extra2";
        $teamMember->Extra3 = "Extra3";
        
        $teamMember->save();


        // Rate start
        $Rate = new Rate();
        $Rate->Hourly_Rate = $request->Hourly_Rate;
        $Rate->Monthly_Rate = $request->Monthly_Rate;
        $Rate->Annual_Rate = $request->Annual_Rate;
        $Rate->Hourly_Over_Time_Rate = $request->Hourly_Over_Time_Rate;
        $Rate->Minimum_Weekly_Hours = $request->Minimum_Weekly_Hours;
        $Rate->Minimum_Monthly_Hours = $request->Minimum_Monthly_Hours;
        $Rate->add_team_member_id = $teamMember->id;
        // Rate end
        
        // // Period Start 
        // $Pay_Period = new Pay_Period();
        // $Pay_Period->selectPeriod = $request->input('selectPeriod');
        // // Check if 'Pay_Period' exists in the request data
        // if ($request->has('Pay_Period')) {
        //     $Pay_Period->Pay_Period = $request->input('Pay_Period');
        // } else {
        //     // Provide a default value or handle the absence of 'Pay_Period' according to your logic
        //     $Pay_Period->Pay_Period = 'Default Value';
        // } // Set the 'Pay_Period' field

        // $Pay_Period->From_Calendar = $request->From_Calendar;
        // $Pay_Period->To_Calendar = $request->To_Calendar;
        // $Pay_Period->Date = $request->Date;
        // $Pay_Period->Login = $request->Login;
        // $Pay_Period->Logout = $request->Logout;
        // $Pay_Period->Total_Today = $request->Total_Today;
        // $Pay_Period->Total_Pay_Period = $request->Total_Pay_Period;
        // $Pay_Period->add_team_member_id = $teamMember->id;
        // // Period end
        // $Pay_Period->save();
        $Rate->save();
    
        return back()->with('success', 'Team member added successfully.');
    }

    public function AddTeamMemberView(){
        $addTeamMembers = AddTeam_Member::all();
        $Rate = Rate::all();
        $Pay_Period = Pay_Period::all();
        return view('ali.ViewAddTeamMember', compact('addTeamMembers','Rate','Pay_Period'));
    }


    public function ViewTeamMember($id){
        try {
            $teamMember = AddTeam_Member::findOrFail($id);
            $Rate = $teamMember->rate;
            // $Pay_Period = $teamMember->payPeriod;
            return view('ali.ViewTeamMember', compact('teamMember','id','Rate'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the case where the record is not found
            return abort(404); // or any other response or redirect as needed
        }
    }
    
    public function DeleteTeamMember($id){
        try {
            // Find the team member
            $teamMember = AddTeam_Member::findOrFail($id);
    
            // Delete related records
            if ($teamMember->rate) {
                $teamMember->rate->delete(); // Delete the rate record
            }
    
            if ($teamMember->payPeriod) {
                $teamMember->payPeriod->delete(); // Delete the pay period record
            }
    
            // Now delete the team member
            $teamMember->delete();
    
            return redirect()->back()->with('success', 'Team member deleted successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the case where the record is not found
            return abort(404); // or any other response or redirect as needed
        }
    
    }
    

    public function EditTeamMember($id){
        $user = User::all(); 
        $teamMember = AddTeam_Member::findOrFail($id);
        $Rate = $teamMember->rate;
        $PayPeriod = $teamMember->payPeriod;
        return view('ali.EditTeamMemberPage' ,compact('teamMember','user','Rate','PayPeriod'));
    }

    public function UpdateTeamMember(Request $request, $id) {
        $teamMember = AddTeam_Member::find($id);
    
        if (!$teamMember) {
            return back()->withErrors(['error' => 'Team member not found.']);
        }
    
        $teamMember->status = $request->status;
        $teamMember->salary_type = $request->salary_type;
        $teamMember->start_date = $request->start_date;
        $teamMember->First_Name = $request->First_Name;
        $teamMember->Middle_Name = $request->Middle_Name;
        $teamMember->Surname = $request->Surname;
        $teamMember->Company_Name = $request->Company_Name;
        $teamMember->CNIC_NTN = $request->CNIC_NTN;
        $teamMember->Cell = $request->Cell;
        $teamMember->Email = $request->Email;
        $teamMember->Address_Line_1 = $request->Address_Line_1;
        $teamMember->Address_Line_2 = $request->Address_Line_2;
        $teamMember->City = $request->City;
        $teamMember->Province = $request->Province;
        $teamMember->Tax_Accountant = $request->Tax_Accountant;
        $teamMember->Life_Insurance = $request->Life_Insurance;
        $teamMember->Non_Life_Insurance = $request->Non_Life_Insurance;
        $teamMember->Wordpress = $request->Wordpress;
        $teamMember->PHP_Laravel = $request->PHP_Laravel;
        $teamMember->MySQL = $request->MySQL;
        $teamMember->On_Page_SEO = $request->On_Page_SEO;
        $teamMember->Off_Page_SEO = $request->Off_Page_SEO;
        $teamMember->Technical_SEO = $request->Technical_SEO;
        $teamMember->PPC = $request->PPC;
        $teamMember->Non_LifeInsurance = $request->Non_LifeInsurance;
        $teamMember->Content_Writer = $request->Content_Writer;
        $teamMember->Notes = $request->Notes;
        $teamMember->Social_Media = $request->Social_Media;
        $teamMember->Graphic_Designer = $request->Graphic_Designer;
    
        $teamMember->save();
    
        $payPeriod = Pay_Period::where('add_team_member_id', $id)->first();
    
        // if (!$payPeriod) {
        //     return back()->withErrors(['error' => 'Pay period not found.']);
        // }
    
        // $payPeriod->selectPeriod = $request->selectPeriod;
        // $payPeriod->From_Calendar = $request->From_Calendar;
        // $payPeriod->To_Calendar = $request->To_Calendar;
        // $payPeriod->Date = $request->Date;
        // $payPeriod->Login = $request->Login;
        // $payPeriod->Logout = $request->Logout;
        // $payPeriod->Total_Today = $request->Total_Today;
        // $payPeriod->Total_Pay_Period = $request->Total_Pay_Period;
        // $payPeriod->save();
    
        $rate = Rate::where('add_team_member_id', $id)->first();
    
        if (!$rate) {
            return back()->withErrors(['error' => 'Rate not found.']);
        }
    
        $rate->Hourly_Rate = $request->Hourly_Rate;
        $rate->Monthly_Rate = $request->Monthly_Rate;
        $rate->Annual_Rate = $request->Annual_Rate;
        $rate->Hourly_Over_Time_Rate = $request->Hourly_Over_Time_Rate;
        $rate->Minimum_Weekly_Hours = $request->Minimum_Weekly_Hours;
        $rate->Minimum_Monthly_Hours = $request->Minimum_Monthly_Hours;
    
        $rate->save();
    
        return back()->with('success', 'Team member updated successfully.');
    }


    public function TaskHistoryDone(){
        // Retrieve all team members with status 1
        $addTeamMembers = AddTeam_Member::where('status', 1)->get();
    
        // Retrieve all rates
        $Rate = Rate::all();
    
        // Retrieve all pay periods
        $Pay_Period = Pay_Period::all();
    
        // Initialize an empty array to store rates
        $rates = [];
    
        // Iterate over each team member to get their rates
        foreach ($addTeamMembers as $teamMember) {
            // Assuming each team member has a 'rate' relationship defined
            $rates[$teamMember->id] = $teamMember->rate;
        }
    
        // Pass team members, rates, and any other required data to the view
        return view('ali.TaskHistoryDone', compact('addTeamMembers', 'Rate', 'Pay_Period', 'rates'));
    }
    


}

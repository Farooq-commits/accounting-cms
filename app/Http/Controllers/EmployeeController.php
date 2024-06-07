<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\PaymentHistory;
use App\Models\FamilyInformation;
use App\Models\EducationHistory;
use App\Models\WorkHistory;
use App\Models\JobDetail;
use App\Models\EmployeeWork;
use App\Models\Notes;
// 
// ali work started 
use App\Models\Employee_two;
// ali work end
// 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $employee = Employee::all();
        return view('employee.index',compact('employee'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      //  $file = request()->file('file');
      //  $path= $file->store('images', ['disk' => 'public']);
        $employee = Employee::create([
            'name' =>$request->name,
            'dob' =>$request->dob,
            'tax_id' =>$request->tax_id,
            'dl_id' =>$request->dl_id,
            'phone' =>$request->phone,
            'email' =>$request->email,
            'address' =>$request->address,
            // 'file' =>  $path,
            'notes' =>$request->notes,

          ]);
          $employee->save();
          $JobDetail = JobDetail::create([
            'job_title' =>$request->job_title,
            'start_date' =>$request->start_date,
            'pay_type' =>$request->pay_type,
            'pay_amount' =>$request->pay_amount,
            'pay_frequency' =>$request->pay_frequency,
            'payment_method' =>$request->payment_method,
            'payment_reminder' =>$request->payment_reminder,
            'reporting_to' =>$request->reporting_to,
            'department' =>$request->department,
            'employee_id' => $employee->id,
          ]);
          $JobDetail->save();
          $PaymentHistory = PaymentHistory::create([
            'payment_date' =>$request->payment_date,
            'payment_amount' =>$request->payment_amount,
            'description' =>$request->description,
            'confirmation_num' =>$request->confirmation_num,
            'employee_id' => $employee->id,
          ]);
          $PaymentHistory->save();
          $WorkHistory = WorkHistory::create([
            'previous_company' =>$request->previous_company,
            'job_title' =>$request->job_title,
            'start_date' =>$request->start_date,
            'end_date' =>$request->end_date,
            'description' => $request->description,
            'employee_id' => $employee->id,

          ]);
          $WorkHistory->save();
          $EducationHistory = EducationHistory::create([
            'degree' =>$request->degree,
            'field_of_study' => $request->field_of_study,
            'year_of_completion' => $request->year_of_completion,
            'notes' =>$request->notes,
            'employee_id' => $employee->id,
          ]);
          $EducationHistory->save();
          $FamilyInformation = FamilyInformation::create([
            'name' => $request->name,
            'type_of_relation' =>$request->type_of_relation,
            'dob' =>$request->dob,
            'phone' =>$request->phone,
            'email' =>$request->email,
            'employee_id' => $employee->id,
          ]);
          $FamilyInformation->save();
          $WorkHistory = WorkHistory::create([
            'previous_company' =>$request->previous_company,
            'job_title' =>$request->job_title,
            'start_date' =>$request->start_date,
            'end_date' =>$request->end_date,
            'description' => $request->description,
            'employee_id' => $employee->id,

          ]);
          $WorkHistory->save();
      
        return redirect()->route('employee.index')->with('message','Employee Created successfully !!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data =Employee::find($id);
        $EmployeeWork = EmployeeWork::where('employee_id',$id)->get();

        $notes = Notes::where('employee_id', $id)
        ->orderBy('created_at', 'desc') // Order by created_at in descending order
        ->get();

        return view('employee.view',compact('data','EmployeeWork','notes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Employee::find($id);
        return view('employee.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // $file = request()->file('file');
        // $path = $file->store('images', ['disk' => 'public']);
        
        $employee = Employee::find($id)->update([
            'name'    =>$request->name,
            'dob'     =>$request->dob,
            'tax_id'  =>$request->tax_id,
            'dl_id'   =>$request->dl_id,
            'phone'   =>$request->phone,
            'email'   =>$request->email,
            'address' =>$request->address,
            // 'file'    => $path,
            'notes'   =>$request->notes,

          ]);
          $PaymentHistory = PaymentHistory::where('employee_id',$id)->update([
            'payment_date'   =>$request->payment_date,
            'payment_amount' =>$request->payment_amount,
            'description'     =>$request->description,
            'confirmation_num' =>$request->confirmation_num,
          ]);
          $FamilyInformation = FamilyInformation::where('employee_id',$id)->update([
            
            'name' => $request->name,
            'type_of_relation' =>$request->type_of_relation,
            'dob' =>$request->dob,
            'phone' =>$request->phone,
            'email' =>$request->email,

          ]);
          $EducationHistory = EducationHistory::where('employee_id',$id)->update([
            'degree' =>$request->degree,
            'field_of_study' => $request->field_of_study,
            'year_of_completion' => $request->year_of_completion,
            'notes' =>$request->notes,
          ]);
          $WorkHistory = WorkHistory::where('employee_id',$id)->update([
            'previous_company' =>$request->previous_company,
            'job_title' =>$request->job_title,
            'start_date' =>$request->start_date,
            'end_date' =>$request->end_date,
            'description' => $request->description,

          ]);
          $JobDetail = JobDetail::where('employee_id',$id)->update([
            'job_title' =>$request->job_title,
            'start_date' =>$request->start_date,
            'pay_type' =>$request->pay_type,
            'pay_amount' =>$request->pay_amount,
            'pay_frequency' =>$request->pay_frequency,
            'payment_method' =>$request->payment_method,
            'payment_reminder' =>$request->payment_reminder,
            'reporting_to' =>$request->reporting_to,
            'department' =>$request->department,
          ]);
        return redirect()->route('employee.index')->with('message','Employee Updated successfully !!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Employee::where('id', $id)->delete();
        // $data->delete();
        return redirect()->route('employee.index')->with('message','Employee Deleted successfully !!');
    }

    // ali work start
    public function Employee(){
      return view('ali.Employee');
  }

  public function EmployeeTwo(){
    $Employee_two = Employee_two::all();
    return view('ali.EmployeeTwo', [
        'Employee_two' => $Employee_two
    ]);
  }


  public function destroy_two($id){
    $employeeTwo = Employee_two::findOrFail($id);
    $employeeTwo->delete();
    return redirect()->back()->with('success', 'Employee record deleted successfully.');
  }
  
  
    // submit 
    public function EmployeeSubmit(Request $request){
      $validatedData = $request->validate([
        'employee_number' => 'required',
        'employee_name' => 'required',
        'hired_date' => 'required',
        'birthdate' => 'required',
        'religion' => 'required',
        'gender' => 'required',
        'cnic' => 'required',
        'father_husband' => 'required',
        'nationality' => 'required',
        'city' => 'required',
        'state' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'zipcode' => 'required',
        'address' => 'required',
        'POSCustomer' => 'required',
        'POSCashAccount' => 'required',
        'designation' => 'required',
        'department_name' => 'required',
        'employee_type' => 'required',
        'subsidiary' => 'required',
        'location_name' => 'required',
        'work_calendar' => 'required',
        'employee_machine_number' => 'required',
        'define_payroll' => 'required',
        'working_status' => 'required',
        'employee_grade' => 'required',
        'employee_job' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $image = $request->file('image'); 
        $imageName = time().'.'.$image->extension();
        $image->move(public_path('storage/images'), $imageName);
    } else {
        $imageName = '';
    }

    $employee = new Employee_two();
    $employee->employee_number = $request->input('employee_number');
    $employee->employee_name = $request->input('employee_name');
    $employee->hired_date = $request->input('hired_date');
    $employee->birthdate = $request->input('birthdate');
    $employee->religion = $request->input('religion');
    $employee->gender = $request->input('gender');
    $employee->cnic = $request->input('cnic');
    $employee->father_husband = $request->input('father_husband');
    $employee->nationality = $request->input('nationality');
    $employee->city = $request->input('city');
    $employee->state = $request->input('state');
    $employee->email = $request->input('email');
    $employee->phone = $request->input('phone');
    $employee->zipcode = $request->input('zipcode');
    $employee->address = $request->input('address');
    $employee->POSCustomer = $request->input('POSCustomer');
    $employee->POSCashAccount = $request->input('POSCashAccount');
    $employee->designation = $request->input('designation');
    $employee->department_name = $request->input('department_name');
    $employee->employee_type = $request->input('employee_type');
    $employee->subsidiary = $request->input('subsidiary');
    $employee->location_name = $request->input('location_name');
    $employee->work_calendar = $request->input('work_calendar');
    $employee->employee_machine_number = $request->input('employee_machine_number');
    $employee->define_payroll = $request->input('define_payroll');
    $employee->working_status = $request->input('working_status');
    $employee->employee_grade = $request->input('employee_grade');
    $employee->employee_job = $request->input('employee_job');
    $employee->image = $imageName;
    $employee->save();

    return back()->with('success', 'Employee data submitted successfully.');
    }
    // ali work end

}
<?php

// use controllers and models here
use App\Http\Controllers\QuotesVechileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommercialVehicle;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AddTeamMember;
use App\Http\Controllers\MasterPaySheet;
use App\Http\Controllers\InsuranceCutomer2;
use App\Http\Controllers\Employee_Freelancer_ContractorInfo;
use App\Http\Controllers\Income_Tax_ReturnController;
use App\Http\Controllers\payslip;
use App\Http\Controllers\PayRun;

// routes here

Route::get('Obamacare/1', [QuotesVechileController::class, 'obama1'])->name('obama1.create');
Route::get('Quote/CommercialVehicle/GarbageTruckRollOn/part/1', [CommercialVehicle::class, 'GarbageTruckRollOn'])->name('GarbageTruckRollOn.index');

// employee start
Route::get('HR/Employee', [EmployeeController::class, 'Employee'])->name('Employee.index');
Route::post('HR/Employee', [EmployeeController::class, 'EmployeeSubmit']);
Route::get('HR/EmployeeTwo', [EmployeeController::class, 'EmployeeTwo'])->name('Employee.index');
Route::delete('employee_two/{id}', [EmployeeController::class,'destroy_two'])->name('employee_two.destroy');
// employee end

// AddTeamMember 
Route::get('AddTeamMember/create', [AddTeamMember::class, 'AddTeamMember'])->name('AddTeamMember.index');
Route::post('AddTeamMember', [AddTeamMember::class, 'AddTeamMemberPost']);
Route::get('AddTeamMember/view', [AddTeamMember::class, 'AddTeamMemberView'])->name('AddTeamMemberView.index');
Route::get('ViewTeamMember/{id}', [AddTeamMember::class, 'ViewTeamMember']);
Route::delete('DeleteTeamMember/{id}', [AddTeamMember::class, 'DeleteTeamMember']);
Route::get('EditTeamMember/{id}', [AddTeamMember::class, 'EditTeamMember']);
Route::post('UpdateTeamMember/{id}', [AddTeamMember::class, 'UpdateTeamMember']);
// Master Pay Sheet
Route::get('MasterPaySheet', [MasterPaySheet::class, 'MasterPaySheet']);
// Task History Done
// Route::get('Task-History-done', [AddTeamMember::class, 'TaskHistoryDone'])->name('TaskHistoryDone');

// Aisha customer 2
Route::get('Insurance-cutomer2-View', [InsuranceCutomer2::class, 'InsuranceCutomer2View'])->name('InsuranceCutomer2View');
Route::get('Insurance-cutomer2', [InsuranceCutomer2::class, 'InsuranceCutomer2'])->name('InsuranceCutomer2');
Route::post('Insurance-cutomer2', [InsuranceCutomer2::class, 'InsuranceCutomer2Post'])->name('InsuranceCutomer2Post');
Route::get('Insurance-cutomer2-Search', [InsuranceCutomer2::class, 'InsuranceCutomer2Search'])->name('InsuranceCutomer2Search');


// Employee_Freelancer_ContractorInfo
Route::get('Employee/Freelancer/ContractorInfo', [Employee_Freelancer_ContractorInfo::class, 'index'])->name('Employee_Freelancer_ContractorInfo.index');
Route::post('Employee/Freelancer/ContractorInfo', [Employee_Freelancer_ContractorInfo::class, 'create'])->name('Employee_Freelancer_ContractorInfo.create');
Route::get('Employee/Freelancer/ContractorInfo/View', [Employee_Freelancer_ContractorInfo::class, 'show'])->name('Employee_Freelancer_ContractorInfo.show');
Route::get('Employee/Freelancer/ContractorInfo/Show/{id}', [Employee_Freelancer_ContractorInfo::class, 'View'])->name('Employee_Freelancer_ContractorInfo.show');
Route::delete('Delete/Employee_Freelancer_Contractor_Inf0/{id}', [Employee_Freelancer_ContractorInfo::class, 'delete'])->name('Employee_Freelancer_ContractorInfo.delete');
Route::get('Edit/Employee_Freelancer_Contractor_Inf0/{id}', [Employee_Freelancer_ContractorInfo::class, 'edit'])->name('Employee_Freelancer_ContractorInfo.edit');
Route::post('Update/Employee_Freelancer_Contractor_Inf0/{id}', [Employee_Freelancer_ContractorInfo::class, 'update'])->name('Employee_Freelancer_ContractorInfo.update');
// ViewEmployee_Freelancer_Contractor_Info

Route::get('Add/Employee_Freelancer_Contractor_Inf0/{id}', [Employee_Freelancer_ContractorInfo::class, 'AddEmployee_Freelancer_Contractor_Inf0'])->name('AddEmployee_Freelancer_Contractor_Inf0');

// Mail Send Start
Route::get('send-email/{email}', [Employee_Freelancer_ContractorInfo::class, 'sendWelcomeEmail'])->name('sendWelcomeEmail');
// Mail Send End

Route::get('Payslip-View/{id}', [payslip::class, 'payslip'])->name('payslip');

Route::get('Pay-Run/{id}', [PayRun::class, 'payRun'])->name('PayRun');
Route::get('Pay-Run2/{id}', [PayRun::class, 'payRun2'])->name('PayRun2');


Route::get('Income-Tax-Return/{id}', [Income_Tax_ReturnController::class, 'index']);



?>
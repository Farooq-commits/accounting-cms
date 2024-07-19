<!-- my routes  -->

<?php

use Illuminate\Support\Facades\Route;


// use controllers and models here
use App\Http\Controllers\ObamacareController;
use App\Http\Controllers\MedicareController;
use App\Http\Controllers\InsuranceController;
use App\Http\Controllers\TeamManageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ProjectManage;
use App\Http\Controllers\TimeSheetController;
use App\Http\Controllers\MemberPay;
use App\Http\Controllers\InsuranceCutomer2;
use App\Http\Controllers\TaxCalculatorController;
use App\Http\Controllers\PayRunController;
use App\Http\Controllers\TaxFormController;

use App\Http\Controllers\BioDataProposalform;
use App\Http\Controllers\NonMedicalProposal;
use App\Http\Controllers\GROUPHEALTHINSURANCE;
use App\Http\Controllers\ChamberController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\LeadInfoController;
use App\Http\Controllers\SettingsController;






// routes here
Route::get('Settings/email', [SettingsController::class, 'index'])->name('settings.index');
Route::post('Settings/email', [SettingsController::class, 'update'])->name('settings.update');


Route::get('Lead/Info', [LeadInfoController::class, 'create'])->name('Lead-info.create');
Route::post('Lead/Info', [LeadInfoController::class, 'store'])->name('Lead-info.store');
Route::get('Lead/Info/list', [LeadInfoController::class, 'index'])->name('Lead-info.index');
Route::delete('Lead/Info/{id}', [LeadInfoController::class, 'destroy'])->name('Lead-info.destroy');
Route::get('Lead/Info/{id}', [LeadInfoController::class, 'show'])->name('Lead-info.show');




Route::get('Employee/Benefits', [TaxFormController::class, 'Employee'])->name('Employee-Benefits.create');
Route::post('Employee/Benefits', [TaxFormController::class, 'EmployeeStore'])->name('Employee-Benefits.EmployeeStore');
Route::get('Employee/Benefits/list', [TaxFormController::class, 'EmployeeList'])->name('Employee-Benefits.EmployeeList');

Route::get('Accounting/Form', [TaxFormController::class, 'Accounting'])->name('Accounting-Form.create');
Route::post('Accounting/Form', [TaxFormController::class, 'AccountingStore'])->name('Accounting-Form.AccountingStore');
Route::get('Accounting/list', [TaxFormController::class, 'AccountingFormList'])->name('Accounting-Form.AccountingFormList');

Route::get('Business/Form', [TaxFormController::class, 'Business'])->name('Business.create');
Route::post('Business/Form', [TaxFormController::class, 'BusinessStore'])->name('Business.store');
Route::get('Business/list', [TaxFormController::class, 'BusinessList'])->name('Business.list');



Route::get('Website/Form', [TaxFormController::class, 'Website'])->name('Website-Form.create');
Route::post('Website/Form', [TaxFormController::class, 'WebsiteStore'])->name('Website-Form.WebsiteStore');
Route::get('Website/Form/List', [TaxFormController::class, 'WebsiteList'])->name('Website-Form.WebsiteList');


Route::get('Tax/Form', [TaxFormController::class, 'create'])->name('taxForm.create');
Route::post('Tax/Form/Store', [TaxFormController::class, 'taxFormStore'])->name('taxForm.store');
Route::get('Tax/Form/lists', [TaxFormController::class, 'indexTax'])->name('taxForm.indexTax');
Route::get('Tax/Form/{id}', [TaxFormController::class, 'taxDetail'])->name('taxForm.taxDetail');
Route::delete('Tax/Form/{id}', [TaxFormController::class, 'destroy'])->name('taxForm.destroy');





Route::get('Obamacare/first', [ObamacareController::class, 'obama1'])->name('obama1.create');
Route::get('Obamacare/income', [ObamacareController::class, 'obamaIncome'])->name('obamaIncome.create');
Route::get('Obamacare/additional', [ObamacareController::class, 'obamaAdditional'])->name('obamaAdditional.create');
Route::get('Obamacare/Agreements', [ObamacareController::class, 'obamaAgreements'])->name('obamaAgreements.create');


Route::get('medicare/first', [MedicareController::class, 'medicare1'])->name('medicare1.create');

Route::get('insurance/Brokerage', [InsuranceController::class, 'Brokerage'])->name('Brokerage.create');
Route::get('insurance/Life', [InsuranceController::class, 'Life'])->name('Life.create');
Route::get('insurance/FullApplication', [InsuranceController::class, 'FullApplication'])->name('FullApplication.create');
Route::get('insurance/FullApplication/2', [InsuranceController::class, 'FullApplication2'])->name('FullApplication2.create');
Route::get('insurance/Express', [InsuranceController::class, 'Express'])->name('Express.create');
Route::get('insurance/Accum', [InsuranceController::class, 'Accum'])->name('Accum.create');
Route::get('insurance/Accum_application', [InsuranceController::class, 'Accum_application'])->name('Accum_application.create');
Route::get('insurance/Children', [InsuranceController::class, 'Children'])->name('Children.create');
Route::get('insurance/Living', [InsuranceController::class, 'Living'])->name('Living.create');
Route::get('insurance/Icome', [InsuranceController::class, 'Icome'])->name('Icome.create');

Route::get('Team/Member', [TeamManageController::class, 'Member'])->name('Member.create');

Route::get('Seo/list', [SeoController::class, 'SeoIndex'])->name('SeoIndex.List');
Route::get('Seo/Website', [SeoController::class, 'Seo'])->name('Seo.create');
Route::post('Seo/Website', [SeoController::class, 'SeoStore'])->name('Seo.SeoStore');


Route::get('Quote/BioDataProposalform/BioData', [BioDataProposalform::class, 'BioData'])->name('BioData.index');
Route::get('NonMedicalProposal/NonMedical', [NonMedicalProposal::class, 'NonMedical'])->name('NonMedical.index');
Route::get('Group-Health-Insurance', [GROUPHEALTHINSURANCE::class, 'GROUPHEALTHINSURANCE'])->name('GROUPHEALTHINSURANCE.index');


Route::get('Project/Add', [ProjectManage::class, 'Add'])->name('Project.create');
Route::post('Project/Store', [ProjectManage::class, 'StoreProject'])->name('Project.store');
Route::delete('Project/Delete/{id}', [ProjectManage::class, 'ProjectDelete'])->name('Project.Delete');


Route::get('Project/Edit/{id}', [ProjectManage::class, 'EditProject'])->name('Project.edit');
Route::post('Project/Update/{id}', [ProjectManage::class, 'UpdateProject'])->name('Project.update');

Route::get('MemberError', function () {
    return view('MemberError');
})->name('MemberError');




Route::get('Project', [ProjectManage::class, 'Projects'])->name('Projects.show');
Route::get('Project/task/tracking', [ProjectManage::class, 'Tracking'])->name('Tracking.show');
Route::get('Project/page/{id}', [ProjectManage::class, 'ProjectsPage'])->name('ProjectsPage.show');

//* new management
Route::get('task/sheet/{id}', [ProjectManage::class, 'TaskSheet'])->name('TaskSheet.show');
Route::get('task/distribution/', [ProjectManage::class, 'Distribution'])->name('Distribution.show');
Route::get('task/sheet-history/{id}', [ProjectManage::class, 'TaskHistory'])->name('TaskHistory.show');
// task history done // Ali start
Route::get('task/history/', [ProjectManage::class, 'TaskHistorys'])->name('TaskHistorys');
// task history done // Ali end

Route::get('Task/View/{id}', [ProjectManage::class, 'TaskView'])->name('Task.View');


Route::get('Project/task/add/', [ProjectManage::class, 'Task'])->name('Task.create');
Route::post('Project/task/add/', [ProjectManage::class, 'TaskStore'])->name('Task.Store');
Route::get('Project/task/edit/{id}', [ProjectManage::class, 'TaskEdit'])->name('Task.Edit');
Route::post('Project/task/update/{id}', [ProjectManage::class, 'TaskUpdate'])->name('Task.Update');


Route::delete('Project/task/delete/{id}', [ProjectManage::class, 'TaskDelete'])->name('Task.Delete');
Route::get('get-task-details/{taskId}', [ProjectManage::class, 'TaskDetails'])->name('Task.Details');

Route::get('Team-Member/Time-Sheet/{id}', [TimeSheetController::class, 'TimeSheet'])->name('TimeSheet.Show');
Route::get('Team-Member/Time-Sheet2/{id}', [TimeSheetController::class, 'TimeSheet2'])->name('TimeSheet.Show2');

Route::get('Team-Member/Time-Sheet/Add/{id}', [TimeSheetController::class, 'TimeSheetAdd'])->name('TimeSheetAdd.Create');
Route::post('Team-Member/Time-Sheet/Store/{id}', [TimeSheetController::class, 'TimeSheetStore'])->name('TimeSheetStore.Create');
Route::delete('Team-Member/Time-Sheet/Delete/{id}', [TimeSheetController::class, 'TimeSheetDelete'])->name('TimeSheetAdd.Delete');
// ali Edit Update start
Route::get('Team-Member/Time-Sheet/Edit/{id}', [TimeSheetController::class, 'TimeSheetEdit'])->name('TimeSheet.Edit');
Route::get('Team-Member/Master-Time-Sheet', [TimeSheetController::class, 'MasterTimeSheet'])->name('MasterTimeSheet');
Route::post('Team-Member/Time-Sheet/Update/{id}', [TimeSheetController::class, 'TimeSheetUpdate'])->name('TimeSheet.Update');

// ali Edit Update end

Route::get('Team-Member/Pay-Sheet/{id}', [MemberPay::class, 'MembersPay'])->name('MemberPay.create');
Route::get('Team-Member/Pay-Sheet2/{id}', [MemberPay::class, 'MembersPay2'])->name('MemberPay.create2');

Route::get('Team-Member/Master-Pay', [MemberPay::class, 'MasterPay'])->name('MasterPay.create');
Route::post('/pay-run', [PayRunController::class, 'store'])->name('pay-run.store');
Route::delete('pay-Delete/{id}', [PayRunController::class, 'destroy'])->name('pay-run.destroy');


// customer 2  some routes in ali file
Route::get('Insurance/customer/search', [InsuranceCutomer2::class, 'Cutomer2Search'])->name('Cutomer2Search.show');
Route::post('Insurance/customer/search', [InsuranceCutomer2::class, 'Cutomer2SearchPost'])->name('Cutomer2Search.post');
Route::post('Insurance/customer/update/{id}', [InsuranceCutomer2::class, 'Cutomer2Update'])->name('Cutomer2.Update');
Route::get('Insurance/customer/update/{id}', [InsuranceCutomer2::class, 'Cutomer2Edit'])->name('Cutomer2.Edit');


Route::get('Insurance/customer/export/', [InsuranceCutomer2::class, 'export']);
Route::post('Insurance/customer/import/', [InsuranceCutomer2::class, 'import']);


Route::get('Income/Tax/Calculator', [TaxCalculatorController::class, 'index']);
Route::get('Income/Tax/Calculator/withholding', [TaxCalculatorController::class, 'withholding']);
Route::get('Income/Tax/Calculator/AOP-non', [TaxCalculatorController::class, 'AOPnon']);
Route::get('Income/Tax/Calculator/Commission', [TaxCalculatorController::class, 'commission']);
Route::get('Income/Tax/Calculator/Freelancers', [TaxCalculatorController::class, 'Freelancers']);
Route::get('Sales/Tax/Calculator/Provincial', [TaxCalculatorController::class, 'Provincial']);
Route::get('Sales/Tax/Calculator/Immovable', [TaxCalculatorController::class, 'Immovable']);
Route::get('Sales/Tax/Calculator/Luxury', [TaxCalculatorController::class, 'Luxury']);
Route::get('Sales/Tax/Calculator/Sukuk', [TaxCalculatorController::class, 'Sukuk']);
Route::get('Tax/Calculator/Profit', [TaxCalculatorController::class, 'Profit']);
Route::get('Tax/Calculator/Royalties', [TaxCalculatorController::class, 'Royalties']);
Route::get('Tax/Calculator/Capital', [TaxCalculatorController::class, 'Capital']);
Route::get('Tax/Calculator/GST', [TaxCalculatorController::class, 'GST']);
Route::get('Tax/Calculator/Prize', [TaxCalculatorController::class, 'Prize']);
Route::get('Tax/Calculator/Dividend', [TaxCalculatorController::class, 'Dividend']);
Route::get('Tax/Calculator/Services', [TaxCalculatorController::class, 'Services']);
Route::get('Tax/Calculator/Combine', [TaxCalculatorController::class, 'Combine']);

Route::get('Tax/FBR', [TaxCalculatorController::class, 'FBR']);
Route::post('Tax/FBR', [TaxCalculatorController::class, 'Transfer']);



// pak accountion code shift
Route::get('Freelancer/Registration', [FreelancerController::class, 'Registration'])->name('Registration.create');
Route::get('PSEB', [FreelancerController::class, 'PSEB'])->name('PSEB.create');
Route::get('PSEB/Company', [FreelancerController::class, 'PSEBCompany'])->name('PSEBCompany.create');

// chamber
Route::get('Chamber/Federal', [ChamberController::class, 'Federal'])->name('Federal.create');
Route::get('Chamber/Karachi', [ChamberController::class, 'Karachi'])->name('Karachi.create');
Route::get('Chamber/Lahore', [ChamberController::class, 'Lahore'])->name('Lahore.create');
Route::get('Chamber/Pishawar', [ChamberController::class, 'Pishawar'])->name('Pishawar.create');
Route::get('Chamber/Quetta', [ChamberController::class, 'Quetta'])->name('Quetta.create');
// chamber end





?>
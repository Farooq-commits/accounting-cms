<?php

namespace App\Http\Controllers;
use App\Models\FbrTax;
use App\Models\Asset;
use App\Models\FbrBank;
use App\Models\WebsiteForm;
use App\Models\EmployeeBenefit;
use App\Models\AccountingForm;
use App\Models\BusinessRegister;

use App\Mail\UserSubmitted;
use App\Mail\AlertToUs;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;


use Illuminate\Http\Request;

class TaxFormController extends Controller
{
    

    public function create(){
        return view('tax_forms.taxForm');
    }
    
    public function taxDetail($id){
        // $taxForm = FbrTax::findOrFail($id);
        $taxForm = FbrTax::with('fbrBank', 'assets', 'fbrLoans')->findOrFail($id);

        return view('tax_forms.taxDetailsShow',compact('taxForm'));
    }

    public function indexTax() {
        $taxForms = FbrTax::all();
        return view('tax_forms.taxIndex', compact('taxForms'));
    }

    public function destroy($id) {
        $taxForm = FbrTax::findOrFail($id);
        $taxForm->delete();
        return redirect()->route('taxForm.indexTax')->with('success', 'Record deleted successfully');
    }

    public function taxFormStore(Request $request)
    {
        // dd($request);
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'nullable|string|max:255',
            'cell_number' => 'nullable|string|max:255',
            'fbr_password' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'cnic' => 'nullable|string|max:255',
            'total_annual_salary' => 'nullable|numeric',
            'total_salary_tax_withheld' => 'nullable|numeric',
            'annual_pension_one_source' => 'nullable|numeric',
            'pension_another_source' => 'nullable|numeric',
            'pension_tax_withheld' => 'nullable|numeric',
            'total_annual_commissions_life' => 'nullable|numeric',
            'tax_withheld_life' => 'nullable|numeric',
            'total_annual_commissions_non_life' => 'nullable|numeric',
            'tax_withheld_non_life' => 'nullable|numeric',
            'total_annual_commissions_advertising' => 'nullable|numeric',
            'tax_withheld_advertising' => 'nullable|numeric',
            'total_annual_commissions_other' => 'nullable|numeric',
            'tax_withheld_other' => 'nullable|numeric',
            // 'freelancer_button' => 'nullable|boolean',
            'total_income_pakistan' => 'nullable|numeric',
            'total_foreign_income' => 'nullable|numeric',
            'agricultural_rental_income' => 'nullable|numeric',
            'tax_withheld_agricultural_rental' => 'nullable|numeric',
            'other_rental_income' => 'nullable|numeric',
            'tax_withheld_other_rental' => 'nullable|numeric',
            'bank_name' => 'nullable|string|max:255',
            'bank_address' => 'nullable|string|max:255',
            'iban' => 'nullable|string|max:255',
            'total_amount_profit_bank' => 'nullable|numeric',
            'tax_withheld_bank' => 'nullable|numeric',
            'another_bank_name' => 'nullable|string|max:255',
            'another_bank_address' => 'nullable|string|max:255',
            'another_iban' => 'nullable|string|max:255',
            'total_amount_profit_another_bank' => 'nullable|numeric',
            'tax_withheld_another_bank' => 'nullable|numeric',
            'total_amount_dividend' => 'nullable|numeric',
            'tax_withheld_dividend' => 'nullable|numeric',
            'type_of_asset_sold' => 'nullable|string|max:255',
            'date_of_purchase' => 'nullable|date',
            'date_of_sale' => 'nullable|date',
            'amount_of_profit' => 'nullable|numeric',
            'amount_of_loss' => 'nullable|numeric',
            'tax_withheld_asset_sale' => 'nullable|numeric',
            'name_of_bond' => 'nullable|string|max:255',
            'total_amount_profit_bonds' => 'nullable|numeric',
            'tax_withheld_bonds' => 'nullable|numeric',
            'beginning_value' => 'nullable|numeric',
            'beginning_balance' => 'nullable|numeric',
            'end_balance' => 'nullable|numeric',
            'funds_received_abroad' => 'nullable|numeric',
            // Validation rules for the asset arrays
            'asset_type' => 'nullable|array',
            'purchase_date' => 'nullable|array',
            'asset_value' => 'nullable|array',
            'asset_type.*' => 'nullable|string',
            'purchase_date.*' => 'nullable|date',
            'asset_value.*' => 'nullable|numeric',
            'taxFiler' => 'nullable|string|max:255',
            'passAsk' => 'nullable|string|max:255',

            'type' => 'nullable|string|max:255',
            'form' => 'nullable|string',
            'measurement_unit' => 'nullable|string',
            'total_area' => 'nullable|numeric',
            'unit_no' => 'nullable|integer',
            'complex_street' => 'nullable|string',
            'area_locality' => 'nullable|string',
            'city' => 'nullable|string',
            'district' => 'nullable|string',
            'capacity' => 'nullable|string',
            'share_percentage' => 'nullable|numeric',
            'TextYear' => 'nullable|string',

            



        ]);

        // Create a new instance of your model and fill it with validated data
        $model = new FbrTax($validatedData);
        $model->save();
        $validatedData['id'] = $model->id;

        // Send the email to the user's email
        // Send the email to the indus's email
        $recipients = ['email@indus-bpo.com', 'notforhome55@gmail.com', 'indusbpo2024@gmail.com'];
 
        $newTaskAlertEnabled = Setting::where('name', 'tax_lead_admin_alert')->value('enabled');
        $newTaskAlertEnabled2 = Setting::where('name', 'tax_lead_customer_alert')->value('enabled');

        if ($newTaskAlertEnabled2) {
            // Send email notification
            Mail::to($validatedData['email'])->send(new UserSubmitted($validatedData));
        }

        if ($newTaskAlertEnabled) {
            // Send email notification
            Mail::to($recipients)->send(new AlertToUs($validatedData));
        }
        

        // Store the assets data
        $assetTypes = $request->input('asset_type', []);
        $purchaseDates = $request->input('purchase_date', []);
        $assetValues = $request->input('asset_value', []);

        for ($i = 0; $i < count($assetValues); $i++) {
            if (!empty($assetValues[$i])) {
                Asset::create([
                    'fbr_tax_id' => $model->id,
                    'asset_value' => $assetValues[$i],
                    'purchase_date' => $purchaseDates[$i] ?? null,
                    'asset_type' => $assetTypes[$i] ?? null,
                    'timeLine' => 'Bought this Tax Year',
                ]);
            }
        }

        $data = FbrTax::find($model->id);
        $data2 = $request->all();
        return view('tax_forms.TaxForm2', compact('data','data2')); // Replace with your desired route
    }

    

    
    public function Employee(){
        return view('tax_forms.employee');
    }
    
    public function EmployeeList(){
        $data = EmployeeBenefit::all();
        return view('tax_forms.employeeIndex',compact('data'));
    }
    
  
    public function EmployeeStore(Request $request)
    {
        // dd($request);
        $request->validate([
            'your_name' => 'required|string|max:255',
            'your_email' => 'required|email|max:255',
            'your_phone' => 'nullable|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'business_phone' => 'nullable|string|max:255',
            'your_position' => 'nullable|string|max:255',
            'business_activity' => 'nullable|string|max:255',
            'website_address' => 'nullable|string|max:255',
            'business_email' => 'nullable|email|max:255',
            'business_address' => 'nullable|string|max:255',
            'annual_turnover' => 'nullable|string|max:255',
            'number_of_employees' => 'nullable|integer',
            'life_health_coverage' => 'nullable|string|max:3',
            'retirement_pension_plans' => 'nullable|string|max:3',
            'provident_fund_gratuity' => 'nullable|string|max:3',
            'eobi_management' => 'nullable|string|max:3',
            'payroll_management' => 'nullable|string|max:3',
            'sales_tax_assistance' => 'nullable|string|max:3',
            'accounting_assistance' => 'nullable|string|max:3',
            'business_logo' => 'nullable|string|max:3',
            'insurance_assistance' => 'nullable|string|max:3',
            'business_email_professional' => 'nullable|string|max:3',
            'website_need' => 'nullable|string|max:3',
            'social_media_pages' => 'nullable|string|max:3',
            'digital_marketing_assistance' => 'nullable|string|max:3',
        ]);

        EmployeeBenefit::create($request->all());

        return redirect()->route('Employee-Benefits.create')->with('message', 'Employee Benefit information saved successfully.');
    }
    
    public function Accounting(){
        return view('tax_forms.Accounting');
    }

        public function AccountingFormList()
    {
        $data = AccountingForm::all();
        return view('tax_forms.accountList', compact('data'));
    }
    
    public function AccountingStore(Request $request){
        // dd($request);
         // Validate the incoming request data
        $request->validate([
            'your_name' => 'required|string|max:255',
            'your_email' => 'required|string|email|max:255',
            'your_phone' => 'nullable|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'business_phone' => 'nullable|string|max:255',
            'your_position' => 'nullable|string|max:255',
            'business_activity' => 'nullable|string|max:255',
            'website_address' => 'nullable|string|max:255',
            'business_email' => 'nullable|string|max:255',
            'business_address' => 'nullable|string|max:255',
            'annual_turnover' => 'nullable|string|max:255',
            'number_of_employees' => 'nullable|integer',
            'number_of_invoices' => 'nullable|integer',
            'number_of_receipts' => 'nullable|integer',
            'estimated_transactions' => 'nullable|integer',
            'accounting_system' => 'nullable|string|max:255',
            'accounting_system_type' => 'nullable|string|max:255',
            'payroll_management' => 'nullable|string|max:255',
            'sales_tax' => 'nullable|string|max:255',
            'employee_benefits' => 'nullable|string|max:255',
            'business_logo' => 'nullable|string|max:255',
            'insurance' => 'nullable|string|max:255',
            'professional_business_email' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'social_media' => 'nullable|string|max:255',
            'digital_marketing' => 'nullable|string|max:255',
        ]);

        AccountingForm::create($request->all());

        return redirect()->route('Accounting-Form.create')->with('message', 'Form submitted successfully.');
    }

    
    public function Website(){
        return view('tax_forms.Website');
    }
    
    public function WebsiteList(){
        $data = WebsiteForm::all();
        return view('tax_forms.websiteIndex',compact('data'));
    }
    
    public function WebsiteStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'your_name' => 'required|string|max:255',
            'your_email' => 'required|string|email|max:255',
            'your_phone' => 'nullable|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'business_phone' => 'nullable|string|max:255',
            'your_position' => 'nullable|string|max:255',
            'business_activity' => 'nullable|string|max:255',
            'domain' => 'nullable|string|max:255',
            'domain_name' => 'nullable|string|max:255',
            'hosting' => 'nullable|string|max:255',
            'business_email' => 'nullable|string|max:255',
            'business_logo' => 'nullable|string|max:255',
            'number_website_pages' => 'nullable|integer',
            'own_content' => 'nullable|string|max:255',
            'chat_bot' => 'nullable|string|max:255',
            'social_media_pages' => 'nullable|string|max:255',
            'number_of_platforms' => 'nullable|integer',
            'number_of_posts_per_month' => 'nullable|integer',
            'number_of_blogs_per_month' => 'nullable|integer',
            'paid_ads' => 'nullable|string|max:255',
            'monthly_ad_budget' => 'nullable|integer',
            'google_ads' => 'nullable|string|max:255',
            'facebook_ads' => 'nullable|string|max:255',
            'instagram_ads' => 'nullable|string|max:255',
            'linkedin_ads' => 'nullable|string|max:255',
            'competitor_1' => 'nullable|string|max:255',
            'competitor_2' => 'nullable|string|max:255',
            'competitor_3' => 'nullable|string|max:255',
            'competitor_4' => 'nullable|string|max:255',
            'competitor_5' => 'nullable|string|max:255',
        ]);

        // Create a new WebsiteForm entry
        WebsiteForm::create($validatedData);

        // Redirect to the view with a success message
        return redirect()->route('Website-Form.create')->with('message', 'Website form data has been successfully saved.');
    }


    
    public function Business(){
        return view('tax_forms.buisnessForm');
    }
    
    public function BusinessList(){
        $data = BusinessRegister::all();
        return view('tax_forms.businessList',compact('data'));
    }
    
    public function BusinessStore(Request $request){
        // dd($request);
         // Validation
         $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'cell_number' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'type_of_business' => 'nullable|string|max:255',
            'start_up_capital' => 'nullable|integer',
            'name_1' => 'nullable|string|max:255',
            'name_2' => 'nullable|string|max:255',
            'name_3' => 'nullable|string|max:255',
            'business_cell_number' => 'nullable|string|max:20',
            'service_provider' => 'nullable|string|max:255',
            'service_provider2' => 'nullable|string|max:255',
            'business_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'is_office_address' => 'nullable|string|max:255',
            'partner_name_cnic' => 'nullable|string|max:255',
            'partner_cnic' => 'nullable|string|max:20',
            'partner_phone' => 'nullable|string|max:20',
            'partner_service_provider' => 'nullable|string|max:255',
            'partner_ownership_percent' => 'nullable|string|max:255',
            'partner_number_on_cnic' => 'nullable|string|max:255',
            'partner_address' => 'nullable|string|max:255',
            'partner_address_line2' => 'nullable|string|max:255',
            'partner_city' => 'nullable|string|max:255',
            'partner_province' => 'nullable|string|max:255',
            'partner_postal_code' => 'nullable|string|max:20',
        ]);

        // Store the validated data
        BusinessRegister::create($validatedData);

        return redirect()->route('Business.create')->with('message', 'Business Register data saved successfully.');
    }

}

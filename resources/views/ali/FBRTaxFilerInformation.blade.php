@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">FBR Tax Filer Information</h4>
             {{-- <p class="card-description">Business </p> --}}


<div class="row">

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Are you filing income tax for the first time?</label>
            <div class="col-sm-6">
                <select class="form-control" name="first_time_tax_filing">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Password -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Password</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="password" />
        </div>
    </div>
</div>

<!-- 4 Digit Pin -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">4 Digit Pin</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="four_digit_pin" />
        </div>
    </div>
</div>

<!-- I forgot -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">I forgot (additional fees may apply if forgotten)</label>
        <div class="col-sm-6">
            <input type="checkbox" class="form-check-input" name="forgot_additional_fees" />
        </div>
    </div>
</div>

<!-- Do you have NTN (National Tax Number)? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Do you have NTN (National Tax Number)?</label>
        <div class="col-sm-6">
            <select class="form-control" name="have_ntn">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
    </div>
</div>

<!-- Final NTN number -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Final NTN number</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_ntn_number" />
        </div>
    </div>
</div>


<!-- Prefix -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Prefix</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="prefix" />
        </div>
    </div>
</div>

<!-- First Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">First Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="first_name" />
        </div>
    </div>
</div>

<!-- Middle Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Middle Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="middle_name" />
        </div>
    </div>
</div>

<!-- Last Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Last Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="last_name" />
        </div>
    </div>
</div>

<!-- Date of Birth -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Date of Birth</label>
        <div class="col-sm-6">
            <input type="date" class="form-control" name="date_of_birth" />
        </div>
    </div>
</div>

<!-- Are you a citizen of Pakistan? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Are you a citizen of Pakistan?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="citizen_of_pakistan" />
        </div>
    </div>
</div>

<!-- Are you a resident of Pakistan? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Are you a resident of Pakistan?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="resident_of_pakistan" />
        </div>
    </div>
</div>

<!-- Profession -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profession</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="profession" />
        </div>
    </div>
</div>

<!-- CNIC -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">CNIC</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="cnic" />
        </div>
    </div>
</div>

<!-- Email -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Email</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="email" />
        </div>
    </div>
</div>

<!-- Mobile Phone -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Mobile Phone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="mobile_phone" />
        </div>
    </div>
</div>

<!-- Mobile Phone Service Provider -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Mobile Phone Service Provider</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="mobile_phone_service_provider" />
        </div>
    </div>
</div>


    <br><br>
    <h4 class="card-title">FBR Tax Filer Income Information</h4>
    <p class="card-description">Salary</p>


    <!-- Total salary from all employers -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total salary from all employers</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_salary" />
        </div>
    </div>
</div>

<!-- Total of all taxes deducted by your Employer(s) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total of all taxes deducted by your Employer(s)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_taxes_deducted" />
        </div>
    </div>
</div>

<!-- Total of insurance paid through your employer -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total of insurance paid through your employer</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_insurance_paid" />
        </div>
    </div>
</div>

<!-- Amount Employer(s) paid you back on money you have spent on behalf of Employer(s) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount Employer(s) paid you back on money you have spent on behalf of Employer(s)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="amount_paid_back" />
        </div>
    </div>
</div>

<!-- Transportation Expense paid by the Employer(s) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Transportation Expense paid by the Employer(s)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="transportation_expense" />
        </div>
    </div>
</div>

<!-- Housing Allowance paid to you by your employer -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Housing Allowance paid to you by your employer</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="housing_allowance" />
        </div>
    </div>
</div>

<!-- Retirement, Pension or Gratuity your Employer(s) deducted from your salary -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Retirement, Pension or Gratuity your Employer(s) deducted from your salary</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="retirement_deduction" />
        </div>
    </div>
</div>

<!-- Education or Tuition expense Employer(s) deducted from your salary -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Education or Tuiton expense Employer(s) deducted from your salary</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="education_expense_deduction" />
        </div>
    </div>
</div>


<p class="card-description">Commissions</p>

<!-- Service and Consultancy Commissions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Service and Consultancy Commissions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="service_and_consultancy_commissions" />
        </div>
    </div>
</div>

<!-- Life Insurance Commissions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Life Insurance Commissions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="life_insurance_commissions" />
        </div>
    </div>
</div>

<!-- Non-Life Insurance/Real Estate/Travel Agent/Other Commissions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Non-Life Insurance/Real Estate/Travel Agent/Other Commissions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_commissions" />
        </div>
    </div>
</div>

<!-- Taxes Deducted -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Taxes Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="taxes_deducted" />
        </div>
    </div>
</div>

<!-- Expense incurred to earn commissions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Expense incurred to earn commissions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="commissions_expense" />
        </div>
    </div>
</div>


<p class="card-description">Property Rent or Sale</p>

<!-- Rent Received -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rent Received</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="rent_received" />
        </div>
    </div>
</div>

<!-- Expense incurred to earn rent -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Expense incurred to earn rent</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="rent_earning_expense" />
        </div>
    </div>
</div>

<!-- Taxes deducted if any -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Taxes deducted if any</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="rent_taxes_deducted" />
        </div>
    </div>
</div>

<!-- Address of property -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Address of property</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_address" />
        </div>
    </div>
</div>

<!-- Amount the property was bought for -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount the property was bought for</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_purchase_amount" />
        </div>
    </div>
</div>

<!-- Month and Year the property was bought -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Month and Year the property was bought</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_purchase_date" />
        </div>
    </div>
</div>

<!-- Date of Sale -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Date of Sale</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_sale_date" />
        </div>
    </div>
</div>

<!-- Amount of Sale -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount of Sale</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_sale_amount" />
        </div>
    </div>
</div>


<p class="card-description">Agriculture</p>

<!-- Income from Agriculture -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income from Agriculture</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_income" />
        </div>
    </div>
</div>


<p class="card-description">Commissions</p>

<!-- Total income from freelancing -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total income from freelancing</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="freelancing_income" />
        </div>
    </div>
</div>

<!-- Total income from foreign country for IT related services -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total income from foreign country for IT related services</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_it_income" />
        </div>
    </div>
</div>

<!-- Sales Tax Rate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sales Tax Rate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="sales_tax_rate" />
        </div>
    </div>
</div>

<!-- Did you register with the PSEB in the last 3 years as an IT start up? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Did you register with the PSEB in the last 3 years as an IT start up?</label>
        <div class="col-sm-6">
            <input type="button" class="form-control" name="pseb_registration" />
        </div>
    </div>
</div>

<!-- Total income from foreign country NOT IT related -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total income from foreign country NOT IT related</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_non_it_income" />
        </div>
    </div>
</div>

<!-- Total of taxes withheld by your Client(s) on your freelancing -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total of taxes withheld by your Client(s) on your freelancing</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="taxes_withheld_freelancing" />
        </div>
    </div>
</div>

<!-- Total Expenses incurred from freelancing -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Expenses incurred from freelancing</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="freelancing_expenses" />
        </div>
    </div>
</div>


<p class="card-description">Professional/Service</p>

<!-- What type of Professional are you? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">What type of Professional are you?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="professional_type" />
        </div>
    </div>
</div>

<!-- Total income you received from your professional services -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total income you received from your professional services</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="professional_income" />
        </div>
    </div>
</div>

<!-- Total of taxes withheld for your professional services -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total of taxes withheld for your professional services</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="professional_taxes_withheld" />
        </div>
    </div>
</div>

<!-- Sales Tax Rate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sales Tax Rate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="professional_sales_tax_rate" />
        </div>
    </div>
</div>

<!-- Total Expenses incurred to earn Professional Services income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Expenses incurred to earn Professional Services income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="professional_expenses" />
        </div>
    </div>
</div>


<p class="card-description">Income from Securities</p>

<!-- Profit on bond deposits -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on bond deposits</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bond_profit" />
        </div>
    </div>
</div>

<!-- Bank Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Bank Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bank_name" />
        </div>
    </div>
</div>

<!-- Account # -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Account #</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="account_number" />
        </div>
    </div>
</div>

<!-- Profit Amount -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="profit_amount" />
        </div>
    </div>
</div>

<!-- Tax Deducted -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_deducted" />
        </div>
    </div>
</div>

<!-- Type of Govt. Scheme -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Govt. Scheme</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="govt_scheme_type" />
        </div>
    </div>
</div>

<!-- Profit Amount for Govt. Scheme -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit Amount for Govt. Scheme</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="govt_scheme_profit" />
        </div>
    </div>
</div>

<!-- Tax Deducted for Govt. Scheme -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="govt_scheme_tax_deducted" />
        </div>
    </div>
</div>

<!-- Behbood income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Behbood income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="behbood_income" />
        </div>
    </div>
</div>

<!-- Pensioner Benefits -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Pensioner Benefits</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="pensioner_benefits" />
        </div>
    </div>
</div>

<!-- Your Pensioner Income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Your Pensioner Income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="your_pensioner_income" />
        </div>
    </div>
</div>

<!-- Withdrawal from Pension Fund -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Withdrawal from Pension Fund</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="pension_fund_withdrawal" />
        </div>
    </div>
</div>

<!-- Withdrawal from the Principal amount of Pension fund -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Withdrawal from the Principal amount of Pension fund</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="principal_withdrawal" />
        </div>
    </div>
</div>


<p class="card-description">Dividend/Capital Gain</p>

<!-- Total Dividends you've received from Power Companies -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Dividends you've received from Power Companies</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="power_companies_dividends" />
        </div>
    </div>
</div>

<!-- Dividends received from stock of other companies -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividends received from stock of other companies</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_companies_dividends" />
        </div>
    </div>
</div>

<!-- Dividends received from a non-tax payable company -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividends received from a non-tax payable company</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="nontax_payable_dividends" />
        </div>
    </div>
</div>

<!-- Total Tax deducted for dividends -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Tax deducted for dividends</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="dividends_tax_deducted" />
        </div>
    </div>
</div>

<!-- Capital Gain from shares and Mutual Funds -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gain from shares and Mutual Funds</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gain_shares_mutual_funds" />
        </div>
    </div>
</div>

<!-- Cost of shares of Mutual Funds on June 30, 2023 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cost of shares of Mutual Funds on June 30, 2023</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="mutual_funds_cost_june30" />
        </div>
    </div>
</div>

<!-- Net Capital Gain -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Net Capital Gain</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="net_capital_gain" />
        </div>
    </div>
</div>

<!-- Capital Gain Tax -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gain Tax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gain_tax" />
        </div>
    </div>
</div>

<!-- Tax Deducted for Capital Gain -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted for Capital Gain</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gain_tax_deducted" />
        </div>
    </div>
</div>



    <!-- Self Employed, Sole Proprietor, and Partnership -->
<p class="card-description">Self Employed, Sole Proprietor, and Partnership</p>

<!-- Name of Business/Partnership/AOP -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Name of Business/Partnership/AOP</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_name" />
        </div>
    </div>
</div>

<!-- If partnership, list all partner(s) and their percentage of ownership -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">If partnership, list all partner(s) and their percentage of ownership</label>
        <div class="col-sm-6">
            <!-- Add fields dynamically based on the number of partners -->
            <!-- For each partner, create a row with Name and Percentage fields -->
            <div class="partner-row">
                <input type="text" class="form-control" name="partner_name[]" placeholder="Name" />
                <input type="text" class="form-control" name="partner_percentage[]" placeholder="Percentage" />
            </div>
            <!-- Add more rows dynamically as needed -->
            <button type="button" class="add-partner-row">Add Partner</button>
        </div>
    </div>
</div>

<!-- Additional information will be requested for Self Employed, Sole Proprietor, and Partnership -->

<!-- Trader/Shop, Dealers, Wholesalers/Suppliers, Manufacturers -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Trader/Shop, Dealers, Wholesalers/Suppliers, Manufacturers</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_type" />
        </div>
    </div>
</div>

<!-- Total Sales / Revenues as per the balance sheet -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Sales / Revenues as per the balance sheet</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_sales" />
        </div>
    </div>
</div>

<!-- Total Expenses as per the balance sheet -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Expenses as per the balance sheet</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_expenses" />
        </div>
    </div>
</div>

<!-- Total Tax deducted from payments received -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Tax deducted from payments received</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_deducted" />
        </div>
    </div>
</div>

<!-- Sales Tax Rate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sales Tax Rate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="sales_tax_rate" />
        </div>
    </div>
</div>

<!-- Importers Please enter total value of imports -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Importers Please enter total value of imports</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_import_value" />
        </div>
    </div>
</div>

<!-- Exporters please enter total value of exports -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Exporters please enter total value of exports</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_export_value" />
        </div>
    </div>
</div>

<!-- Total Assets as per balance sheet -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Assets as per balance sheet</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_assets" />
        </div>
    </div>
</div>

<!-- Total Liabilities as per balance sheet -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Liabilities as per balance sheet</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_liabilities" />
        </div>
    </div>
</div>


<!-- Additional Income -->
<p class="card-description">Additional Income</p>

<!-- Amount of gift received -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount of gift received</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="gift_received_amount" />
        </div>
    </div>
</div>

<!-- Remittance received as income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Remittance received as income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="remittance_received_income" />
        </div>
    </div>
</div>

<!-- Inheritance -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Inheritance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="inheritance_amount" />
        </div>
    </div>
</div>

<!-- Profit on the sale of assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on the sale of assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="profit_on_sale_of_assets" />
        </div>
    </div>
</div>

<!-- Directors Compensation -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Directors Compensation</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="directors_compensation" />
        </div>
    </div>
</div>


       <!-- FBR Tax Filer Rebate Information -->
<div class="col-md-12">
    <h4 class="card-title">FBR Tax Filer Rebate Information</h4>
</div>

<!-- Investment in Mutual Funds -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Did you make an investment in mutual funds for the selected tax year?</label>
        <div class="col-sm-4">
            <input type="checkbox" class="form-check-input" name="tax_year_investment_mutual_funds" />
        </div>
    </div>
</div>

<!-- Investment in Insurance -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Did you make an investment in insurance for the selected tax year?</label>
        <div class="col-sm-4">
            <input type="checkbox" class="form-check-input" name="tax_year_investment_insurance" />
        </div>
    </div>
</div>

<!-- Donation to Charitable Organization -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Did you donate any amount to a charitable organization for the selected tax year?</label>
        <div class="col-sm-4">
            <input type="checkbox" class="form-check-input" name="tax_year_donation_charitable_organization" />
        </div>
    </div>
</div>


    <!-- Tax Credits -->
<div class="col-md-12">
    <h4 class="card-title">Tax Credits</h4>
</div>

<!-- Donations to Approved Charity Institutions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Total of all donations given through crossed cheque to any approved charity institutions?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_donations" />
        </div>
    </div>
</div>

<!-- Investments in Shares, Mutual Funds, or Life Insurance Premium -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Total of all investment(s) in shares (under IPO scheme), mutual funds, or life insurance premium?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_investments" />
        </div>
    </div>
</div>

<!-- Investments in Approved Pension Funds -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Total of any investment in approved pension funds?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_pension_funds" />
        </div>
    </div>
</div>

<!-- Interest/Rent on House Loan -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Total of any interest/rent on house loan?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_interest_on_house_loan" />
        </div>
    </div>
</div>

<!-- Health Insurance Premium -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">Total of health insurance premium?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_health_insurance_premium" />
        </div>
    </div>
</div>

<!-- Tuition Fees for Children's Education -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">All tuition fee(s) for your children's education?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_tuition_fees" />
        </div>
    </div>
</div>

<!-- Number of Children -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">How many children do you have?</label>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="tax_credits_number_of_children" />
        </div>
    </div>
</div>


    <!-- FBR Tax Filer Deduction Information -->
<div class="col-md-12">
    <h4 class="card-title">FBR Tax Filer Deduction Information</h4>
</div>

<!-- Claim Adjustment for Taxes Paid or Withheld -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-8 col-form-label">For the selected tax year, do you need to claim adjustment for taxes paid or withheld on different transactions like banking transactions, vehicle registration, electricity, or mobile phone bills, etc.?</label>
        <div class="col-sm-4">
            <button type="button" class="btn btn-primary">Yes</button>
            <button type="button" class="btn btn-secondary">No</button>
        </div>
    </div>
</div>

<!-- Vehicle Deduction Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Vehicle</h5>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">What kind of tax?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_tax_kind" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Registration Type</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_registration_type" />
        </div>
    </div>
</div>

<!-- Type of Car -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Car</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_type_of_car" />
        </div>
    </div>
</div>

<!-- Registration Number -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Registration Number</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_registration_number" />
        </div>
    </div>
</div>

<!-- Tax Deducted for Vehicle -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_tax_deducted" />
        </div>
    </div>
</div>
<!-- Add more fields if necessary -->

<!-- Utilities Deduction Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Utilities</h5>
</div>

<!-- Type of Utility Services -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Utility Services</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="utilities_type_of_services" />
        </div>
    </div>
</div>

<!-- Add more fields for utilities deduction if necessary -->

<!-- Other Deduction Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other</h5>
</div>

<!-- Tax paid at the time of purchase for property transaction -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax paid at the time of purchase for property transaction</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_tax_purchase_property" />
        </div>
    </div>
</div>

<!-- Tax paid at the time of sale for property transaction -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax paid at the time of sale for property transaction</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_tax_sale_property" />
        </div>
    </div>
</div>

<!-- Tax paid on educational institution fees -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax paid on educational institution fees</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_tax_education_fees" />
        </div>
    </div>
</div>

<!-- Add more fields for other deduction if necessary -->


        <!-- FBR Tax Filer Wealth Statement Information -->
<div class="col-md-12">
    <h4 class="card-title">FBR Tax Filer Wealth Statement Information</h4>
    <p class="card-description">Closing balance of your wealth as mentioned in the wealth statement for the previous tax year. If you are filing the tax return for the first time, then enter an estimated amount:</p>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Closing balance of wealth</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="wealth_closing_balance" />
            </div>
        </div>
    </div>
</div>

<!-- Subsection: Assets -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-12 col-form-label">Assets that you owned as of the end of the selected tax year (select all that apply)</label>
        <!-- If BOX checkmarked, these sub boxes should appear under the box -->
       

  <!-- Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Property</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_type" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_address" />
        </div>
    </div>
</div>
<!-- Add more fields for Property if necessary -->


 <!-- Vehicle -->
<div class="col-md-12">
    <h5 class="card-subtitle">Vehicle</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Car</label>
        <div class="col-sm-6">
            <select class="form-control" name="vehicle_type">
                <!-- Options for type of car -->
            </select>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Registration No.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_registration_no" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cost</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_cost" />
        </div>
    </div>
</div>
<!-- Add more fields for Vehicle if necessary -->


    <!-- Bank Account -->
<div class="col-md-12">
    <h5 class="card-subtitle">Bank Account</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Bank Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bank_name" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Account No.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="account_no" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Balance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="balance" />
        </div>
    </div>
</div>
<!-- Add more fields for Bank Account if necessary -->


<!-- Insurance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Insurance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Company Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="insurance_company_name" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description/Type of Policy/Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="insurance_description" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Policy No.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="insurance_policy_no" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Insurance Premium Paid yearly</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="insurance_premium_paid" />
        </div>
    </div>
</div>
<!-- Add more fields for Insurance if necessary -->



    <!-- Possessions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Possessions</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Possessions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="possession_type" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="possession_description" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Asset Cost</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="possession_asset_cost" />
        </div>
    </div>
</div>

<!-- Add more fields for Possessions if necessary -->


<!-- Foreign Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Foreign Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_asset_description" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Value at Cost</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_asset_value" />
        </div>
    </div>
</div>

<!-- Add more fields for Foreign Assets if necessary -->


<!-- Cash -->
<div class="col-md-12">
    <h5 class="card-subtitle">Cash</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cash Balance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="cash_balance" />
        </div>
    </div>
</div>

<!-- Add more fields for Cash if necessary -->


    <!-- Advance Debt -->
<div class="col-md-12">
    <h5 class="card-subtitle">Advance Debt</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="advance_debt_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="advance_debt_amount" />
        </div>
    </div>
</div>

<!-- Security Deposit -->
<div class="col-md-12">
    <h5 class="card-subtitle">Security Deposit</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="security_deposit_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="security_deposit_amount" />
        </div>
    </div>
</div>

<!-- Prepayment -->
<div class="col-md-12">
    <h5 class="card-subtitle">Prepayment</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="prepayment_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="prepayment_amount" />
        </div>
    </div>
</div>

<!-- Receivable -->
<div class="col-md-12">
    <h5 class="card-subtitle">Receivable</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receivable_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receivable_amount" />
        </div>
    </div>
</div>

<!-- Employee Contribution to Provident Fund -->
<div class="col-md-12">
    <h5 class="card-subtitle">Employee Contribution to Provident Fund</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="employee_contribution_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="employee_contribution_amount" />
        </div>
    </div>
</div>

<!-- Assets in Other Name -->
<div class="col-md-12">
    <h5 class="card-subtitle">Assets in Other Name</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="assets_in_other_name_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="assets_in_other_name_amount" />
        </div>
    </div>
</div>

<!-- Other Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_assets_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_assets_amount" />
        </div>
    </div>
</div>



<!-- Bank Loan -->
<div class="col-md-12">
    <h5 class="card-subtitle">Bank Loan</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Bank Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bank_loan_bank_name" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Account No.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bank_loan_account_no" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Balance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bank_loan_balance" />
        </div>
    </div>
</div>

<!-- Add more fields for Bank Loan if necessary -->

<!-- Advance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Advance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="advance_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="advance_amount" />
        </div>
    </div>
</div>

<!-- Borrowing -->
<div class="col-md-12">
    <h5 class="card-subtitle">Borrowing</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="borrowing_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="borrowing_amount" />
        </div>
    </div>
</div>

<!-- Credit -->
<div class="col-md-12">
    <h5 class="card-subtitle">Credit</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credit_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credit_amount" />
        </div>
    </div>
</div>

<!-- Mortgage -->
<div class="col-md-12">
    <h5 class="card-subtitle">Mortgage</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="mortgage_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="mortgage_amount" />
        </div>
    </div>
</div>

<!-- Overdraft -->
<div class="col-md-12">
    <h5 class="card-subtitle">Overdraft</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="overdraft_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="overdraft_amount" />
        </div>
    </div>
</div>

<!-- Payable -->
<div class="col-md-12">
    <h5 class="card-subtitle">Payable</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="payable_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="payable_amount" />
        </div>
    </div>
</div>

<!-- Other Liabilities -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Liabilities</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_liabilities_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_liabilities_amount" />
        </div>
    </div>
</div>


    <!-- Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="rent_amount" />
        </div>
    </div>
</div>

<!-- Rates/ Taxes/ Charge/ Cess -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rates/ Taxes/ Charge/ Cess</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="rates_taxes_charge_cess_amount" />
        </div>
    </div>
</div>

<!-- Vehicle Running/Maintenance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Vehicle Running/Maintenance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_running_maintenance_amount" />
        </div>
    </div>
</div>

<!-- Electricity -->
<div class="col-md-12">
    <h5 class="card-subtitle">Electricity</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="electricity_amount" />
        </div>
    </div>
</div>

<!-- Water -->
<div class="col-md-12">
    <h5 class="card-subtitle">Water</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="water_amount" />
        </div>
    </div>
</div>

<!-- Gas -->
<div class="col-md-12">
    <h5 class="card-subtitle">Gas</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="gas_amount" />
        </div>
    </div>
</div>

<!-- Telephone -->
<div class="col-md-12">
    <h5 class="card-subtitle">Telephone</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="telephone_amount" />
        </div>
    </div>
</div>

<!-- Medical -->
<div class="col-md-12">
    <h5 class="card-subtitle">Medical</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="medical_amount" />
        </div>
    </div>
</div>

<!-- Educational -->
<div class="col-md-12">
    <h5 class="card-subtitle">Educational</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="educational_amount" />
        </div>
    </div>
</div>

<!-- Functions / Gatherings -->
<div class="col-md-12">
    <h5 class="card-subtitle">Functions / Gatherings</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="functions_gatherings_amount" />
        </div>
    </div>
</div>

<!-- Donations/Zakat/Annuity, Profit -->
<div class="col-md-12">
    <h5 class="card-subtitle">Donations/Zakat/Annuity, Profit</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="donation_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Donations/Zakat/Annuity, Profit if necessary -->

<!-- Insurance Premium -->
<div class="col-md-12">
    <h5 class="card-subtitle">Insurance Premium</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="insurance_premium_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Insurance Premium if necessary -->

<!-- Personal/Household Expense -->
<div class="col-md-12">
    <h5 class="card-subtitle">Personal/Household Expense</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="household_expense_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Personal/Household Expense if necessary -->

<!-- Interest Expense -->
<div class="col-md-12">
    <h5 class="card-subtitle">Interest Expense</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="interest_expense_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Interest Expense if necessary -->

<!-- Gift -->
<div class="col-md-12">
    <h5 class="card-subtitle">Gift</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="gift_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Gift if necessary -->

<!-- Traveling -->
<div class="col-md-12">
    <h5 class="card-subtitle">Traveling</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="traveling_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Traveling if necessary -->

<!-- Other -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Description</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_expense_description" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_expense_amount" />
        </div>
    </div>
</div>

<!-- Add more fields for Other if necessary -->


    <!-- Pay, Wages or Other Remuneration -->
<div class="col-md-12">
    <h5 class="card-subtitle">Pay, Wages or Other Remuneration (including Arrears of Salary)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_code_1009" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_amount_1009" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_tax_deducted_1009" />
        </div>
    </div>
</div>

<!-- Allowances -->
<div class="col-md-12">
    <h5 class="card-subtitle">Allowances (including Flying / Submarine Allowance)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_code_1049" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_amount_1049" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_tax_deducted_1049" />
        </div>
    </div>
</div>

<!-- Expenditure Reimbursement -->
<div class="col-md-12">
    <h5 class="card-subtitle">Expenditure Reimbursement</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_code_1059" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_amount_1059" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_tax_deducted_1059" />
        </div>
    </div>
</div>

<!-- Value of Perquisites -->
<div class="col-md-12">
    <h5 class="card-subtitle">Value of Perquisites (including Transport Monetization for Government Servants)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_code_1089" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_amount_1089" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_tax_deducted_1089" />
        </div>
    </div>
</div>

<!-- Profits in Lieu of or in Addition to Pay, Wages or Other Remuneration -->
<div class="col-md-12">
    <h5 class="card-subtitle">Profits in Lieu of or in Addition to Pay, Wages or Other Remuneration (including Employment Termination Benefits)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_code_1099" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_amount_1099" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_tax_deducted_1099" />
        </div>
    </div>
</div>

<!-- Total Gross Income from Salaries -->
<div class="col-md-12">
    <h5 class="card-subtitle">Total Gross Income from Salaries</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_gross_income_code_1000" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_gross_income_amount_1000" />
        </div>
    </div>
</div>


    <!-- Rent Received or Receivable -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rent Received or Receivable</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2001" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2001" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_tax_deducted_2001" />
        </div>
    </div>
</div>

<!-- 1/10th of amount not adjustable against Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">1/10th of amount not adjustable against Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2002" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2002" />
        </div>
    </div>
</div>

<!-- Forfeited Deposit under a Contract for Sale of Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Forfeited Deposit under a Contract for Sale of Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2003" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2003" />
        </div>
    </div>
</div>

<!-- Recovery of Unpaid Irrecoverable Rent allowed as deduction -->
<div class="col-md-12">
    <h5 class="card-subtitle">Recovery of Unpaid Irrecoverable Rent allowed as deduction</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2004" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2004" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_tax_deducted_2004" />
        </div>
    </div>
</div>

<!-- Unpaid Liabilities exceeding three Years -->
<div class="col-md-12">
    <h5 class="card-subtitle">Unpaid Liabilities exceeding three Years</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2005" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2005" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_tax_deducted_2005" />
        </div>
    </div>
</div>

<!-- Total Deductions from Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Total Deductions from Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2099" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2099" />
        </div>
    </div>
</div>

<!-- 1/5th of Rent of Building for Repairs -->
<div class="col-md-12">
    <h5 class="card-subtitle">1/5th of Rent of Building for Repairs</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2031" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2031" />
        </div>
    </div>
</div>

{{-- 17 se start hoga --}}
<!-- Insurance Premium -->
<div class="col-md-12">
    <h5 class="card-subtitle">Insurance Premium</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2032" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2032" />
        </div>
    </div>
</div>

<!-- Local Rate / Tax / Charge / Cess -->
<div class="col-md-12">
    <h5 class="card-subtitle">Local Rate / Tax / Charge / Cess</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2033" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2033" />
        </div>
    </div>
</div>

<!-- Ground Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Ground Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2034" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2034" />
        </div>
    </div>
</div>

<!-- Profit on Capital borrowed for Investment in Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Profit on Capital borrowed for Investment in Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2035" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2035" />
        </div>
    </div>
</div>

<!-- Share in Rental Income Paid to HBFC / Banks -->
<div class="col-md-12">
    <h5 class="card-subtitle">Share in Rental Income Paid to HBFC / Banks</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2036" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2036" />
        </div>
    </div>
</div>

<!-- Rent Collection Expenditure -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rent Collection Expenditure</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2037" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2037" />
        </div>
    </div>
</div>

<!-- Legal Service Charges -->
<div class="col-md-12">
    <h5 class="card-subtitle">Legal Service Charges</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2038" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2038" />
        </div>
    </div>
</div>

<!-- Amount claimed as Irrecoverable Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Amount claimed as Irrecoverable Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2039" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2039" />
        </div>
    </div>
</div>

<!-- Payment of Liabilities treated as Income -->
<div class="col-md-12">
    <h5 class="card-subtitle">Payment of Liabilities treated as Income</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2097" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2097" />
        </div>
    </div>
</div>

<!-- Other Deductions against Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Deductions against Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2098" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2098" />
        </div>
    </div>
</div>

<!-- Total Receipts from Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Total Receipts from Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2029" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2029" />
        </div>
    </div>
</div>

<!-- Income / (Loss) from Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Income / (Loss) from Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2000" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2000" />
        </div>
    </div>
</div>


    <!-- Rent Received or Receivable -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rent Received or Receivable</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2001" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2001" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_tax_deducted_2001" />
        </div>
    </div>
</div>

<!-- 1/10th of amount not adjustable against Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">1/10th of amount not adjustable against Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2002" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2002" />
        </div>
    </div>
</div>

<!-- Forfeited Deposit under a Contract for Sale of Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Forfeited Deposit under a Contract for Sale of Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2003" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2003" />
        </div>
    </div>
</div>

<!-- Recovery of Unpaid Irrecoverable Rent allowed as deduction -->
<div class="col-md-12">
    <h5 class="card-subtitle">Recovery of Unpaid Irrecoverable Rent allowed as deduction</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2004" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2004" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_tax_deducted_2004" />
        </div>
    </div>
</div>

<!-- Unpaid Liabilities exceeding three Years -->
<div class="col-md-12">
    <h5 class="card-subtitle">Unpaid Liabilities exceeding three Years</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2005" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2005" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Deducted</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_tax_deducted_2005" />
        </div>
    </div>
</div>


<!-- Total Deductions from Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Total Deductions from Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2099" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2099" />
        </div>
    </div>
</div>

<!-- 1/5th of Rent of Building for Repairs -->
<div class="col-md-12">
    <h5 class="card-subtitle">1/5th of Rent of Building for Repairs</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2031" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2031" />
        </div>
    </div>
</div>


<!-- Insurance Premium -->
<div class="col-md-12">
    <h5 class="card-subtitle">Insurance Premium</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2032" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2032" />
        </div>
    </div>
</div>

<!-- Local Rate / Tax / Charge / Cess -->
<div class="col-md-12">
    <h5 class="card-subtitle">Local Rate / Tax / Charge / Cess</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2033" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2033" />
        </div>
    </div>
</div>

<!-- Ground Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Ground Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2034" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2034" />
        </div>
    </div>
</div>

<!-- Profit on Capital borrowed for Investment in Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Profit on Capital borrowed for Investment in Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2035" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2035" />
        </div>
    </div>
</div>


<!-- Share in Rental Income Paid to HBFC / Banks -->
<div class="col-md-12">
    <h5 class="card-subtitle">Share in Rental Income Paid to HBFC / Banks</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2036" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2036" />
        </div>
    </div>
</div>

<!-- Rent Collection Expenditure -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rent Collection Expenditure</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2037" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2037" />
        </div>
    </div>
</div>

<!-- Legal Service Charges -->
<div class="col-md-12">
    <h5 class="card-subtitle">Legal Service Charges</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2038" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2038" />
        </div>
    </div>
</div>

<!-- Amount claimed as Irrecoverable Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Amount claimed as Irrecoverable Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2039" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2039" />
        </div>
    </div>
</div>

<!-- Payment of Liabilities treated as Income -->
<div class="col-md-12">
    <h5 class="card-subtitle">Payment of Liabilities treated as Income</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2097" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2097" />
        </div>
    </div>
</div>

<!-- Other Deductions against Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Deductions against Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2098" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2098" />
        </div>
    </div>
</div>

<!-- Total Receipts from Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Total Receipts from Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2029" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2029" />
        </div>
    </div>
</div>

<!-- Income / (Loss) from Property -->
<div class="col-md-12">
    <h5 class="card-subtitle">Income / (Loss) from Property</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_2000" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_amount_2000" />
        </div>
    </div>
</div>
<!-- Gross Revenue (excluding Sales Tax, Federal Excise) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Gross Revenue (excluding Sales Tax, Federal Excise)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3009" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3009" />
        </div>
    </div>
</div>
<!-- Selling Expenses (Freight Outward, Brokerage, Commission, Discount, etc.) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Selling Expenses (Freight Outward, Brokerage, Commission, Discount, etc.)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3019" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3019" />
        </div>
    </div>
</div>

<!-- Cost of Sales / Services -->
<div class="col-md-12">
    <h5 class="card-subtitle">Cost of Sales / Services</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3030" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3030" />
        </div>
    </div>
</div>

<!-- Opening Stock -->
<div class="col-md-12">
    <h5 class="card-subtitle">Opening Stock</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3039" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3039" />
        </div>
    </div>
</div>
<!-- Net Purchases (excluding Sales Tax, Federal Excise) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Net Purchases (excluding Sales Tax, Federal Excise)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3059" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3059" />
        </div>
    </div>
</div>

<!-- Salaries / Wages -->
<div class="col-md-12">
    <h5 class="card-subtitle">Salaries / Wages</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3071" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3071" />
        </div>
    </div>
</div>

<!-- Fuel -->
<div class="col-md-12">
    <h5 class="card-subtitle">Fuel</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3072" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3072" />
        </div>
    </div>
</div>
<!-- Power -->
<div class="col-md-12">
    <h5 class="card-subtitle">Power</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3073" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3073" />
        </div>
    </div>
</div>

<!-- Gas -->
<div class="col-md-12">
    <h5 class="card-subtitle">Gas</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3074" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3074" />
        </div>
    </div>
</div>

<!-- Stores / Spares -->
<div class="col-md-12">
    <h5 class="card-subtitle">Stores / Spares</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3076" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3076" />
        </div>
    </div>
</div>
<!-- Repair / Maintenance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Repair / Maintenance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3077" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3077" />
        </div>
    </div>
</div>

<!-- Other Direct Expenses -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Direct Expenses</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3083" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3083" />
        </div>
    </div>
</div>

<!-- Accounting Amortization -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Amortization</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3087" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3087" />
        </div>
    </div>
</div>
<!-- Accounting Depreciation -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Depreciation</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3088" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3088" />
        </div>
    </div>
</div>

<!-- Closing Stock -->
<div class="col-md-12">
    <h5 class="card-subtitle">Closing Stock</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3099" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3099" />
        </div>
    </div>
</div>

<!-- Gross Profit / (Loss) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Gross Profit / (Loss)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3100" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3100" />
        </div>
    </div>
</div>
<!-- Income / (Loss) from Business -->
<div class="col-md-12">
    <h5 class="card-subtitle">Income / (Loss) from Business</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3000" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3000" />
        </div>
    </div>
</div>

<!-- Net Revenue (excluding Sales Tax, Federal Excise, Brokerage, Commission, Discount, Freight Outward) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Net Revenue (excluding Sales Tax, Federal Excise, Brokerage, Commission, Discount, Freight Outward)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_code_3029" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_amount_3029" />
        </div>
    </div>
</div>


<!-- Fee for Technical / Professional Services -->
<div class="col-md-12">
    <h5 class="card-subtitle">Fee for Technical / Professional Services</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3101" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_amount_3101" />
        </div>
    </div>
</div>

<!-- Accounting Gain on Sale of Intangibles -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Gain on Sale of Intangibles</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3115" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_amount_3115" />
        </div>
    </div>
</div>

<!-- Accounting Gain on Sale of Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Gain on Sale of Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3116" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_amount_3116" />
        </div>
    </div>
</div>

<!-- Others -->
<div class="col-md-12">
    <h5 class="card-subtitle">Others</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3128" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_amount_3128" />
        </div>
    </div>
</div>

<!-- Share in untaxed Income from AOP -->
<div class="col-md-12">
    <h5 class="card-subtitle">Share in untaxed Income from AOP</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3131" />
        </div>
    </div>
</div>

<!-- Gain by builder/developer in excess of 10 times of tax liability under Rule 6 of Eleventh Schedule -->
<div class="col-md-12">
    <h5 class="card-subtitle">Gain by builder/developer in excess of 10 times of tax liability under Rule 6 of Eleventh Schedule</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3123" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_amount_3123" />
        </div>
    </div>
</div>

<!-- Share in Taxed Income from AOP -->
<div class="col-md-12">
    <h5 class="card-subtitle">Share in Taxed Income from AOP</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3141" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_amount_3141" />
        </div>
    </div>
</div>

<!-- Other Revenues -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Revenues</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_code_3129" />
        </div>
    </div>
</div>


<!-- Rent -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rent</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3151" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3151" />
        </div>
    </div>
</div>

<!-- Rates / Taxes / Cess -->
<div class="col-md-12">
    <h5 class="card-subtitle">Rates / Taxes / Cess</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3152" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3152" />
        </div>
    </div>
</div>

<!-- Salaries / Wages / Perquisites / Benefits -->
<div class="col-md-12">
    <h5 class="card-subtitle">Salaries / Wages / Perquisites / Benefits</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3154" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3154" />
        </div>
    </div>
</div>

<!-- Traveling / Conveyance / Vehicles Running / Maintenance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Traveling / Conveyance / Vehicles Running / Maintenance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3155" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3155" />
        </div>
    </div>
</div>

<!-- Electricity / Water / Gas -->
<div class="col-md-12">
    <h5 class="card-subtitle">Electricity / Water / Gas</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3158" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3158" />
        </div>
    </div>
</div>

<!-- Communication -->
<div class="col-md-12">
    <h5 class="card-subtitle">Communication</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3162" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3162" />
        </div>
    </div>
</div>

<!-- Repair / Maintenance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Repair / Maintenance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3165" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3165" />
        </div>
    </div>
</div>

<!-- Stationery / Printing / Photocopies / Office Supplies -->
<div class="col-md-12">
    <h5 class="card-subtitle">Stationery / Printing / Photocopies / Office Supplies</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3166" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3166" />
        </div>
    </div>
</div>

<!-- Advertisement / Publicity / Promotion -->
<div class="col-md-12">
    <h5 class="card-subtitle">Advertisement / Publicity / Promotion</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3168" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3168" />
        </div>
    </div>
</div>

<!-- Insurance -->
<div class="col-md-12">
    <h5 class="card-subtitle">Insurance</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3170" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3170" />
        </div>
    </div>
</div>

<!-- Professional Charges -->
<div class="col-md-12">
    <h5 class="card-subtitle">Professional Charges</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3171" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3171" />
        </div>
    </div>
</div>

<!-- Profit on Debt (Financial Charges / Markup / Interest) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Profit on Debt (Financial Charges / Markup / Interest)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3172" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3172" />
        </div>
    </div>
</div>

<!-- Donation / Charity -->
<div class="col-md-12">
    <h5 class="card-subtitle">Donation / Charity</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3174" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3174" />
        </div>
    </div>
</div>

<!-- Brokerage / Commission -->
<div class="col-md-12">
    <h5 class="card-subtitle">Brokerage / Commission</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3178" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3178" />
        </div>
    </div>
</div>

<!-- Other Indirect Expenses -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Indirect Expenses</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3180" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3180" />
        </div>
    </div>
</div>

<!-- Irrecoverable Debts Written off -->
<div class="col-md-12">
    <h5 class="card-subtitle">Irrecoverable Debts Written off</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3186" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3186" />
        </div>
    </div>
</div>

<!-- Obsolete Stocks / Stores / Spares / Fixed Assets Written off -->
<div class="col-md-12">
    <h5 class="card-subtitle">Obsolete Stocks / Stores / Spares / Fixed Assets Written off</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3187" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3187" />
        </div>
    </div>
</div>

<!-- Accounting (Loss) on Sale of Intangibles -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting (Loss) on Sale of Intangibles</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3195" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3195" />
        </div>
    </div>
</div>

<!-- Accounting (Loss) on Sale of Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting (Loss) on Sale of Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3196" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3196" />
        </div>
    </div>
</div>

<!-- Accounting Amortization -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Amortization</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3197" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3197" />
        </div>
    </div>
</div>

<!-- Accounting Depreciation -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Depreciation</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3198" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3198" />
        </div>
    </div>
</div>

<!-- Accounting Profit / (Loss) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Profit / (Loss)</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3200" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3200" />
        </div>
    </div>
</div>

<!-- Management, Administrative, Selling & Financial Expenses -->
<div class="col-md-12">
    <h5 class="card-subtitle">Management, Administrative, Selling & Financial Expenses</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_code_3199" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="expense_amount_3199" />
        </div>
    </div>
</div>


<!-- Add Backs u/s 29(2) Provision for Doubtful Debts -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 29(2) Provision for Doubtful Debts</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3201" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3201" />
        </div>
    </div>
</div>

<!-- Add Backs Provision for Obsolete Stocks / Stores / Spares / Fixed Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Provision for Obsolete Stocks / Stores / Spares / Fixed Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3202" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3202" />
        </div>
    </div>
</div>

<!-- Add Backs Provision for Diminution in Value of Investment -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Provision for Diminution in Value of Investment</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3203" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3203" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(i) Provision for Reserves / Funds / Amount carried to Reserves / Funds or Capitalized -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(i) Provision for Reserves / Funds / Amount carried to Reserves / Funds or Capitalized</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3204" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3204" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(a) Cess / Rate / Tax levied on Profits / Gains -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(a) Cess / Rate / Tax levied on Profits / Gains</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3205" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3205" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(b) Amount of Tax Deducted at Source -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(b) Amount of Tax Deducted at Source</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3206" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3206" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(c) Payments liable to Deduction of Tax at Source but Tax not Deducted / Paid -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(c) Payments liable to Deduction of Tax at Source but Tax not Deducted / Paid</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3207" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3207" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(d) Entertainment Expenditure above prescribed limit -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(d) Entertainment Expenditure above prescribed limit</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3208" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3208" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(e) Contributions to Unrecognized / Unapproved Funds -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(e) Contributions to Unrecognized / Unapproved Funds</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3209" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3209" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(f) Contributions to Funds not under effective arrangement for deduction of Tax at source -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(f) Contributions to Funds not under effective arrangement for deduction of Tax at source</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3210" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3210" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(g) Fine / Penalty for violation of any law / rule / regulation -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(g) Fine / Penalty for violation of any law / rule / regulation</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3211" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3211" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(h) Personal Expenditure -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(h) Personal Expenditure</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3212" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3212" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(j) Profit on Debt / brokerage / Commission / salary / remuneration Paid by an AOP to its member -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(j) Profit on Debt / brokerage / Commission / salary / remuneration Paid by an AOP to its member</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3213" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3213" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(l) Expenditure under a single Account head exceeding prescribed amount not paid through prescribed mode -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(l) Expenditure under a single Account head exceeding prescribed amount not paid through prescribed mode</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3215" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3215" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(m) Salary exceeding prescribed amount not paid through prescribed mode -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(m) Salary exceeding prescribed amount not paid through prescribed mode</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3216" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3216" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(n) Capital Expenditure -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(n) Capital Expenditure</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3217" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3217" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 67(1) Expenditure attributable to Non-Business Income -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 67(1) Expenditure attributable to Non-Business Income</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3218" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3218" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 34(5) Liabilities allowed Previously as deduction not Paid within three Years -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 34(5) Liabilities allowed Previously as deduction not Paid within three Years</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3219" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3219" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 28(1)(b) Lease Rental not admissible -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 28(1)(b) Lease Rental not admissible</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3220" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3220" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(o) Sales promotion, advertisement and publicity expenses of pharmaceutical manufacturers exceeding prescribed limit -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(o) Sales promotion, advertisement and publicity expenses of pharmaceutical manufacturers exceeding prescribed limit</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3224" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3224" />
        </div>
    </div>
</div>

<!-- Add Backs Tax Gain on Sale of Intangibles -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Tax Gain on Sale of Intangibles</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3225" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3225" />
        </div>
    </div>
</div>

<!-- Add Backs Tax Gain on Sale of Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Tax Gain on Sale of Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3226" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3226" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(p) Utility Bills exceeding prescribed amount not paid through prescribed mode -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(p) Utility Bills exceeding prescribed amount not paid through prescribed mode</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_322901" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_322901" />
        </div>
    </div>
</div>

<!-- Add Backs u/s 21(q) Expenditure attributable to sale to person required to be registered under Sales Tax but not registered -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs u/s 21(q) Expenditure attributable to sale to person required to be registered under Sales Tax but not registered</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_322903" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_322903" />
        </div>
    </div>
</div>

<!-- Add backs u/s 21(ca) Commission in excess of 0.2% of gross amount of supplies to a person not appearing in ATL in Third Schedule of Sales Tax Act -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add backs u/s 21(ca) Commission in excess of 0.2% of gross amount of supplies to a person not appearing in ATL in Third Schedule of Sales Tax Act</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3227" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3227" />
        </div>
    </div>
</div>

<!-- Deduction on profit on debit inadmissible u/s 106A -->
<div class="col-md-12">
    <h5 class="card-subtitle">Deduction on profit on debit inadmissible u/s 106A</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_322904" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_322904" />
        </div>
    </div>
</div>

<!-- Add Backs Pre-Commencement Expenditure / Deferred Cost -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Pre-Commencement Expenditure / Deferred Cost</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3230" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3230" />
        </div>
    </div>
</div>

<!-- 7.50% of sales dealers of products listed in the 3rd Sch to the Sales Tax Act, 1990 who are not registered under the STA 1990 and not appearing in the active taxpayers’ list under the ITO 2001 -->
<div class="col-md-12">
    <h5 class="card-subtitle">7.50% of sales dealers of products listed in the 3rd Sch to the Sales Tax Act, 1990 who are not registered under the STA 1990 and not appearing in the active taxpayers’ list under the ITO 2001</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3231" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3231" />
        </div>
    </div>
</div>

<!-- Other Inadmissible Deductions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Inadmissible Deductions</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3234" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3234" />
        </div>
    </div>
</div>

<!-- Add Backs Accounting (Loss) on Sale of Intangibles -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Accounting (Loss) on Sale of Intangibles</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3235" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3235" />
        </div>
    </div>
</div>

<!-- Add Backs Accounting (Loss) on Sale of Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Accounting (Loss) on Sale of Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3236" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3236" />
        </div>
    </div>
</div>

<!-- Add Backs Accounting Amortization -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Accounting Amortization</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3237" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3237" />
        </div>
    </div>
</div>

<!-- Add Backs Accounting Depreciation -->
<div class="col-md-12">
    <h5 class="card-subtitle">Add Backs Accounting Depreciation</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3238" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3238" />
        </div>
    </div>
</div>

<!-- Admissible Deductions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Admissible Deductions</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3259" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3259" />
        </div>
    </div>
</div>

<!-- Accounting Gain on Sale of Intangibles -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Gain on Sale of Intangibles</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3245" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3245" />
        </div>
    </div>
</div>

<!-- Accounting Gain on Sale of Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Accounting Gain on Sale of Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3246" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3246" />
        </div>
    </div>
</div>

<!-- Tax Amortization for Current Year -->
<div class="col-md-12">
    <h5 class="card-subtitle">Tax Amortization for Current Year</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3247" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3247" />
        </div>
    </div>
</div>

<!-- Tax Depreciation / Initial Allowance for Current Year -->
<div class="col-md-12">
    <h5 class="card-subtitle">Tax Depreciation / Initial Allowance for Current Year</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3248" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3248" />
        </div>
    </div>
</div>

<!-- Pre-Commencement Expenditure / Deferred Cost -->
<div class="col-md-12">
    <h5 class="card-subtitle">Pre-Commencement Expenditure / Deferred Cost</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3250" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3250" />
        </div>
    </div>
</div>

<!-- Other Admissible Deductions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Admissible Deductions</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3254" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3254" />
        </div>
    </div>
</div>

<!-- Tax (Loss) on Sale of Intangibles -->
<div class="col-md-12">
    <h5 class="card-subtitle">Tax (Loss) on Sale of Intangibles</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3255" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3255" />
        </div>
    </div>
</div>

<!-- Tax (Loss) on Sale of Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Tax (Loss) on Sale of Assets</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3256" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3256" />
        </div>
    </div>
</div>

<!-- Unabsorbed Tax Amortization for Previous Years -->
<div class="col-md-12">
    <h5 class="card-subtitle">Unabsorbed Tax Amortization for Previous Years</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3257" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3257" />
        </div>
    </div>
</div>

<!-- Unabsorbed Tax Depreciation for Previous Years -->
<div class="col-md-12">
    <h5 class="card-subtitle">Unabsorbed Tax Depreciation for Previous Years</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3258" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3258" />
        </div>
    </div>
</div>

<!-- Inadmissible Deductions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Inadmissible Deductions</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_code_3239" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Amount</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deduction_amount_3239" />
        </div>
    </div>
</div>


<!-- Adjustments -->
<div class="col-md-12">
    <h5 class="card-subtitle">Adjustments</h5>
</div>

<!-- Unadjusted (Loss) from Business for 2017 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unadjusted (Loss) from Business for 2017</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_327017" />
        </div>
    </div>
</div>

<!-- Unadjusted (Loss) from Business for 2018 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unadjusted (Loss) from Business for 2018</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_327018" />
        </div>
    </div>
</div>

<!-- Unadjusted (Loss) from Business for 2019 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unadjusted (Loss) from Business for 2019</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_327019" />
        </div>
    </div>
</div>

<!-- Unadjusted (Loss) from Business for 2020 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unadjusted (Loss) from Business for 2020</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_327020" />
        </div>
    </div>
</div>

<!-- Unadjusted (Loss) from Business for 2021 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unadjusted (Loss) from Business for 2021</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_327021" />
        </div>
    </div>
</div>

<!-- Unadjusted (Loss) from Business for 2022 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unadjusted (Loss) from Business for 2022</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_327022" />
        </div>
    </div>
</div>

<!-- Income / (Loss) from Business before adjustment of Admissible Depreciation / Initial Allowance / Amortization for current / previous years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income / (Loss) from Business before adjustment of Admissible Depreciation / Initial Allowance / Amortization for current / previous years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustment_code_3270" />
        </div>
    </div>
</div>


<!-- Business Assets / Equity / Liabilities -->
<div class="col-md-12">
    <h5 class="card-subtitle">Business Assets / Equity / Liabilities</h5>
</div>

<!-- Land -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Land</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3301" />
        </div>
    </div>
</div>

<!-- Building (all types) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Building (all types)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3302" />
        </div>
    </div>
</div>

<!-- Plant / Machinery / Equipment / Furniture (including fittings) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Plant / Machinery / Equipment / Furniture (including fittings)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3303" />
        </div>
    </div>
</div>

<!-- Advances / Deposits / Prepayments -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advances / Deposits / Prepayments</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3312" />
        </div>
    </div>
</div>

<!-- Stocks / Stores / Spares -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Stocks / Stores / Spares</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3315" />
        </div>
    </div>
</div>

<!-- Cash / Cash Equivalents -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cash / Cash Equivalents</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3319" />
        </div>
    </div>
</div>

<!-- Other Assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Other Assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3348" />
        </div>
    </div>
</div>

<!-- Total Assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="asset_code_3349" />
        </div>
    </div>
</div>

<!-- Capital -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="equity_liability_code_3352" />
        </div>
    </div>
</div>

<!-- Long Term Borrowings / Debt / Loan -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Long Term Borrowings / Debt / Loan</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="equity_liability_code_3371" />
        </div>
    </div>
</div>

<!-- Trade Creditors / Payables -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Trade Creditors / Payables</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="equity_liability_code_3384" />
        </div>
    </div>
</div>

<!-- Other Liabilities -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Other Liabilities</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="equity_liability_code_3398" />
        </div>
    </div>
</div>

<!-- Total Equity / Liabilities -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Equity / Liabilities</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="equity_liability_code_3399" />
        </div>
    </div>
</div>


    <!-- Foreign Sources / Agriculture -->
<div class="col-md-12">
    <h5 class="card-subtitle">Foreign Sources / Agriculture</h5>
</div>

<!-- Foreign Income -->
<div class="col-md-12">
    <h5 class="card-subtitle">Foreign Income</h5>
</div>

<!-- Foreign Property Income / (Loss) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Property Income / (Loss)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_income_code_6029" />
        </div>
    </div>
</div>

<!-- Foreign Business Income / (Loss) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Business Income / (Loss)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_income_code_6039" />
        </div>
    </div>
</div>

<!-- Foreign Capital Gains / (Loss) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Capital Gains / (Loss)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_income_code_6049" />
        </div>
    </div>
</div>

<!-- Foreign Other Sources Income / (Loss) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Other Sources Income / (Loss)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_income_code_6059" />
        </div>
    </div>
</div>

<!-- Foreign Salary Income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Salary Income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_income_code_6011" />
        </div>
    </div>
</div>

<!-- Foreign Income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_income_code_6000" />
        </div>
    </div>
</div>

<!-- Agriculture Income -->
<div class="col-md-12">
    <h5 class="card-subtitle">Agriculture Income</h5>
</div>

<!-- Agriculture Income -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Agriculture Income</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_income_code_6100" />
        </div>
    </div>
</div>

<!-- Agricultural Income Tax Paid to Province(s) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Agricultural Income Tax Paid to Province(s)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_income_code_9291" />
        </div>
    </div>
</div>



<!-- Other Sources (Income) -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Sources (Income)</h5>
</div>

<!-- Income from Annuity / Pension -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income from Annuity / Pension</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_income_code_5007" />
        </div>
    </div>
</div>

<!-- Profit on debt (if amount exceeds 5 million) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on debt (if amount exceeds 5 million)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_income_code_500312" />
        </div>
    </div>
</div>

<!-- Yield Behbood Certificate / Pensioner's Benefit Account / Shuhada Family Benefit Account -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Yield Behbood Certificate / Pensioner's Benefit Account / Shuhada Family Benefit Account</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_income_code_5003041" />
        </div>
    </div>
</div>

<!-- Payments from Other Sources -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payments from Other Sources</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_income_code_5029" />
        </div>
    </div>
</div>

<!-- Capital Assets -->
<div class="col-md-12">
    <h5 class="card-subtitle">Capital Assets</h5>
</div>

<!-- Gain / Loss from Capital Assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Gain / Loss from Capital Assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_assets_code_4000" />
        </div>
    </div>
</div>

<!-- Long Term -->
<div class="col-md-12">
    <h5 class="card-subtitle">Long Term</h5>
</div>

<!-- Consideration Received on Disposal of Securities held Long Term -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Consideration Received on Disposal of Securities held Long Term</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="long_term_code_4006" />
        </div>
    </div>
</div>

<!-- Cost of Acquisition of Securities including Ancillary Expenses held Long Term -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cost of Acquisition of Securities including Ancillary Expenses held Long Term</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="long_term_code_4016" />
        </div>
    </div>
</div>

<!-- Net Gain / (Loss) on Securities held long term -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Net Gain / (Loss) on Securities held long term</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="long_term_code_4017" />
        </div>
    </div>
</div>

<!-- Short Term -->
<div class="col-md-12">
    <h5 class="card-subtitle">Short Term</h5>
</div>

<!-- Funds received on sale of securities held short term -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Funds received on sale of securities held short term</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="short_term_code_4026" />
        </div>
    </div>
</div>

<!-- Cost of purchase of securites held short term -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cost of purchase of securites held short term</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="short_term_code_4036" />
        </div>
    </div>
</div>

<!-- Deduct cost from sale enter net gain / (loss) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Deduct cost from sale enter net gain / (loss)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="short_term_code_4037" />
        </div>
    </div>
</div>


<!-- Other Sources Receipts / Deductions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Other Sources Receipts / Deductions</h5>
</div>

<!-- Yield on Behbood Certificates / Pensioner's Benefit Account / Shuhada Family Benefit Account -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Yield on Behbood Certificates / Pensioner's Benefit Account / Shuhada Family Benefit Account</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5003041" />
        </div>
    </div>
</div>

<!-- Royalty -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Royalty</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5002" />
        </div>
    </div>
</div>

<!-- Profit on Debt (if amount u/s 7B exceeds 5 million) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on Debt (if amount u/s 7B exceeds 5 million)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_500312" />
        </div>
    </div>
</div>

<!-- Loan, Advance, Deposit or Gift received in Cash -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Loan, Advance, Deposit or Gift received in Cash</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5016" />
        </div>
    </div>
</div>

<!-- Other Receipts -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Other Receipts</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5028" />
        </div>
    </div>
</div>

<!-- Ground Rent -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Ground Rent</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5004" />
        </div>
    </div>
</div>

<!-- Rent from sublease of Land or Building -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rent from sublease of Land or Building</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5005" />
        </div>
    </div>
</div>

<!-- Rent from lease of Building with Plant and Machinery -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rent from lease of Building with Plant and Machinery</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5006" />
        </div>
    </div>
</div>

<!-- Annuity / Pension -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Annuity / Pension</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5007" />
        </div>
    </div>
</div>

<!-- Deductions from Other Sources -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Deductions from Other Sources</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5089" />
        </div>
    </div>
</div>

<!-- Other Deductions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Other Deductions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5088" />
        </div>
    </div>
</div>

<!-- Income / (Loss) from Other Sources -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income / (Loss) from Other Sources</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5000" />
        </div>
    </div>
</div>

<!-- Receipts from Other Sources -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts from Other Sources</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="other_sources_receipts_deductions_code_5029" />
        </div>
    </div>
</div>


<!-- Deductible Allowances -->
<div class="col-md-12">
    <h5 class="card-subtitle">Deductible Allowances</h5>
</div>

<!-- Zakat -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Zakat</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_9001" />
        </div>
    </div>
</div>

<!-- Workers Welfare Fund u/s 60A -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Workers Welfare Fund u/s 60A</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_9002" />
        </div>
    </div>
</div>

<!-- Profit on debt.etc -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on debt.etc</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_9007" />
        </div>
    </div>
</div>

<!-- Educational Expenses -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Educational Expenses</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_9008" />
        </div>
    </div>
</div>

<!-- Tuition for No. of children -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tuition for No. of children</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_900801" />
        </div>
    </div>
</div>

<!-- Total Deductions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Deductions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_9009" />
        </div>
    </div>
</div>

<!-- Tax Chargeable -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income Tax on working capital u/s 99A of Ninth Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deductible_allowances_code_920001" />
        </div>
    </div>
</div>


<!-- Credits -->
<div class="col-md-12">
    <h5 class="card-subtitle">Credits</h5>
</div>

<!-- Credit for charitable donations -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Credit for charitable donations</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9311" />
        </div>
    </div>
</div>

<!-- Credit for investment in shares, SUKKUAS and Life Insurance premium -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Credit for investment in shares, SUKKUAS and Life Insurance premium</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9312" />
        </div>
    </div>
</div>

<!-- Health Insurance -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Health Insurance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_93121" />
        </div>
    </div>
</div>

<!-- Contribution to approved pension fund -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Contribution to approved pension fund</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9313" />
        </div>
    </div>
</div>

<!-- Tax credit u/s 64D for POS machine -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax credit u/s 64D for POS machine</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9332" />
        </div>
    </div>
</div>

<!-- Tax Credit for Certain Persons (Coal Mining Projects, Startups) u/s 65F -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Credit for Certain Persons (Coal Mining Projects, Startups) u/s 65F</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_931901" />
        </div>
    </div>
</div>

<!-- Investment Tax Credit for Specified industrial undertaking u/s 65G -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Investment Tax Credit for Specified industrial undertaking u/s 65G</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_931902" />
        </div>
    </div>
</div>

<!-- Tax credit u/s 65G specified Industrial Undertakings -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax credit u/s 65G specified Industrial Undertakings</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_931903" />
        </div>
    </div>
</div>

<!-- Credit U/S 103 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Credit U/S 103</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9320" />
        </div>
    </div>
</div>

<!-- Tax Credit for Tax Paid on Share Income from AOP -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Credit for Tax Paid on Share Income from AOP</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9321" />
        </div>
    </div>
</div>

<!-- Tax credit for Charitable Organizations u/s 100C -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax credit for Charitable Organizations u/s 100C</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9323" />
        </div>
    </div>
</div>

<!-- Surrender of Tax Credit on Investment in shares sold before time limit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Surrender of Tax Credit on Investment in shares sold before time limit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9328" />
        </div>
    </div>
</div>

<!-- Donation made to associate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Donation made to associate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9331" />
        </div>
    </div>
</div>

<!-- Total Tax Credits -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Tax Credits</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="credits_code_9329" />
        </div>
    </div>
</div>


<!-- Tax Reductions -->
<div class="col-md-12">
    <h5 class="card-subtitle">Tax Reductions</h5>
</div>

<!-- Tax Reduction for Full-Time Teacher / Researcher -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Reduction for Full-Time Teacher / Researcher</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_reductions_code_9302" />
        </div>
    </div>
</div>

<!-- Tax Reduction on Tax Charged on Behbood Certificates / Pensioner's Benefit Account in excess of applicable rate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Reduction on Tax Charged on Behbood Certificates / Pensioner's Benefit Account in excess of applicable rate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_reductions_code_930101" />
        </div>
    </div>
</div>

<!-- Tax Reduction on Capital Gain on Immovable Property under clause (9A), Part III, Second Schedule for Ex-Servicemen and serving personnel of Armed Forces and ex-employees and serving personnel of Federal & Provincial Government @50% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Reduction on Capital Gain on Immovable Property under clause (9A), Part III, Second Schedule for Ex-Servicemen and serving personnel of Armed Forces and ex-employees and serving personnel of Federal & Provincial Government @50%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_reductions_code_930701" />
        </div>
    </div>
</div>

<!-- Tax Reduction on Capital Gain on Immovable Property under clause (9A), Part III, Second Schedule for Ex-Servicemen and serving personnel of Armed Forces and ex-employees and serving personnel of Federal & Provincial Government @75% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Reduction on Capital Gain on Immovable Property under clause (9A), Part III, Second Schedule for Ex-Servicemen and serving personnel of Armed Forces and ex-employees and serving personnel of Federal & Provincial Government @75%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_reductions_code_930702" />
        </div>
    </div>
</div>

<!-- Total Tax Reductions -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Tax Reductions</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_reductions_code_9309" />
        </div>
    </div>
</div>



<!-- Adjustable Tax -->
<div class="col-md-12">
    <h5 class="card-subtitle">Adjustable Tax</h5>
</div>

<!-- Import u/s 148 @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010002" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @2% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @2%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010004" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @3% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @3%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010006" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @4% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @4%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010008" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @4.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @4.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010009" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @5.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @5.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010011" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @6% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @6%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010012" />
        </div>
    </div>
</div>

<!-- Salary of Employees u/s 149 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Salary of Employees u/s 149</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64020004" />
        </div>
    </div>
</div>

<!-- Directorship Fee u/s 149(3) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Directorship Fee u/s 149(3)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64020005" />
        </div>
    </div>
</div>

<!-- Profit on Debt u/s 151 @ 15% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on Debt u/s 151 @ 15%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64040005" />
        </div>
    </div>
</div>

<!-- Payment for Goods, Services, Contracts, Rent, etc. to a Non-Resident u/s 152(2) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods, Services, Contracts, Rent, etc. to a Non-Resident u/s 152(2)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64050007" />
        </div>
    </div>
</div>

<!-- Profit on Debt to a Non-Resident u/s 152(2) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on Debt to a Non-Resident u/s 152(2)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64050008" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64060002" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @1.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @1.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64060003" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @2.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @2.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64060005" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @4.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @4.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64060009" />
        </div>
    </div>
</div>

<!-- Payment for Services u/s 153(1)(b) @8% u/c (42) of Part IV of Second Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Services u/s 153(1)(b) @8% u/c (42) of Part IV of Second Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64060116" />
        </div>
    </div>
</div>

<!-- Payment of Royalty to Resident Persons u/s 153B @ 15% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment of Royalty to Resident Persons u/s 153B @ 15%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64060232" />
        </div>
    </div>
</div>

<!-- Rent of Immoveable Property u/s 155 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rent of Immoveable Property u/s 155</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64080001" />
        </div>
    </div>
</div>

<!-- Cash Withdrawal from Bank u/s 231A -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cash Withdrawal from Bank u/s 231A</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64100101" />
        </div>
    </div>
</div>

<!-- Certain Banking Transactions u/s 231AA -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Certain Banking Transactions u/s 231AA</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64100201" />
        </div>
    </div>
</div>

<!-- Motor Vehicle Registration Fee u/s 231B(1) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Motor Vehicle Registration Fee u/s 231B(1)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64100301" />
        </div>
    </div>
</div>

<!-- Motor Vehicle Transfer Fee u/s 231B(2) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Motor Vehicle Transfer Fee u/s 231B(2)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64100302" />
        </div>
    </div>
</div>

<!-- Motor Vehicle Sale u/s 231B(3) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Motor Vehicle Sale u/s 231B(3)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64100303" />
        </div>
    </div>
</div>

<!-- Motor Vehicle Leasing u/s 231B(1A) (Non-ATL) @4% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Motor Vehicle Leasing u/s 231B(1A) (Non-ATL) @4%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64100304" />
        </div>
    </div>
</div>

<!-- Margin Financing, Margin Trading or Securities Lending u/s 233AA -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Margin Financing, Margin Trading or Securities Lending u/s 233AA</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64120201" />
        </div>
    </div>
</div>

<!-- Goods Transport Public Vehicle Tax u/s 234 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Goods Transport Public Vehicle Tax u/s 234</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64130001" />
        </div>
    </div>
</div>

<!-- Private Vehicle Tax u/s 234 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Private Vehicle Tax u/s 234</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64130003" />
        </div>
    </div>
</div>

<!-- Electricity Bill of Domestic Consumer u/s 235 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Electricity Bill of Domestic Consumer u/s 235</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64140101" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Telephone Bill u/s 236(1)(a)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64140101" />
        </div>
    </div>
</div>

<!-- Cellphone Bill u/s 236(1)(a) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cellphone Bill u/s 236(1)(a)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150002" />
        </div>
    </div>
</div>

<!-- Prepaid Telephone Card u/s 236(1)(b) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Prepaid Telephone Card u/s 236(1)(b)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150003" />
        </div>
    </div>
</div>

<!-- Phone Unit u/s 236(1)(c) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Phone Unit u/s 236(1)(c)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150004" />
        </div>
    </div>
</div>

<!-- Internet Bill u/s 236(1)(d) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Internet Bill u/s 236(1)(d)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150005" />
        </div>
    </div>
</div>

<!-- Prepaid Internet Card u/s 236(1)(e) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Prepaid Internet Card u/s 236(1)(e)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150006" />
        </div>
    </div>
</div>


<!-- Purchase by Auction u/s 236A (including renewal of license) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase by Auction u/s 236A (including renewal of license)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150101" />
        </div>
    </div>
</div>

<!-- Domestic Air Ticket Charges u/s 236B -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Domestic Air Ticket Charges u/s 236B</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150201" />
        </div>
    </div>
</div>

<!-- Sale / Transfer of Immovable Property u/s 236C -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sale / Transfer of Immovable Property u/s 236C</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150301" />
        </div>
    </div>
</div>

<!-- Advance Tax on Functions and Gatherings u/s 236D -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advance Tax on Functions and Gatherings u/s 236D</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150406" />
        </div>
    </div>
</div>

<!-- Functions / Gatherings Charges u/s 236CB (ATL @ 10% / Non-ATL @ 20%) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Functions / Gatherings Charges u/s 236CB (ATL @ 10% / Non-ATL @ 20%)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150407" />
        </div>
    </div>
</div>

<!-- Withholding tax on Sale Considerations u/s 37(6) @ 10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Withholding tax on Sale Considerations u/s 37(6) @ 10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64220160" />
        </div>
    </div>
</div>

<!-- Purchase of other commodities by Distributors / Dealers / Wholesalers u/s 236G -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase of other commodities by Distributors / Dealers / Wholesalers u/s 236G</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150701" />
        </div>
    </div>
</div>

<!-- Purchase of Fertilizer by Distributors / Dealers / Wholesalers u/s 236G -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase of Fertilizer by Distributors / Dealers / Wholesalers u/s 236G</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150702" />
        </div>
    </div>
</div>

<!-- Purchase by Retailers u/s 236H -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase by Retailers u/s 236H</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150801" />
        </div>
    </div>
</div>

<!-- Purchase of Others by Retailers u/s 236H -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase of Others by Retailers u/s 236H</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64150804" />
        </div>
    </div>
</div>

<!-- Purchase / Transfer of Immovable Property u/s 236K -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase / Transfer of Immovable Property u/s 236K</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64151101" />
        </div>
    </div>
</div>

<!-- Purchase of International Air Ticket u/s 236L -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase of International Air Ticket u/s 236L</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64151201" />
        </div>
    </div>
</div>

<!-- Banking transactions otherwise than through cash u/s 236P -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Banking transactions otherwise than through cash u/s 236P</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64151501" />
        </div>
    </div>
</div>

<!-- Advance tax on extraction of minerals u/s 236V -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advance tax on extraction of minerals u/s 236V</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64151904" />
        </div>
    </div>
</div>

<!-- Adjustments under 236A for Builders/Developers -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Adjustments under 236A for Builders/Developers</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64310010" />
        </div>
    </div>
</div>

<!-- Adjustments under 236K for Builders/Developers -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Adjustments under 236K for Builders/Developers</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64310011" />
        </div>
    </div>
</div>

<!-- Advance tax on On-Money u/s 231B(2A) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advance tax on On-Money u/s 231B(2A)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010033" />
        </div>
    </div>
</div>

<!-- Advance Tax on Withdrawal of Balance under Pension Fund u/c 23A of Part I of Second Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advance Tax on Withdrawal of Balance under Pension Fund u/c 23A of Part I of Second Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64010034" />
        </div>
    </div>
</div>

<!-- Persons remitting amount abroad through credit / debits / prepaid cards u/s 236Y -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Persons remitting amount abroad through credit / debits / prepaid cards u/s 236Y</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="adjustable_tax_code_64151905" />
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Adjustable Tax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_adjustable_tax" />
        </div>
    </div>
</div>


<div class="col-md-12">
    <h5 class="card-subtitle">Capital Assets u/s 7e</h5>
</div>

<!-- Agriculture Property excluding Farmhouse -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Agriculture Property excluding Farmhouse</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_code_7100" />
        </div>
    </div>
</div>

<!-- Measurement Unit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Measurement Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_measurement_unit" />
        </div>
    </div>
</div>

<!-- Area -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_area" />
        </div>
    </div>
</div>

<!-- Complete Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complete Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_address" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_city" />
        </div>
    </div>
</div>

<!-- District -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_district" />
        </div>
    </div>
</div>

<!-- Whether excluded under sub-section(2) or sub-section(3) of 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Whether excluded under sub-section(2) or sub-section(3) of 7E</label>
        <div class="col-sm-6">
            <select class="form-control" name="agriculture_property_exclusion">
                <option value="sub-section(2)">sub-section(2)</option>
                <option value="sub-section(3)">sub-section(3)</option>
            </select>
        </div>
    </div>
</div>

<!-- Reason for Exclusion (Please specify) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Reason for Exclusion (Please specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="agriculture_property_exclusion_reason" />
        </div>
    </div>
</div>

<!-- Farmhouse -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Farmhouse</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_7101" />
        </div>
    </div>
</div>

<!-- Measurement Unit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Measurement Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="measurement_unit_7101" />
        </div>
    </div>
</div>

<!-- Area -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="area_7101" />
        </div>
    </div>
</div>

<!-- Complete Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complete Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address_7101" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city_7101" />
        </div>
    </div>
</div>

<!-- District -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="district_7101" />
        </div>
    </div>
</div>

<!-- Whether excluded under sub-section(2) or sub-section(3) of 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Whether excluded under sub-section(2) or sub-section(3) of 7E</label>
        <div class="col-sm-6">
            <select class="form-control" name="exclusion_7101">
                <option value="sub-section(2)">sub-section(2)</option>
                <option value="sub-section(3)">sub-section(3)</option>
            </select>
        </div>
    </div>
</div>

<!-- Reason for Exclusion (Please specify) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Reason for Exclusion (Please specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="exclusion_reason_7101" />
        </div>
    </div>
</div>

<!-- Residential Property -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Residential Property</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_7102" />
        </div>
    </div>
</div>

<!-- Measurement Unit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Measurement Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="measurement_unit_7102" />
        </div>
    </div>
</div>

<!-- Area -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="area_7102" />
        </div>
    </div>
</div>

<!-- Complete Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complete Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address_7102" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city_7102" />
        </div>
    </div>
</div>

<!-- District -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="district_7102" />
        </div>
    </div>
</div>

<!-- Whether excluded under sub-section(2) or sub-section(3) of 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Whether excluded under sub-section(2) or sub-section(3) of 7E</label>
        <div class="col-sm-6">
            <select class="form-control" name="exclusion_7102">
                <option value="sub-section(2)">sub-section(2)</option>
                <option value="sub-section(3)">sub-section(3)</option>
            </select>
        </div>
    </div>
</div>

<!-- Reason for Exclusion (Please specify) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Reason for Exclusion (Please specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="exclusion_reason_7102" />
        </div>
    </div>
</div>

<!-- Commercial Property -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Commercial Property</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_7103" />
        </div>
    </div>
</div>

<!-- Measurement Unit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Measurement Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="measurement_unit_7103" />
        </div>
    </div>
</div>

<!-- Area -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="area_7103" />
        </div>
    </div>
</div>

<!-- Complete Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complete Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address_7103" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city_7103" />
        </div>
    </div>
</div>

<!-- District -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="district_7103" />
        </div>
    </div>
</div>

<!-- Whether excluded under sub-section(2) or sub-section(3) of 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Whether excluded under sub-section(2) or sub-section(3) of 7E</label>
        <div class="col-sm-6">
            <select class="form-control" name="exclusion_7103">
                <option value="sub-section(2)">sub-section(2)</option>
                <option value="sub-section(3)">sub-section(3)</option>
            </select>
        </div>
    </div>
</div>

<!-- Reason for Exclusion (Please specify) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Reason for Exclusion (Please specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="exclusion_reason_7103" />
        </div>
    </div>
</div>

<!-- Industrial Property -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Industrial Property</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_7104" />
        </div>
    </div>
</div>

<!-- Measurement Unit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Measurement Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="measurement_unit_7104" />
        </div>
    </div>
</div>

<!-- Area -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="area_7104" />
        </div>
    </div>
</div>

<!-- Complete Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complete Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address_7104" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city_7104" />
        </div>
    </div>
</div>

<!-- District -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="district_7104" />
        </div>
    </div>
</div>

<!-- Whether excluded under sub-section(2) or sub-section(3) of 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Whether excluded under sub-section(2) or sub-section(3) of 7E</label>
        <div class="col-sm-6">
            <select class="form-control" name="exclusion_7104">
                <option value="sub-section(2)">sub-section(2)</option>
                <option value="sub-section(3)">sub-section(3)</option>
            </select>
        </div>
    </div>
</div>

<!-- Reason for Exclusion (Please specify) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Reason for Exclusion (Please specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="exclusion_reason_7104" />
        </div>
    </div>
</div>

<!-- Any other immovable capital asset -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Any other immovable capital asset</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="property_code_7105" />
        </div>
    </div>
</div>

<!-- Measurement Unit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Measurement Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="measurement_unit_7105" />
        </div>
    </div>
</div>

<!-- Area -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="area_7105" />
        </div>
    </div>
</div>

<!-- Complete Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complete Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address_7105" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city_7105" />
        </div>
    </div>
</div>

<!-- District -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="district_7105" />
        </div>
    </div>
</div>

<!-- Whether excluded under sub-section(2) or sub-section(3) of 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Whether excluded under sub-section(2) or sub-section(3) of 7E</label>
        <div class="col-sm-6">
            <select class="form-control" name="exclusion_7105">
                <option value="sub-section(2)">sub-section(2)</option>
                <option value="sub-section(3)">sub-section(3)</option>
            </select>
        </div>
    </div>
</div>

<!-- Reason for Exclusion (Please specify) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Reason for Exclusion (Please specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="exclusion_reason_7105" />
        </div>
    </div>
</div>

<!-- Total Value of capital assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Value of Capital Assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_value_capital_assets_7106" />
        </div>
    </div>
</div>

<!-- Total value of capital assets taxable under section 7E -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Value of Capital Assets Taxable under Section 7E</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_value_taxable_assets_7107" />
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Deemed Income under Section 7E</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="deemed_income_7108" />
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax on Deemed Income under Section 7E</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_on_deemed_income_923183" />
        </div>
    </div>
</div>


<!-- Final / Fixed / Minimum / Average / Relevant / Reduced Tax -->
<div class="col-md-12">
    <h5 class="card-subtitle">Final / Fixed / Minimum / Average / Relevant / Reduced Tax</h5>
</div>

<!-- Import u/s 148 @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_1_percent_64010052" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @2% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @2%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_2_percent_64010054" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @3% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @3%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_3_percent_64010056" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @3.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @3.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_3.5_percent_64010084" />
        </div>
    </div>
</div>

<!-- Advance tax u/s 236C for Investment by Non-Resident -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advance tax u/s 236C for Investment by Non-Resident</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_advance_non_resident_64330053" />
        </div>
    </div>
</div>

<!-- Dividend u/s 150 @0% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividend u/s 150 @0%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_0_percent_64330066" />
        </div>
    </div>
</div>

<!-- Dividend u/s 150 @25% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividend u/s 150 @25%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_25_percent_64330052" />
        </div>
    </div>
</div>

<!-- Dividend u/s 150 @35% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividend u/s 150 @35%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_35_percent_64330067" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @4% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @4%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_4_percent_64010058" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @4.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @4.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_4.5_percent_64010059" />
        </div>
    </div>
</div>

<!-- Payment for Specified Services to a PE of a Non-Resident u/s 152(2A)(b) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Specified Services to a PE of a Non-Resident u/s 152(2A)(b) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_services_non_resident_64330057" />
        </div>
    </div>
</div>


<!-- Return on Investment in Sukuks u/s 151(1A) @ 10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Return on Investment in Sukuks u/s 151(1A) @ 10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="return_on_investment_sukuks_10_percent_64330054" />
        </div>
    </div>
</div>

<!-- Return on Investment in Sukuks u/s 151(1A) @ 12.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Return on Investment in Sukuks u/s 151(1A) @ 12.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="return_on_investment_sukuks_12.5_percent_64330055" />
        </div>
    </div>
</div>

<!-- Return on Investment in Sukuks u/s 151(1A) @ 25% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Return on Investment in Sukuks u/s 151(1A) @ 25%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="return_on_investment_sukuks_25_percent_64330056" />
        </div>
    </div>
</div>

<!-- Return on investment in Sukuks to a Non-Resident u/s 152(1DB) @ 10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Return on investment in Sukuks to a Non-Resident u/s 152(1DB) @ 10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="return_on_investment_sukuks_non_resident_10_percent_64330061" />
        </div>
    </div>
</div>

<!-- Return on investment in Sukuks to a Non-Resident u/s 152(1DB) @ 12.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Return on investment in Sukuks to a Non-Resident u/s 152(1DB) @ 12.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="return_on_investment_sukuks_non_resident_12.5_percent_64330062" />
        </div>
    </div>
</div>

<!-- Return on investment in Sukuks to a Non-Resident u/s 152(1DB) @ 25% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Return on investment in Sukuks to a Non-Resident u/s 152(1DB) @ 25%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="return_on_investment_sukuks_non_resident_25_percent_64330063" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @5.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @5.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_5.5_percent_64010061" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @6% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @6%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_6_percent_64010062" />
        </div>
    </div>
</div>

<!-- Import u/s 148 @1.75% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import u/s 148 @1.75%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_1.75_percent_64010081" />
        </div>
    </div>
</div>

<!-- Import of Edible Oil u/s 148 @5.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import of Edible Oil u/s 148 @5.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_edible_oil_5.5_percent_64010161" />
        </div>
    </div>
</div>

<!-- Import of White Crystalline Sugar u/s 148 @0.25% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import of White Crystalline Sugar u/s 148 @0.25%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_sugar_0.25_percent_64010191" />
        </div>
    </div>
</div>

<!-- Import of Packing Material u/s 148 @5.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Import of Packing Material u/s 148 @5.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_packing_material_5.5_percent_64010181" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones u/s 148 up to 30$ @ Rs. 70 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones u/s 148 up to 30$ @ Rs. 70</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_up_to_30_64120045" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones u/s 148 exceeding 30$ up to 100$ @ Rs. 100 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones u/s 148 exceeding 30$ up to 100$ @ Rs. 100</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_30_to_100_64120046" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones u/s 148 exceeding 100$ up to 200$ @ Rs. 930 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones u/s 148 exceeding 100$ up to 200$ @ Rs. 930</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_100_to_200_64120047" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones u/s 148 exceeding 200$ up to 350$ @ Rs. 970 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones u/s 148 exceeding 200$ up to 350$ @ Rs. 970</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_200_to_350_64120048" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones u/s 148 exceeding 350$ up to 500$ @ Rs. 3000 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones u/s 148 exceeding 350$ up to 500$ @ Rs. 3000</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_350_to_500_64120049" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones u/s 148 exceeding 500$ @ Rs. 5200 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones u/s 148 exceeding 500$ @ Rs. 5200</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_exceeding_500_64120050" />
        </div>
    </div>
</div>


<!-- Dividend u/s 150 @7.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividend u/s 150 @7.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_7.5_percent_64030052" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones under CBU category u/s 148 exceeding 350$ up to 500$ @ Rs. 5000 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones under CBU category u/s 148 exceeding 350$ up to 500$ @ Rs. 5000</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_cbu_350_to_500_64120087" />
        </div>
    </div>
</div>

<!-- No. of imported mobile phones under CBU category u/s 148 exceeding 500$ @ Rs. 11500 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of imported mobile phones under CBU category u/s 148 exceeding 500$ @ Rs. 11500</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_import_mobile_cbu_exceeding_500_64120088" />
        </div>
    </div>
</div>

<!-- Dividend u/s 150 @15% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividend u/s 150 @15%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_15_percent_64030055" />
        </div>
    </div>
</div>

<!-- Person receiving dividend from a company where the company’s income is exempt from tax u/s 5 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Person receiving dividend from a company where the company’s income is exempt from tax u/s 5</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_exempt_company_64030090" />
        </div>
    </div>
</div>

<!-- If return on investment is exceeding 1 million on sukukh u/s 5AA -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">If return on investment is exceeding 1 million on sukukh u/s 5AA</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_return_on_investment_exceeding_1m_sukukh_64030091" />
        </div>
    </div>
</div>

<!-- If return on investment is not exceeding 1 million on sukukh u/s 5AA -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">If return on investment is not exceeding 1 million on sukukh u/s 5AA</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_return_on_investment_not_exceeding_1m_sukukh_64030092" />
        </div>
    </div>
</div>

<!-- Dividend to a Non-Resident covered under ADTT u/s 150 / u/s 5 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Dividend to a Non-Resident covered under ADTT u/s 150 / u/s 5</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_dividend_non_resident_adtt_64030099" />
        </div>
    </div>
</div>

<!-- Profit on debt from investment in Federal Government securities-under clause (20), Part III,Second Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on debt from investment in Federal Government securities-under clause (20), Part III,Second Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_profit_debt_federal_government_securities_64040053" />
        </div>
    </div>
</div>

<!-- Royalty / Fee for Technical Services to a Non-Resident u/s 152(1) / Division IV, Part I, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Royalty / Fee for Technical Services to a Non-Resident u/s 152(1) / Division IV, Part I, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_royalty_fee_technical_services_non_resident_64050051" />
        </div>
    </div>
</div>

<!-- Payment for Contracts for Construction, Assembly or Installation to a Non-Resident u/s 152(1A)(a) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Contracts for Construction, Assembly or Installation to a Non-Resident u/s 152(1A)(a) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_contracts_construction_non_resident_64050052" />
        </div>
    </div>
</div>

<!-- Profit on Debt u/s 151 u/c 5AB, Part II, Second Schedule (ATL @10%, non-ATL @20%) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on Debt u/s 151 u/c 5AB, Part II, Second Schedule (ATL @10%, non-ATL @20%)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_profit_debt_5ab_schedule_64040056" />
        </div>
    </div>
</div>

<!-- Payment for Services, Contracts to a Non-Resident u/s 152(1A)(b) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Services, Contracts to a Non-Resident u/s 152(1A)(b) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_services_contracts_non_resident_64050053" />
        </div>
    </div>
</div>

<!-- Fee for Advertisement Services to a Non-Resident u/s 152(1A)(c) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Advertisement Services to a Non-Resident u/s 152(1A)(c) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_fee_advertisement_services_non_resident_64050054" />
        </div>
    </div>
</div>

<!-- Tax deductible from non-residents on capital gains on debt instruments/Government securities invested through SCRA u/s 152(1D) /Division II, Part III,1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax deductible from non-residents on capital gains on debt instruments/Government securities invested through SCRA u/s 152(1D) /Division II, Part III,1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_tax_deductible_non_residents_gains_debt_instruments_152_1d_64060061" />
        </div>
    </div>
</div>

<!-- Tax deductible from non-residents on capital gains on disposal of debt instruments/Government securities/certificates invested through FCVA/NRVA u/s 152(1DA) /Division II, Part III,1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax deductible from non-residents on capital gains on disposal of debt instruments/Government securities/certificates invested through FCVA/NRVA u/s 152(1DA) /Division II, Part III,1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_tax_deductible_non_residents_gains_disposal_debt_instruments_152_1da_64050050" />
        </div>
    </div>
</div>

<!-- Insurance / Reinsurance Premium to a Non-Resident u/s 152(1AA) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Insurance / Reinsurance Premium to a Non-Resident u/s 152(1AA) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_insurance_reinsurance_premium_non_resident_152_1aa_64050055" />
        </div>
    </div>
</div>

<!-- Fee for Advertisement Services to a Non-Resident u/s 152(1AAA) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Advertisement Services to a Non-Resident u/s 152(1AAA) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_fee_advertisement_services_non_resident_152_1aaa_64050056" />
        </div>
    </div>
</div>

<!-- Royalty / Fee for offshore digital services to a Non-Resident u/s 152(1C) / Division IV, Part I, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Royalty / Fee for offshore digital services to a Non-Resident u/s 152(1C) / Division IV, Part I, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_royalty_fee_offshore_digital_services_non_resident_64050057" />
        </div>
    </div>
</div>

<!-- Payment to Non-resident u/s 152(2) for profit on debt / u/c (5A) @ 10%, Part II, 2nd Schedule -->
<div class="col-md-6">
    <div class-form-group row">
        <label class="col-sm-6 col-form-label">Payment to Non-resident u/s 152(2) for profit on debt / u/c (5A) @ 10%, Part II, 2nd Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_non_resident_profit_debt_5a_64050096" />
        </div>
    </div>
</div>

<!-- Payment for Other Services to a PE of a Non-Resident u/s 152(2A)(b) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Other Services to a PE of a Non-Resident u/s 152(2A)(b) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_other_services_pe_non_resident_64050095" />
        </div>
    </div>
</div>

<!-- Royalty / Fee for Technical Services to a Non-Resident covered under ADTT -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Royalty / Fee for Technical Services to a Non-Resident covered under ADTT</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_royalty_fee_technical_services_non_resident_adtt_64050097" />
        </div>
    </div>
</div>

<!-- Payment for Goods to a PE of a Non-Resident u/s 152(2A)(a) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods to a PE of a Non-Resident u/s 152(2A)(a) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_pe_non_resident_64050009" />
        </div>
    </div>
</div>

<!-- Payment for Goods, Services, Contracts, Rent, Capital Gains, etc. to a Non-Resident covered under ADTT -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods, Services, Contracts, Rent, Capital Gains, etc. to a Non-Resident covered under ADTT</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_services_adtt_non_resident_64050098" />
        </div>
    </div>
</div>

<!-- Payment for Contracts to a PE of a Non-Resident u/s 152(2A)(c) / Division II, Part III, 1st Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Contracts to a PE of a Non-Resident u/s 152(2A)(c) / Division II, Part III, 1st Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_contracts_pe_non_resident_64050012" />
        </div>
    </div>
</div>

<!-- Payment for foreign produced commercials to a Non-Resident u/s 152(1BA) @ 20% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for foreign produced commercials to a Non-Resident u/s 152(1BA) @ 20%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_foreign_produced_commercials_non_resident_64050100" />
        </div>
    </div>
</div>

<!-- Payment to a Non-Resident on disposal of Debt instruments /securities / certificates u/s 152(1DA) @10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment to a Non-Resident on disposal of Debt instruments /securities / certificates u/s 152(1DA) @10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_non_resident_disposal_debt_instruments_152_1da_64060354" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @0.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @0.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_153_1a_0_5_64060051" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_153_1a_1_64060052" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @1.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @1.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_153_1a_1_5_64060053" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @2.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @2.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_153_1a_2_5_64060055" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @0.25% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @0.25%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_153_1a_0_25_64060082" />
        </div>
    </div>
</div>

<!-- Payment for Goods u/s 153(1)(a) @4.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Goods u/s 153(1)(a) @4.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_goods_153_1a_4_5_64060059" />
        </div>
    </div>
</div>

<!-- Payment for Services u/s 153(1)(b) @0.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Services u/s 153(1)(b) @0.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_services_153_1b_0_5_64060151" />
        </div>
    </div>
</div>

<!-- Payment for Services u/s 153(1)(b) @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Services u/s 153(1)(b) @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_services_153_1b_1_64060152" />
        </div>
    </div>
</div>

<!-- Payment for Services u/s 153(1)(b) @1.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Services u/s 153(1)(b) @1.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_services_153_1b_1_5_64060153" />
        </div>
    </div>
</div>

<!-- Payment for Specified Services u/s 153(1)(b) @2% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Specified Services u/s 153(1)(b) @2%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_specified_services_153_1b_2_64060555" />
        </div>
    </div>
</div>

<!-- Payment for Specified Services u/s 153(1)(b) @3% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Specified Services u/s 153(1)(b) @3%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_specified_services_153_1b_3_64060156" />
        </div>
    </div>
</div>

<!-- Payment for Services u/s 153(1)(b) @10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Payment for Services u/s 153(1)(b) @10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="final_tax_payment_services_153_1b_10_64060170" />
        </div>
    </div>
</div>

<!-- Receipts from Contracts u/s 153(1)(c) @ 7% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts from Contracts u/s 153(1)(c) @ 7%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receipts_from_contracts_153_1_c_7_64060283" />
        </div>
    </div>
</div>

<!-- Receipts from Contracts u/s 153(1)(c) @7.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts from Contracts u/s 153(1)(c) @7.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receipts_from_contracts_153_1_c_7_5_64060265" />
        </div>
    </div>
</div>

<!-- Receipts from Contracts u/s 153(1)(c) @10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts from Contracts u/s 153(1)(c) @10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receipts_from_contracts_153_1_c_10_64060270" />
        </div>
    </div>
</div>

<!-- Fee for Export related Services u/s 153(2) @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Export related Services u/s 153(2) @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fee_export_related_services_153_2_1_64060352" />
        </div>
    </div>
</div>

<!-- Export Proceeds u/s 154(1) @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Export Proceeds u/s 154(1) @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="export_proceeds_154_1_1_64070054" />
        </div>
    </div>
</div>

<!-- Foreign Indenting Commission u/s 154A(1)(da) / Division IVA, Part III, First Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign Indenting Commission u/s 154A(1)(da) / Division IVA, Part III, First Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_indenting_commission_154a_1_da_64070151" />
        </div>
    </div>
</div>

<!-- Sale Proceeds of goods to exporter u/s 154(3) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sale Proceeds of goods to exporter u/s 154(3)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="sale_proceeds_goods_to_exporter_154_3_64070152" />
        </div>
    </div>
</div>

<!-- Sale Proceeds of of goods by industrial undertaking u/s 154(3A) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sale Proceeds of of goods by industrial undertaking u/s 154(3A)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="sale_proceeds_goods_by_industrial_undertaking_154_3a_64070153" />
        </div>
    </div>
</div>

<!-- Contract Payments to indirect exporter u/s 154(3B) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Contract Payments to indirect exporter u/s 154(3B)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="contract_payments_indirect_exporter_154_3b_64070154" />
        </div>
    </div>
</div>

<!-- Export Proceeds u/s 154(3C) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Export Proceeds u/s 154(3C)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="export_proceeds_154_3c_64070155" />
        </div>
    </div>
</div>

<!-- Prize on Prize Bond u/s 156 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Prize on Prize Bond u/s 156</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="prize_on_prize_bond_156_64090051" />
        </div>
    </div>
</div>

<!-- Winnings from Crossword Puzzle u/s 156 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Winnings from Crossword Puzzle u/s 156</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="winnings_from_crossword_puzzle_156_64090052" />
        </div>
    </div>
</div>

<!-- Winnings from Raffle u/s 156 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Winnings from Raffle u/s 156</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="winnings_from_raffle_156_64090053" />
        </div>
    </div>
</div>

<!-- Winnings from Lottery u/s 156 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Winnings from Lottery u/s 156</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="winnings_from_lottery_156_64090054" />
        </div>
    </div>
</div>

<!-- Winnings from Quiz u/s 156 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Winnings from Quiz u/s 156</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="winnings_from_quiz_156_64090055" />
        </div>
    </div>
</div>

<!-- Winnings from Sale Promotion u/s 156 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Winnings from Sale Promotion u/s 156</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="winnings_from_sale_promotion_156_64090056" />
        </div>
    </div>
</div>

<!-- Commission / Discount on petroleum products u/s 156A @12% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Commission / Discount on petroleum products u/s 156A @12%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="commission_discount_petroleum_products_156a_12_64090151" />
        </div>
    </div>
</div>

<!-- Attributable income from controlled foreign company u/s 109A @ 15% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Attributable income from controlled foreign company u/s 109A @ 15%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="attributable_income_controlled_foreign_company_109a_15_64120031" />
        </div>
    </div>
</div>

<!-- Brokerage / Commission u/s 233 @5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Brokerage / Commission u/s 233 @5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="brokerage_commission_233_5_64120060" />
        </div>
    </div>
</div>

<!-- Brokerage / Commission u/s 233 @8% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Brokerage / Commission u/s 233 @8%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="brokerage_commission_233_8_64120066" />
        </div>
    </div>
</div>

<!-- Brokerage / Commission u/s 233 @10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Brokerage / Commission u/s 233 @10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="brokerage_commission_233_10_64120070" />
        </div>
    </div>
</div>

<!-- Brokerage / Commission u/s 233 @12% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Brokerage / Commission u/s 233 @12%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="brokerage_commission_233_12_64120074" />
        </div>
    </div>
</div>

<!-- CNG Station Gas Bill u/s 234A -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">CNG Station Gas Bill u/s 234A</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="cng_station_gas_bill_234a_64130151" />
        </div>
    </div>
</div>

<!-- Tax collected u/s 235 from CNG station -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax collected u/s 235 from CNG station</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_collected_from_cng_station_64130152" />
        </div>
    </div>
</div>

<!-- Electricity Bill of Commercial Consumer u/s 235 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Electricity Bill of Commercial Consumer u/s 235</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="electricity_bill_commercial_consumer_235_64140051" />
        </div>
    </div>
</div>

<!-- Electricity Bill of Domestic Consumer u/s 235 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Electricity Bill of Domestic Consumer u/s 235</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="electricity_bill_domestic_consumer_235_64140053" />
        </div>
    </div>
</div>

<!-- Electricity Bill of Industrial Consumer u/s 235 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Electricity Bill of Industrial Consumer u/s 235</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="electricity_bill_industrial_consumer_235_64140052" />
        </div>
    </div>
</div>

<!-- Lease of rights to collect tolls u/s 236A(3) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Lease of rights to collect tolls u/s 236A(3)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="lease_of_rights_to_collect_tolls_236a3_64150102" />
        </div>
    </div>
</div>

<!-- Sales of certain petroleum products u/s 236HA -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Sales of certain petroleum products u/s 236HA</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="sales_of_certain_petroleum_products_236ha_64151653" />
        </div>
    </div>
</div>

<!-- Advance tax u/s 236K for Non-Resident Transferee -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Advance tax u/s 236K for Non-Resident Transferee</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="advance_tax_non_resident_transferee_64151952" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_64220050" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period does not exceed 1 year -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period does not exceed 1 year</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_1_year_64220058" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period exceed 1 year but does not exceed 2 years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period exceed 1 year but does not exceed 2 years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_2_years_64220059" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period exceed 2 years but does not exceed 3 years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period exceed 2 years but does not exceed 3 years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_3_years_64330058" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period exceed 3 years but does not exceed 4 years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period exceed 3 years but does not exceed 4 years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_4_years_64330059" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period exceeds 4 years but does not exceed 5 years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period exceeds 4 years but does not exceed 5 years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_5_years_64220060" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period exceeds 5 years but does not exceed 6 years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period exceeds 5 years but does not exceed 6 years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_6_years_64330064" />
        </div>
    </div>
</div>

<!-- Capital Gains on Immovable Property u/s 37(1A) where holding period exceeds 6 years -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Immovable Property u/s 37(1A) where holding period exceeds 6 years</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_immovable_property_37_1a_6_years_64330065" />
        </div>
    </div>
</div>

<!-- Capital Gains on Securities u/s 37A @0% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Securities u/s 37A @0%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_securities_37a_0_percent_64220151" />
        </div>
    </div>
</div>

<!-- Capital Gains on Securities u/s 37A @5% (PMEX/Cash Settled Securities) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Securities u/s 37A @5% (PMEX/Cash Settled Securities)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_securities_37a_5_percent_64220153" />
        </div>
    </div>
</div>

<!-- Capital Gains on Securities u/s 37A @7.5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Securities u/s 37A @7.5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_securities_37a_7_5_percent_64220157" />
        </div>
    </div>
</div>

<!-- Capital Gains on Securities u/s 37A @10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Securities u/s 37A @10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_securities_37a_10_percent_64220158" />
        </div>
    </div>
</div>

<!-- Capital Gains on Securities u/s 37A @12.5% (securities acquired before July 01, 2022 regardless of holding period) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Securities u/s 37A @12.5% (securities acquired before July 01, 2022 regardless of holding period)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_securities_37a_12_5_percent_64220155" />
        </div>
    </div>
</div>

<!-- Capital Gains on Securities u/s 37A @15% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital Gains on Securities u/s 37A @15%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="capital_gains_securities_37a_15_percent_64220156" />
        </div>
    </div>
</div>

<!-- Profit on Debt on National Savings Certificates including Defence Saving pertaining to previous years u/s 39(4A) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on Debt on National Savings Certificates including Defence Saving pertaining to previous years u/s 39(4A)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="profit_on_debt_national_savings_certificates_39_4a_64230052" />
        </div>
    </div>
</div>

<!-- Purchase of Locally Produced Edible Oil u/s 148(A) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Purchase of Locally Produced Edible Oil u/s 148(A)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="purchase_locally_produced_edible_oil_148a_64310053" />
        </div>
    </div>
</div>

<!-- Fee for Carriage Services by Oil Tanker u/c (43D), Part IV, 2nd Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Carriage Services by Oil Tanker u/c (43D), Part IV, 2nd Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fee_carriage_services_oil_tanker_43d_64320051" />
        </div>
    </div>
</div>

<!-- Fee for Goods Transport Contractor u/c (43E), Part IV, 2nd Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Goods Transport Contractor u/c (43E), Part IV, 2nd Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fee_goods_transport_contractor_43e_64320053" />
        </div>
    </div>
</div>

<!-- Receipts from Shipping Business of a Non-Resident Person u/s 7 -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts from Shipping Business of a Non-Resident Person u/s 7</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receipts_shipping_business_non_resident_7_64310065" />
        </div>
    </div>
</div>

<!-- Receipts from Shipping Business of a resident person u/s 7A -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts from Shipping Business of a resident person u/s 7A</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receipts_shipping_business_resident_7a_64310055" />
        </div>
    </div>
</div>

<!-- Profit on debt u/s 7B (amount not exceeding 5 million) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Profit on debt u/s 7B (amount not exceeding 5 million)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="profit_on_debt_7b_64310056" />
        </div>
    </div>
</div>

<!-- Fee for Transport Services outside Pakistan u/c (3), Part II, 2nd Sch @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Transport Services outside Pakistan u/c (3), Part II, 2nd Sch @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fee_transport_services_outside_pakistan_3_64310061" />
        </div>
    </div>
</div>

<!-- Fee for Advertising services by electronic and print media outside Pakistan u/c (3), Part II, 2nd Sch @0.75% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Advertising services by electronic and print media outside Pakistan u/c (3), Part II, 2nd Sch @0.75%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fee_advertising_services_outside_pakistan_3_64310062" />
        </div>
    </div>
</div>

<!-- Fee for Other Services outside Pakistan u/c (3), Part II, 2nd Sch @5% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fee for Other Services outside Pakistan u/c (3), Part II, 2nd Sch @5%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fee_other_services_outside_pakistan_3_64310063" />
        </div>
    </div>
</div>

<!-- Receipts for Contracts outside Pakistan u/c (3), Part II, 2nd Schedule @ 3.75% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Receipts for Contracts outside Pakistan u/c (3), Part II, 2nd Schedule @ 3.75%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="receipts_contracts_outside_pakistan_3_64310071" />
        </div>
    </div>
</div>

<!-- Tax on business income of builders u/s 7C (advance tax installments paid under Rule 13S) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax on business income of builders u/s 7C (advance tax installments paid under Rule 13S)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_business_income_builders_7c_64310072" />
        </div>
    </div>
</div>

<!-- Tax Liability u/s 100D Read with Rule 10 of Eleventh Schedule for Builders/Developers -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax Liability u/s 100D Read with Rule 10 of Eleventh Schedule for Builders/Developers</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_liability_100d_64310066" />
        </div>
    </div>
</div>

<!-- Tax on Income of Cotton Ginners u/c 17, Part III, 2nd Schedule (Cotton ginning and oil milling activity only) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax on Income of Cotton Ginners u/c 17, Part III, 2nd Schedule (Cotton ginning and oil milling activity only)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_income_cotton_ginners_17_64330060" />
        </div>
    </div>
</div>

<!-- Tax on business income of developers u/s 7D (advance tax installments paid under Rule 13S) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax on business income of developers u/s 7D (advance tax installments paid under Rule 13S)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_business_income_developers_7d_64310073" />
        </div>
    </div>
</div>

<!-- Transport Monetization for Government Servants (after deduction of driver's salary) u/c (27), Part II, 2nd Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Transport Monetization for Government Servants (after deduction of driver's salary) u/c (27), Part II, 2nd Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="transport_monetization_government_servants_27_64210051" />
        </div>
    </div>
</div>

<!-- Flying / Submarine Allowance (not exceeding basic pay) u/c (1), Part III, 2nd Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Flying / Submarine Allowance (not exceeding basic pay) u/c (1), Part III, 2nd Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="flying_submarine_allowance_basic_pay_1_64210052" />
        </div>
    </div>
</div>

<!-- Allowance to Pilots (exceeding basic pay) u/c (1AA), Part III, 2nd Schedule -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Allowance to Pilots (exceeding basic pay) u/c (1AA), Part III, 2nd Schedule</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="allowance_pilots_exceeding_basic_pay_1aa_64210053" />
        </div>
    </div>
</div>

<!-- Average Rate of tax for Calculation of employment termination benefits (0% To 100%) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Average Rate of tax for Calculation of employment termination benefits (0% To 100%)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="average_rate_tax_calculation_employment_termination_benefits_6421005401" />
        </div>
    </div>
</div>

<!-- Employment Termination Benefits u/s 12(6) Chargeable to Tax at Average Rate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Employment Termination Benefits u/s 12(6) Chargeable to Tax at Average Rate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="employment_termination_benefits_12_6_64210054" />
        </div>
    </div>
</div>

<!-- Average Rate of tax for Calculation of salary arrears (0% To 100%) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Average Rate of tax for Calculation of salary arrears (0% To 100%)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="average_rate_tax_calculation_salary_arrears_6421005601" />
        </div>
    </div>
</div>

<!-- Salary Arrears u/s 12(7) Chargeable to Tax at Relevant Rate -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Salary Arrears u/s 12(7) Chargeable to Tax at Relevant Rate</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="salary_arrears_12_7_64210056" />
        </div>
    </div>
</div>

<!-- Export of Services u/s 154A @ 0.25% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Export of Services u/s 154A @ 0.25%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="export_of_services_154a_025_64060290" />
        </div>
    </div>
</div>

<!-- Export of services u/s 154A @1% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Export of services u/s 154A @1%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="export_of_services_154a_1_64060285" />
        </div>
    </div>
</div>

<!-- No. of Episodes of foreign-produced TV drama serial or play u/s 236CA (1) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">No. of Episodes of foreign-produced TV drama serial or play u/s 236CA (1)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="episodes_foreign_produced_drama_236ca_1_64150507" />
        </div>
    </div>
</div>

<!-- Foreign produced TV play (single episode) u/s 236CA (2) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Foreign produced TV play (single episode) u/s 236CA (2)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="foreign_produced_tv_play_single_episode_236ca_2_64150509" />
        </div>
    </div>
</div>

<!-- Total duration (in seconds) for advertisements starring foreign actor u/s 236CA (3) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total duration (in seconds) for advertisements starring foreign actor u/s 236CA (3)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_duration_advertisements_foreign_actor_236ca_3_64150510" />
        </div>
    </div>
</div>

<!-- Tax deduction on payments to persons engaged in international money transfer or cross border remittances u/s 152(1DC) / Division IV, Part I, 1st Schedule @ 10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax deduction on payments to persons engaged in international money transfer or cross border remittances u/s 152(1DC) / Division IV, Part I, 1st Schedule @ 10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_deduction_international_money_transfer_152_1dc_64210057" />
        </div>
    </div>
</div>

<!-- Tax deduction on payment to persons to card network company/payment gateway or any other persons/interbank financial telecommunication services u/s 152(1DD) / Division IV, Part I, 1st Schedule @ 10% -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Tax deduction on payment to persons to card network company/payment gateway or any other persons/interbank financial telecommunication services u/s 152(1DD) / Division IV, Part I, 1st Schedule @ 10%</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="tax_deduction_payment_card_network_company_152_1dd_64210058" />
        </div>
    </div>
</div>

<!-- Total Final / Fixed / Minimum / Average / Relevant / Reduced Tax -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Final / Fixed / Minimum / Average / Relevant / Reduced Tax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_final_fixed_minimum_average_relevant_reduced_tax_640001" />
        </div>
    </div>
</div>


<!-- Wealth Statement Main Heading -->
<div class="col-md-12">
    <h4>Wealth Statement</h4>
</div>

<!-- Personal Expenses -->
<div class="col-md-12">
    <h5>Personal Expenses</h5>
</div>

<!-- Rent -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rent</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_rent_7051" />
        </div>
    </div>
</div>

<!-- Rates / Taxes / Charge / Cess -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rates / Taxes / Charge / Cess</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_rates_taxes_charge_cess_7052" />
        </div>
    </div>
</div>

<!-- Vehicle Running / Maintenance -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Vehicle Running / Maintenance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_vehicle_running_maintenance_7055" />
        </div>
    </div>
</div>

<!-- Travelling -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Travelling</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_travelling_7056" />
        </div>
    </div>
</div>

<!-- Electricity -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Electricity</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_electricity_7058" />
        </div>
    </div>
</div>

<!-- Water -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Water</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_water_7059" />
        </div>
    </div>
</div>

<!-- Gas -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Gas</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_gas_7060" />
        </div>
    </div>
</div>

<!-- Telephone -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Telephone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_telephone_7061" />
        </div>
    </div>
</div>

<!-- Asset Insurance / Security -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Asset Insurance / Security</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_asset_insurance_security_7066" />
        </div>
    </div>
</div>

<!-- Medical -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Medical</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_medical_7070" />
        </div>
    </div>
</div>

<!-- Educational -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Educational</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_educational_7071" />
        </div>
    </div>
</div>

<!-- Club -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Club</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_club_7072" />
        </div>
    </div>
</div>

<!-- Functions / Gatherings -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Functions / Gatherings</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_functions_gatherings_7073" />
        </div>
    </div>
</div>

<!-- Donation, Zakat, Annuity, Profit on Debt, Life Insurance Premium, etc. -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Donation, Zakat, Annuity, Profit on Debt, Life Insurance Premium, etc.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_donation_zakat_annuity_profit_debt_7076" />
        </div>
    </div>
</div>

<!-- Other Personal / Household Expenses -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Other Personal / Household Expenses</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_other_personal_household_expenses_7087" />
        </div>
    </div>
</div>

<!-- Contribution in Expenses by Family Members -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Contribution in Expenses by Family Members</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_contribution_expenses_family_members_7088" />
        </div>
    </div>
</div>

<!-- Total Personal Expenses -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Personal Expenses</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wealth_statement_total_personal_expenses_7089" />
        </div>
    </div>
</div>

<!-- Personal Assets / Liabilities -->
<div class="col-md-12">
    <h5>Personal Assets / Liabilities</h5>
</div>

<!-- Agricultural Property -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Agricultural Property</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_agricultural_property_7001" />
        </div>
    </div>
</div>

<!-- Commercial, Industrial, Residential Property (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Commercial, Industrial, Residential Property (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_property_7002" />
        </div>
    </div>
</div>

<!-- Business Capital -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Business Capital</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_business_capital_7003" />
        </div>
    </div>
</div>

<!-- Equipment (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Equipment (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_equipment_7004" />
        </div>
    </div>
</div>

<!-- Animal (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Animal (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_animal_7005" />
        </div>
    </div>
</div>

<!-- Investment (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Investment (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_investment_7006" />
        </div>
    </div>
</div>

<!-- Debt (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Debt (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_debt_7007" />
        </div>
    </div>
</div>

<!-- Motor Vehicle (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Motor Vehicle (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_motor_vehicle_7008" />
        </div>
    </div>
</div>

<!-- Precious Possession -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Precious Possession</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_precious_possession_7009" />
        </div>
    </div>
</div>

<!-- Household Effect -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Household Effect</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_household_effect_7010" />
        </div>
    </div>
</div>

<!-- Personal Item -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Personal Item</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_personal_item_7011" />
        </div>
    </div>
</div>

<!-- Cash (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cash (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_non_business_cash_7012" />
        </div>
    </div>
</div>

<!-- Any Other Asset -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Any Other Asset</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_any_other_asset_7013" />
        </div>
    </div>
</div>

<!-- Assets in Others' Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Assets in Others' Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_assets_in_others_name_7014" />
        </div>
    </div>
</div>

<!-- Total Assets inside Pakistan -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Assets inside Pakistan</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_total_assets_inside_pakistan_7015" />
        </div>
    </div>
</div>

<!-- Assets held outside Pakistan -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Assets held outside Pakistan</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_assets_held_outside_pakistan_7016" />
        </div>
    </div>
</div>

<!-- Capital or voting rights in foreign company -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Capital or voting rights in foreign company</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_foreign_company_rights_7018" />
        </div>
    </div>
</div>

<!-- Total Assets held outside pakistan -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Assets held outside pakistan</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_assets_total_assets_outside_pakistan_7020" />
        </div>
    </div>
</div>

<!-- Total Assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_assets_7019" />
        </div>
    </div>
</div>

<!-- Liabilities -->
<div class="col-md-12">
    <h5>Liabilities</h5>
</div>

<!-- Credit (Non-Business) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Credit (Non-Business)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="liabilities_non_business_credit_7021" />
        </div>
    </div>
</div>

<!-- Total Liabilities -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Total Liabilities</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="total_liabilities_7029" />
        </div>
    </div>
</div>

<!-- Reconciliation of Net Assets -->
<div class="col-md-12">
    <h5>Reconciliation of Net Assets</h5>
</div>

<!-- Income Declared as per Return for the year subject to Normal Tax -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income Declared as per Return for the year subject to Normal Tax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="income_normal_tax_7031" />
        </div>
    </div>
</div>

<!-- Income Declared as per Return for the year Exempt from Tax -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Income Declared as per Return for the year Exempt from Tax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="income_exempt_tax_7032" />
        </div>
    </div>
</div>

<!-- ... (Repeat similar structures for other fields) -->

<!-- Net Assets Current Year -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Net Assets Current Year</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="net_assets_current_year_703001" />
        </div>
    </div>
</div>

<!-- Increase / Decrease in Assets -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Increase / Decrease in Assets</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="increase_decrease_assets_703003" />
        </div>
    </div>
</div>





    



</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

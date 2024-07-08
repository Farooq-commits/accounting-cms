@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Lead Info </h4>
         <p class="card-description">Client Details</p>

    
         <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="affiliate">Affiliate</label>
                    <input type="text" class="form-control" id="affiliate" name="affiliate">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="cnic">CNIC</label>
                    <input type="text" class="form-control" id="cnic" name="cnic">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="ntn">NTN</label>
                    <input type="text" class="form-control" id="ntn" name="ntn">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="contact_name">Contact Name</label>
                    <input type="text" class="form-control" id="contact_name" name="contact_name">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="iris_username">IRIS Username</label>
                    <input type="text" class="form-control" id="iris_username" name="iris_username">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="iris_password">IRIS Password</label>
                    <input type="password" class="form-control" id="iris_password" name="iris_password">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pta_username">PTA Username</label>
                    <input type="text" class="form-control" id="pta_username" name="pta_username">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pta_password">PTA Password</label>
                    <input type="password" class="form-control" id="pta_password" name="pta_password">
                </div>
            </div>
        </div>
        

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="business_name">Business/Employer Name</label>
                    <input type="text" class="form-control" id="business_name" name="business_name">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="business_phone">Business Phone</label>
                    <input type="text" class="form-control" id="business_phone" name="business_phone">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="work_type">Type of Work/Business</label>
                    <input type="text" class="form-control" id="work_type" name="work_type">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="secp_username">SECP User Name</label>
                    <input type="text" class="form-control" id="secp_username" name="secp_username">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="secp_password">SECP Password</label>
                    <input type="password" class="form-control" id="secp_password" name="secp_password">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pseb_username">PSEB User Name</label>
                    <input type="text" class="form-control" id="pseb_username" name="pseb_username">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pseb_password">PSEB Password</label>
                    <input type="password" class="form-control" id="pseb_password" name="pseb_password">
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="lead_date">Lead Date</label>
                    <input type="date" class="form-control" id="lead_date" name="lead_date">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="lead_source">Lead Source</label>
                    <input type="text" class="form-control" id="lead_source" name="lead_source">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="follow_up_datetime">Follow up Date/Time</label>
                    <input type="datetime-local" class="form-control" id="follow_up_datetime" name="follow_up_datetime">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="follow_up_type">Type of Follow up</label>
                    <input type="text" class="form-control" id="follow_up_type" name="follow_up_type">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="retainer_payment">Retainer/Advance Payment</label>
                    <input type="number" step="0.01" class="form-control" id="retainer_payment" name="retainer_payment">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="payment_date">Date of Payment</label>
                    <input type="date" class="form-control" id="payment_date" name="payment_date">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="invoice_date">Invoice Date</label>
                    <input type="date" class="form-control" id="invoice_date" name="invoice_date">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="balance_due">Balance Due</label>
                    <input type="number" step="0.01" class="form-control" id="balance_due" name="balance_due">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="balance_due_date">Balance Due Date</label>
                    <input type="date" class="form-control" id="balance_due_date" name="balance_due_date">
                </div>
            </div>
        </div>
        
        <br>
        <p class="card-description">Individual Services</p> 

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="ntn_registration_indv" value="NTN Registration INDV[250]">
                        <label class="form-check-label" for="ntn_registration_indv">
                            NTN Registration INDV
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="ntn_registration_self_employed" value="NTN registration Self Employed[5000]">
                        <label class="form-check-label" for="ntn_registration_self_employed">
                            NTN registration Self Employed
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="password_recovery" value="Password Recovery[1000+]">
                        <label class="form-check-label" for="password_recovery">
                            Password Recovery
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="no_income" value="No Income[1000]">
                        <label class="form-check-label" for="no_income">
                            No Income
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="insurance_agent_new" value="Insurance Agent - New - To be trained - Commissions Only[1000]">
                        <label class="form-check-label" for="insurance_agent_new">
                            Insurance Agent - New - To be trained - Commissions Only
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="insurance_agent_with_code" value="Insurance Agent - With Code - Commissions Only[2000]">
                        <label class="form-check-label" for="insurance_agent_with_code">
                            Insurance Agent - With Code - Commissions Only
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="commission_plus_salary" value="Commission Plus Salary[3500]">
                        <label class="form-check-label" for="commission_plus_salary">
                            Commission Plus Salary
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="commissions_plus_1_pension" value="Commissions Plus 1 Pension[3000]">
                        <label class="form-check-label" for="commissions_plus_1_pension">
                            Commissions Plus 1 Pension
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="commission_plus_self_employment" value="Commission Plus Self Emplyment[6000]">
                        <label class="form-check-label" for="commission_plus_self_employment">
                            Commission Plus Self Emplyment
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="pension_1_pension_only" value="Pension - 1 Pension Only[2000]">
                        <label class="form-check-label" for="pension_1_pension_only">
                            Pension - 1 Pension Only
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="each_additional_pension" value="Each Additional Pension[1000]">
                        <label class="form-check-label" for="each_additional_pension">
                            Each Additional Pension
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="pension_plus_salary" value="Pension Plus Salary[3500]">
                        <label class="form-check-label" for="pension_plus_salary">
                            Pension Plus Salary
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="pension_plus_self_employment" value="Pension Plus Self Employment[6000]">
                        <label class="form-check-label" for="pension_plus_self_employment">
                            Pension Plus Self Employment
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="salaried_employee_salary_only" value="Salaried Employee Salary Only[2500]">
                        <label class="form-check-label" for="salaried_employee_salary_only">
                            Salaried Employee Salary Only
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="salary_plus_self_employment" value="Salary Plus Self Employment[6000]">
                        <label class="form-check-label" for="salary_plus_self_employment">
                            Salary Plus Self Employment
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="rental_income_only" value="Rental Income ONLY[2500]">
                        <label class="form-check-label" for="rental_income_only">
                            Rental Income ONLY
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="profit_from_debt_only" value="Profit from Debt ONLY[2500]">
                        <label class="form-check-label" for="profit_from_debt_only">
                            Profit from Debt ONLY
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="dividend_income_only" value="Dividend Income ONLY[2500]">
                        <label class="form-check-label" for="dividend_income_only">
                            Dividend Income ONLY
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="sole_proprietorship" value="Sole Proprietorship/Freelancer/Professional ONLY[5000]">
                        <label class="form-check-label" for="sole_proprietorship">
                            Sole Proprietorship/Freelancer/Professional ONLY
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="amended_return" value="Amended Return[5000]">
                        <label class="form-check-label" for="amended_return">
                            Amended Return
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="add_profit_on_debt" value="Add for Profit on Debt with Tax[500]">
                        <label class="form-check-label" for="add_profit_on_debt">
                            Add for Profit on Debt with Tax
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="add_dividend_income" value="Add for Dividend Income with Tax[500]">
                        <label class="form-check-label" for="add_dividend_income">
                            Add for Dividend Income with Tax
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="add_rental_income" value="Add for Rental Income with Tax[500]">
                        <label class="form-check-label" for="add_rental_income">
                            Add for Rental Income with Tax
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="add_capital_gains" value="Add for Capital Gains[500]">
                        <label class="form-check-label" for="add_capital_gains">
                            Add for Capital Gains
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="add_loan" value="Add for Loan[500]">
                        <label class="form-check-label" for="add_loan">
                            Add for Loan
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="add_bonds_certificates" value="Add for Bonds & Certificates[500]">
                        <label class="form-check-label" for="add_bonds_certificates">
                            Add for Bonds & Certificates
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="challan" value="Challan[0]">
                        <label class="form-check-label" for="challan">
                            Challan
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="wealth_statement" value="Wealth Statement w Tax[0]">
                        <label class="form-check-label" for="wealth_statement">
                            Wealth Statement w Tax
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        
        <br>
        <p class="card-description">Business Services (NTN Registration)</p> 

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="self_employed" value="Self Employed[5000]">
                        <label class="form-check-label" for="self_employed">
                            Self Employed
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="partnership_aop_company" value="Partnership/AOP/Company[10000]">
                        <label class="form-check-label" for="partnership_aop_company">
                            Partnership/AOP/Company
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <br>
        <p class="card-description">Other Business Tax Filing & Registration</p> 

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="password_recovery" value="Password Recovery[1000+]">
                        <label class="form-check-label" for="password_recovery">
                            Password Recovery
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="quarterly_salary_withholding_tax_filing" value="Quarterly Salary Withholding Tax Filing[5000]">
                        <label class="form-check-label" for="quarterly_salary_withholding_tax_filing">
                            Quarterly Salary Withholding Tax Filing
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="gst_pst_registration" value="GST/PST Registration[10000]">
                        <label class="form-check-label" for="gst_pst_registration">
                            GST/PST Registration
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="options" id="monthly_gst_pst_filing" value="Monthly GST/PST Filing[5000]">
                        <label class="form-check-label" for="monthly_gst_pst_filing">
                            Monthly GST/PST Filing
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <br>
        <p class="card-description">Accounting </p> 

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="fees" id="setup_fees" value="Set Up Fees[5000]">
                        <label class="form-check-label" for="setup_fees">
                            Set Up Fees
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="fees" id="monthly_service_fees" value="Montly Service Fees[5000]">
                        <label class="form-check-label" for="monthly_service_fees">
                            Montly Service Fees
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="fees" id="monthly_fees_per_transaction" value="Monthly Fees Per Transaction[100]">
                        <label class="form-check-label" for="monthly_fees_per_transaction">
                            Monthly Fees Per Transaction
                        </label>
                    </div>
                </div>
            </div>
        </div>

        
        <br>
        <p class="card-description">Business Set-Up & Employee Benefits  </p> 

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="business_setup_sole_proprietor" value="Business Set Up- Sole Proprietor[5000]">
                        <label class="form-check-label" for="business_setup_sole_proprietor">
                            Business Set Up- Sole Proprietor
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="business_setup_partnership_aop_company" value="Business Set Up Partnership/AOP/Company[20000]">
                        <label class="form-check-label" for="business_setup_partnership_aop_company">
                            Business Set Up Partnership/AOP/Company
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="employee_benefits_withholding" value="Employee Benefits with Withholding per Employee Monthly">
                        <label class="form-check-label" for="employee_benefits_withholding">
                            Employee Benefits with Withholding per Employee Monthly
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="pseb_pta_registration" value="PSEB/PTA Registration[20000]">
                        <label class="form-check-label" for="pseb_pta_registration">
                            PSEB/PTA Registration
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="ipo_trademark_patent_copyright" value="IPO-Trademark/Patent/Copyright[50000]">
                        <label class="form-check-label" for="ipo_trademark_patent_copyright">
                            IPO-Trademark/Patent/Copyright
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="annual_secp_filing" value="Annual SECP Filing[5000]">
                        <label class="form-check-label" for="annual_secp_filing">
                            Annual SECP Filing
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <br>
        <p class="card-description">Filing Annual Income Tax  Per Tax Year  </p> 

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="sole_proprietorship_freelancer_professional" value="Sole Proprietorship/Freelancer/Professional[5000]">
                        <label class="form-check-label" for="sole_proprietorship_freelancer_professional">
                            Sole Proprietorship/Freelancer/Professional
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="partnership_aop_company" value="Partnership/AOP//Company[10000]">
                        <label class="form-check-label" for="partnership_aop_company">
                            Partnership/AOP//Company
                        </label>
                    </div>
                </div>
            </div>
        </div>

         
        <br>
        <p class="card-description">Web Services  </p> 

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="set_up_fee" value="Set Up Fee[5000]">
                        <label class="form-check-label" for="set_up_fee">
                            Set Up Fee
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="logo" value="Logo[5000]">
                        <label class="form-check-label" for="logo">
                            Logo
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="domain_name" value="Domain Name[5000]">
                        <label class="form-check-label" for="domain_name">
                            Domain Name
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="ssl" value="SSL[2500]">
                        <label class="form-check-label" for="ssl">
                            SSL
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="privacy_protection" value="Privacy Protection[2500]">
                        <label class="form-check-label" for="privacy_protection">
                            Privacy Protection
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="hosting_monthly" value="Hosting-Monthly[2500]">
                        <label class="form-check-label" for="hosting_monthly">
                            Hosting-Monthly
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="social_media_icons" value="Social Media Icons[1000]">
                        <label class="form-check-label" for="social_media_icons">
                            Social Media Icons
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="chat_bot" value="Chat Bot[5000]">
                        <label class="form-check-label" for="chat_bot">
                            Chat Bot
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="favicon" value="Favicon[1000]">
                        <label class="form-check-label" for="favicon">
                            Favicon
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="google_search_console" value="Google Search Console[1000]">
                        <label class="form-check-label" for="google_search_console">
                            Google Search Console
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="google_analytics" value="Google Analytics[1000]">
                        <label class="form-check-label" for="google_analytics">
                            Google Analytics
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="facebook_pixel" value="Facebook Pixel[1000]">
                        <label class="form-check-label" for="facebook_pixel">
                            Facebook Pixel
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="customer_research" value="Each Customer Research & Analysis[5000]">
                        <label class="form-check-label" for="customer_research">
                            Each Customer Research & Analysis
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="design_development" value="Design & Development Per Page[2500]">
                        <label class="form-check-label" for="design_development">
                            Design & Development Per Page
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="design_pages">Number of Pages</label>
                    <input type="number" class="form-control" id="design_pages" name="design_pages">
                </div>
                <div class="form-group">
                    <label for="design_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="design_total_cost" name="design_total_cost">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="seo_content" value="SEO Optimized Content Per Page[2500]">
                        <label class="form-check-label" for="seo_content">
                            SEO Optimized Content Per Page
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="seo_pages">Number of Pages</label>
                    <input type="number" class="form-control" id="seo_pages" name="seo_pages">
                </div>
                <div class="form-group">
                    <label for="seo_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="seo_total_cost" name="seo_total_cost">
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="landing_page" value="Landing Page[10000]">
                        <label class="form-check-label" for="landing_page">
                            Landing Page
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="social_media_creation" value="Social Media Page Creation/Per Platform[2500]">
                        <label class="form-check-label" for="social_media_creation">
                            Social Media Page Creation/Per Platform
                        </label>
                    </div>
                    <label for="num_platforms">Number of Platforms</label>
                    <input type="number" class="form-control" id="num_platforms" name="num_platforms">
                    <label for="platform_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="platform_total_cost" name="platform_total_cost">
                </div>
                <br>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="social_media_post" value="Each Social Media Post Creation & Posting[5000]">
                        <label class="form-check-label" for="social_media_post">
                            Each Social Media Post Creation & Posting
                        </label>
                    </div>
                    <br>
                    <label for="num_posts">Number of Posts per platform</label>
                    <input type="number" class="form-control" id="num_posts" name="num_posts">
                    <br>
                    <label for="posts_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="posts_total_cost" name="posts_total_cost">
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="seo_blog" value="Each Posted SEO Optimized Blog per 100 words[1000]">
                        <label class="form-check-label" for="seo_blog">
                            Each Posted SEO Optimized Blog per 100 words
                        </label>
                    </div>
                    <label for="num_blogs">Number of Blogs</label>
                    <input type="number" class="form-control" id="num_blogs" name="num_blogs">
                    <br>
                    <label for="blogs_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="blogs_total_cost" name="blogs_total_cost">
                </div>
            </div>
            <br>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="non_paid_backlink" value="Each Non Paid BackLink[500]">
                        <label class="form-check-label" for="non_paid_backlink">
                            Each Non Paid BackLink
                        </label>
                    </div>
                    <label for="num_backlinks">Number of Backlinks</label>
                    <input type="number" class="form-control" id="num_backlinks" name="num_backlinks">
                    <br>
                    <label for="backlinks_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="backlinks_total_cost" name="backlinks_total_cost">
                </div>
                <br>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="facebook_ad_campaign" value="Monthly Facebook Social Media Paid Ad Campaign[20000]">
                        <label class="form-check-label" for="facebook_ad_campaign">
                            Monthly Facebook Social Media Paid Ad Campaign
                        </label>
                    </div>
                    <label for="num_campaigns">Number of Campaigns</label>
                    <input type="number" class="form-control" id="num_campaigns" name="num_campaigns">
                    <br>
                    <label for="campaigns_total_cost">Total Cost</label>

                    <input type="number" class="form-control" id="campaigns_total_cost" name="campaigns_total_cost">
                </div>
                <br>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="google_ppc" value="Google PPC Search Ad Monthly Fee[25000]">
                        <label class="form-check-label" for="google_ppc">
                            Google PPC Search Ad Monthly Fee
                        </label>
                    </div>
                </div>
            </div>
            <br>
            <div class="col-md-4">
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="monthly_seo" value="Monthly SEO Per Page[2500]">
                        <label class="form-check-label" for="monthly_seo">
                            Monthly SEO Per Page
                        </label>
                    </div>
                    <br>
                    <label for="num_seo_pages">Number of pages</label>
                    <input type="number" class="form-control" id="num_seo_pages" name="num_seo_pages">
                    <br>
                    <label for="seo_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="seo_total_cost" name="seo_total_cost">
                </div>
                <br>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="services" id="monthly_maintenance" value="Monthly Website Maintenance Per Page[2000]">
                        <label class="form-check-label" for="monthly_maintenance">
                            Monthly Website Maintenance Per Page
                        </label>
                    </div>
                    <label for="num_maintenance_pages">Number of pages</label>
                    <input type="number" class="form-control" id="num_maintenance_pages" name="num_maintenance_pages">
                    <br>
                    <label for="maintenance_total_cost">Total Cost</label>
                    <input type="number" class="form-control" id="maintenance_total_cost" name="maintenance_total_cost">
                </div>
            </div>
        </div>
        


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</div></div>

</form>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

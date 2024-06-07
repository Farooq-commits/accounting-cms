@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Obamacare/')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Agreements </h4>
         <p class="card-description">Agreements Info </p>


        <div class="row">
             
            <div class="col-md-6">
                <!-- Agree to Allow Marketplace to Use Income Data Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">To make it easier to determine my eligibility for help paying for coverage in future years, I agree to allow the Marketplace to use my income data, including information from tax returns, for the next 5 years. The Marketplace will send me a notice, let me make any changes, and I can opt out at any time.</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="agree_marketplace_use_income_data">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Eligibility Renewal Duration Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">How long would you like your eligibility to be renewed?</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="eligibility_renewal_duration">
                            <option value="" disabled selected>Select</option>
                            <option value="1_year">1 Year</option>
                            <option value="2_years">2 Years</option>
                            <option value="3_years">3 Years</option>
                            <option value="4_years">4 Years</option>
                            <option value="5_years">5 Years</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Understanding about Premium Tax Credit Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">I understand that I’m not eligible for a premium tax credit if I’m found eligible for other qualifying health coverage, like Medicaid, Children's Health Insurance Program (CHIP), or a job-based health plan. I also understand that if I become eligible for other qualifying health coverage, I must contact the Marketplace to end my Marketplace coverage and premium tax credit. If I don’t, the person who files taxes in my household may need to pay back my premium tax credit.</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="understand_premium_tax_credit">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Understanding about Tax Filing and Income Comparison Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">I understand that because the premium tax credit will be paid on my behalf to reduce the cost of health coverage for myself and/or my dependents:
                        I must file a federal income tax return for the 2024 tax year.
                        If I’m married at the end of 2024, I must file a joint income tax return with my spouse.
                        I also expect that:
                        No one else will be able to claim me as a dependent on their 2024 federal income tax return.
                        I’ll claim a personal exemption deduction on my 2024 federal income tax return for any individual listed on this application as my dependent who is enrolled in coverage through this Marketplace, and whose premium for coverage is paid in whole or in part by advance payments of the premium tax credit.
                        If any of the above changes:
                        I understand that it may impact my ability to get the premium tax credit.
                        I also understand that when I file my 2024 federal income tax return, the Internal Revenue Service (IRS) will compare the income on my tax return with the income on my application. I understand that if the income on my tax return is lower than the amount of income on my application, I may be eligible to get an additional premium tax credit amount. On the other hand, if the income on my tax return is higher than the amount of income on my application, I may owe additional federal income tax.
                    </label>
                    <div class="col-sm-12">
                        <select class="form-control" name="understand_tax_filing">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Acknowledge Information Change Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">I know that I must tell the program I’ll be enrolled in if information I listed on this application changes. I know I can make changes in my Marketplace account or by calling the Marketplace Call Center at 1-800-318-2596 (TTY: 1-855-889-4325). I know a change in my information could affect eligibility for member(s) of my household.</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="acknowledge_info_change">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Automatic Termination of Marketplace Plan Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">If anyone on your application is enrolled in Marketplace coverage and is also found to have Medicare coverage, the Marketplace will automatically end their Marketplace plan coverage. They will get a notice before Marketplace terminates their coverage in case they need to keep it or make changes. During all the months of overlapping coverage, they're responsible for paying the full cost for the Marketplace plan premium and covered services.</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="automatic_termination_medicare">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Signing Under Penalty of Perjury Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">I’m signing this application under penalty of perjury, which means I’ve provided true answers to all of the questions to the best of my knowledge. I know I may be subject to penalties under federal law if I intentionally provide false information.</label>
                    <div class="col-sm-12">
                        <select class="form-control" name="signing_perjury">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Electronic Signature Field -->
                <div class="form-group row">
                    <label class="col-sm-12 col-form-label">Type your full name below to sign electronically</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control" name="electronic_signature" />
                    </div>
                </div>
            </div>
            
            
        </div>
        {{-- div end --}}

<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Next </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

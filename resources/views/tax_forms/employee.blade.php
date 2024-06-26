@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Employee/Benefits')}}" method="Post" enctype="multipart/form-data">
@csrf

    <div class="card my-2" >

        @if ($errors->any())
        <div class="col-md-12">
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card-body" id="Step1" style="display: block">

        <h4 class="card-title">Employee Benefits </h4>

          <br>
        
        <!-- Personal and Business Information Section -->
        <div class="row" id="personal-business-info-section">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="your_name">Your Name</label>
                    <input required type="text" class="form-control" name="your_name" id="your_name">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="your_email">Your Email</label>
                    <input required ="email" class="form-control" name="your_email" id="your_email">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="your_phone">Your Phone</label>
                    <input type="number" class="form-control" name="your_phone" id="your_phone">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="business_name">Business Name</label>
                    <input type="text" class="form-control" name="business_name" id="business_name">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="business_phone">Business Phone</label>
                    <input type="text" class="form-control" name="business_phone" id="business_phone">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="your_position">Your Position</label>
                    <input type="text" class="form-control" name="your_position" id="your_position">
                </div>
            </div>
        </div>


        


<br>
<div class="col-12 grid-margin">
    <button type="button" id="btn1" class="btn btn-primary mr-2">Next </button>
</div>


    </div></div>

    {{-- step2 card --}}
    <div class="card" id="Step2" style="display: none">
        <div class="card-body">
            <h4 class="card-title">Step 2</h4>
            {{-- <p class="card-description"> </p> --}}

            <!-- Business Activity Section -->
            <div class="row" id="business-activity-section">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="business_activity">Business Activity</label>
                        <input type="text" class="form-control" name="business_activity" id="business_activity">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="website_address">Website Address</label>
                        <input type="text" class="form-control" name="website_address" id="website_address">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="business_email">Business Email</label>
                        <input type="email" class="form-control" name="business_email" id="business_email">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="business_address">Business Address</label>
                        <input type="text" class="form-control" name="business_address" id="business_address">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="annual_turnover">What is your annual turn over?</label>
                        <input type="number" class="form-control" name="annual_turnover" id="annual_turnover">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="number_of_employees">Number of Employees</label>
                        <input type="number" class="form-control" name="number_of_employees" id="number_of_employees">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need Life & Health Coverage?</label>
                        <div>
                            <input type="radio" id="life_health_coverage_yes" name="life_health_coverage" value="yes">
                            <label for="life_health_coverage_yes">Yes</label>
                            <input type="radio" id="life_health_coverage_no" name="life_health_coverage" value="no">
                            <label for="life_health_coverage_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need Retirement//Pension Plans?</label>
                        <div>
                            <input type="radio" id="retirement_pension_plans_yes" name="retirement_pension_plans" value="yes">
                            <label for="retirement_pension_plans_yes">Yes</label>
                            <input type="radio" id="retirement_pension_plans_no" name="retirement_pension_plans" value="no">
                            <label for="retirement_pension_plans_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need Provident Fund//Gratuity?</label>
                        <div>
                            <input type="radio" id="provident_fund_gratuity_yes" name="provident_fund_gratuity" value="yes">
                            <label for="provident_fund_gratuity_yes">Yes</label>
                            <input type="radio" id="provident_fund_gratuity_no" name="provident_fund_gratuity" value="no">
                            <label for="provident_fund_gratuity_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need EOBI Management?</label>
                        <div>
                            <input type="radio" id="eobi_management_yes" name="eobi_management" value="yes">
                            <label for="eobi_management_yes">Yes</label>
                            <input type="radio" id="eobi_management_no" name="eobi_management" value="no">
                            <label for="eobi_management_no">No</label>
                        </div>
                    </div>
                </div>
            </div>




            <br>
            <div class="col-12 grid-margin">
                <button type="button" id="btn2" class="btn btn-primary mr-2">Next </button>
            </div>

        </div>
    </div>
    {{-- step2 card end --}}



    {{-- step3 card --}}
       <div class="card" id="Step3" style="display: none">
        <div class="card-body">
            <h4 class="card-title">Step 3</h4>
            {{-- <p class="card-description"> </p> --}}

        <!-- Assistance Section -->
            <div class="row" id="assistance-section">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need assistance with Payroll Management?</label>
                        <div>
                            <input type="radio" id="payroll_management_yes" name="payroll_management" value="yes">
                            <label for="payroll_management_yes">Yes</label>
                            <input type="radio" id="payroll_management_no" name="payroll_management" value="no">
                            <label for="payroll_management_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need Assistance with Sales Tax?</label>
                        <div>
                            <input type="radio" id="sales_tax_assistance_yes" name="sales_tax_assistance" value="yes">
                            <label for="sales_tax_assistance_yes">Yes</label>
                            <input type="radio" id="sales_tax_assistance_no" name="sales_tax_assistance" value="no">
                            <label for="sales_tax_assistance_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need assistance with Accounting?</label>
                        <div>
                            <input type="radio" id="accounting_assistance_yes" name="accounting_assistance" value="yes">
                            <label for="accounting_assistance_yes">Yes</label>
                            <input type="radio" id="accounting_assistance_no" name="accounting_assistance" value="no">
                            <label for="accounting_assistance_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need a Business Logo for your business?</label>
                        <div>
                            <input type="radio" id="business_logo_yes" name="business_logo" value="yes">
                            <label for="business_logo_yes">Yes</label>
                            <input type="radio" id="business_logo_no" name="business_logo" value="no">
                            <label for="business_logo_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Do you need assistance with Insurance?</label>
                        <div>
                            <input type="radio" id="insurance_assistance_yes" name="insurance_assistance" value="yes">
                            <label for="insurance_assistance_yes">Yes</label>
                            <input type="radio" id="insurance_assistance_no" name="insurance_assistance" value="no">
                            <label for="insurance_assistance_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need a professional business Email?</label>
                        <div>
                            <input type="radio" id="business_email_professional_yes" name="business_email_professional" value="yes">
                            <label for="business_email_professional_yes">Yes</label>
                            <input type="radio" id="business_email_professional_no" name="business_email_professional" value="no">
                            <label for="business_email_professional_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need a Website?</label>
                        <div>
                            <input type="radio" id="website_need_yes" name="website_need" value="yes">
                            <label for="website_need_yes">Yes</label>
                            <input type="radio" id="website_need_no" name="website_need" value="no">
                            <label for="website_need_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need Social Media Pages?</label>
                        <div>
                            <input type="radio" id="social_media_pages_yes" name="social_media_pages" value="yes">
                            <label for="social_media_pages_yes">Yes</label>
                            <input type="radio" id="social_media_pages_no" name="social_media_pages" value="no">
                            <label for="social_media_pages_no">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Need assistance with Digital Marketing?</label>
                        <div>
                            <input type="radio" id="digital_marketing_assistance_yes" name="digital_marketing_assistance" value="yes">
                            <label for="digital_marketing_assistance_yes">Yes</label>
                            <input type="radio" id="digital_marketing_assistance_no" name="digital_marketing_assistance" value="no">
                            <label for="digital_marketing_assistance_no">No</label>
                        </div>
                    </div>
                </div>
            </div>




            <br>
            <div class="col-12 grid-margin">
                <button type="submit" id="btn3" class="btn btn-primary mr-2">Submit </button>
            </div>

        </div>
    </div>
    {{-- step3 card end --}}


</form>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
        $("#btn1").click(function() {
            $("#Step1").hide();
            $("#Step2").show();
        });

        $("#btn2").click(function() {
            $("#Step2").hide();
            $("#Step3").show();
        });

    });
</script>


@endsection

@extends('admin_frontend.master')
@section('content')


<div class="content-wrapper">
    <form action="{{ url('Accounting/Form')}}" method="Post" enctype="multipart/form-data">
        @csrf

        <div class="card my-2">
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

                <h4 class="card-title">Accounting Form </h4>

                <br>


                <!-- Personal and Business Information Section -->
                <div class="row" id="personal-business-info-section">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="your_name">Your Name</label>
                            <input  type="text" class="form-control" name="your_name" id="your_name">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="your_email">Your Email</label>
                            <input  type="email" class="form-control" name="your_email" id="your_email">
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


            </div>
        </div>

        {{-- step2 card --}}
        <div class="card" id="Step2" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Step 2</h4>
                {{-- <p class="card-description"> </p> --}}


                <!-- Business Information Section -->
                <div class="row" id="business-info-section">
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
                            <input type="number" class="form-control" name="number_of_employees"
                                id="number_of_employees">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_of_invoices">Number of Invoices</label>
                            <input type="number" class="form-control" name="number_of_invoices" id="number_of_invoices">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_of_receipts">Number of Receipts</label>
                            <input type="number" class="form-control" name="number_of_receipts" id="number_of_receipts">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="estimated_transactions">Estimated Number of Transactions</label>
                            <input type="number" class="form-control" name="estimated_transactions"
                                id="estimated_transactions">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Any Accounting System in place?</label>
                            <div>
                                <input type="radio" id="accounting_system_yes" name="accounting_system" value="yes"
                                    onclick="toggleAccountingSystemFields(true)">
                                <label for="accounting_system_yes">Yes</label>
                                <input type="radio" id="accounting_system_no" name="accounting_system" value="no"
                                    onclick="toggleAccountingSystemFields(false)">
                                <label for="accounting_system_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" id="accounting-system-type-field" style="display: none;">
                        <div class="form-group">
                            <label for="accounting_system_type">If yes, what type?</label>
                            <input type="text" class="form-control" name="accounting_system_type"
                                id="accounting_system_type">
                        </div>
                    </div>
                </div>

                <script>
                    function toggleAccountingSystemFields(show) {
                    var field = document.getElementById('accounting-system-type-field');
                    field.style.display = show ? 'block' : 'none';
                }
                </script>




                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn12" class="btn btn-info mr-2">Back </button>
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
                                <input type="radio" id="sales_tax_yes" name="sales_tax" value="yes">
                                <label for="sales_tax_yes">Yes</label>
                                <input type="radio" id="sales_tax_no" name="sales_tax" value="no">
                                <label for="sales_tax_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Need assistance with Employee benefits?</label>
                            <div>
                                <input type="radio" id="employee_benefits_yes" name="employee_benefits" value="yes">
                                <label for="employee_benefits_yes">Yes</label>
                                <input type="radio" id="employee_benefits_no" name="employee_benefits" value="no">
                                <label for="employee_benefits_no">No</label>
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
                                <input type="radio" id="insurance_yes" name="insurance" value="yes">
                                <label for="insurance_yes">Yes</label>
                                <input type="radio" id="insurance_no" name="insurance" value="no">
                                <label for="insurance_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Need a professional business Email?</label>
                            <div>
                                <input type="radio" id="business_email_yes" name="professional_business_email"
                                    value="yes">
                                <label for="business_email_yes">Yes</label>
                                <input type="radio" id="business_email_no" name="professional_business_email"
                                    value="no">
                                <label for="business_email_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Need a Website?</label>
                            <div>
                                <input type="radio" id="website_yes" name="website" value="yes">
                                <label for="website_yes">Yes</label>
                                <input type="radio" id="website_no" name="website" value="no">
                                <label for="website_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Need Social Media Pages?</label>
                            <div>
                                <input type="radio" id="social_media_yes" name="social_media" value="yes">
                                <label for="social_media_yes">Yes</label>
                                <input type="radio" id="social_media_no" name="social_media" value="no">
                                <label for="social_media_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Need assistance with Digital Marketing?</label>
                            <div>
                                <input type="radio" id="digital_marketing_yes" name="digital_marketing" value="yes">
                                <label for="digital_marketing_yes">Yes</label>
                                <input type="radio" id="digital_marketing_no" name="digital_marketing" value="no">
                                <label for="digital_marketing_no">No</label>
                            </div>
                        </div>
                    </div>
                </div>




                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn13" class="btn btn-info mr-2">Back </button>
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
        // back condition
        $("#btn12").click(function() {
            $("#Step2").hide();
            $("#Step1").show();
        });
        $("#btn13").click(function() {
            $("#Step3").hide();
            $("#Step2").show();
        });


    });
    </script>


    @endsection
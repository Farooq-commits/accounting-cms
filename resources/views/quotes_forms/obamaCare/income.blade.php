@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Obamacare/additional')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Income </h4>
         <p class="card-description">Income Info</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Income Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does the household member currently get any income?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="income_status">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Income Type Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Select an income type</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="income_type">
                            <option value="" disabled selected>Select</option>
                            <option value="salary">Salary</option>
                            <option value="hourly">Hourly</option>
                            <option value="commission">Commission</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Employer Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Employer name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="employer_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Type of Work Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Type of Work</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="type_of_work" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Phone Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone number</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="employer_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Amount Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Amount</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="income_amount" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- How Often Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How Often</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="income_frequency">
                            <option value="" disabled selected>Select</option>
                            <option value="weekly">Weekly</option>
                            <option value="biweekly">Biweekly</option>
                            <option value="monthly">Monthly</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Employer Street Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Employer street address</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="employer_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Deductions Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does the household member have any deductions for 2024?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="deductions_status">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Expense Type Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Select an expense type</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="expense_type">
                            <option value="" disabled selected>Select</option>
                            <option value="medical">Medical</option>
                            <option value="education">Education</option>
                            <option value="housing">Housing</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Other Deduction Type Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Other deduction type</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="other_deduction_type" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Deduction Amount Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Amount</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="deduction_amount" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Deduction Frequency Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How often</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="deduction_frequency">
                            <option value="" disabled selected>Select</option>
                            <option value="weekly">Weekly</option>
                            <option value="biweekly">Biweekly</option>
                            <option value="monthly">Monthly</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Income Calculation Confirmation Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Based on what you entered, this household member's income minus any deductions for 2024 will be about $36,000.00. Is this correct?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="income_confirmation">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            
         </div>


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Next </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

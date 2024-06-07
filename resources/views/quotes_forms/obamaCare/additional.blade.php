@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Obamacare/Agreements')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Additional  </h4>
         <p class="card-description">Additional questions</p>


         <div class="row">
            <div class="col-md-6">
                <!-- Disability or Mental Health Condition Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="disability_condition" id="disability_condition">
                            <label class="form-check-label" for="disability_condition">
                                Do any of these people have a disability or mental health condition that limits their ability to work, attend school, or take care of their daily needs?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Need Help with Daily Activities Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="help_with_daily_activities" id="help_with_daily_activities">
                            <label class="form-check-label" for="help_with_daily_activities">
                                Do any of these people need help with daily activities (like dressing or using the bathroom), or live in a medical facility or nursing home?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Medicaid or CHIP Coverage Ended Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="medicaid_chip_coverage_ended" id="medicaid_chip_coverage_ended">
                            <label class="form-check-label" for="medicaid_chip_coverage_ended">
                                Did any of these people have Medicaid or Children's Health Insurance Program (CHIP) coverage that ended between the past 9 months or is going to end between the next 9 months?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Not Eligible for Medicaid or CHIP Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="not_eligible_medicaid_chip" id="not_eligible_medicaid_chip">
                            <label class="form-check-label" for="not_eligible_medicaid_chip">
                                Were any of these people found not eligible for Medicaid or Children's Health Insurance Program (CHIP) in the past 90 days?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Not Eligible for Medicaid or CHIP Based on Immigration Status Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="not_eligible_immigration_status" id="not_eligible_immigration_status">
                            <label class="form-check-label" for="not_eligible_immigration_status">
                                Were any of these people found not eligible for Medicaid or Children's Health Insurance Program (CHIP) based on immigration status since 2019?
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Currently Enrolled in Health Coverage Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="enrolled_health_coverage" id="enrolled_health_coverage">
                            <label class="form-check-label" for="enrolled_health_coverage">
                                Is the household member currently enrolled in health coverage?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Health Coverage Ending in Next 2 Months Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="health_coverage_ending" id="health_coverage_ending">
                            <label class="form-check-label" for="health_coverage_ending">
                                Will the household member's current health coverage end in the next 2 months?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Individual Coverage HRA Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="individual_coverage_HRA" id="individual_coverage_HRA">
                            <label class="form-check-label" for="individual_coverage_HRA">
                                Do any of these people have an individual coverage HRA (ICHRA) through their job, or through the job of another person like a spouse or parent?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Offered Individual Coverage HRA Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="offered_individual_coverage_HRA" id="offered_individual_coverage_HRA">
                            <label class="form-check-label" for="offered_individual_coverage_HRA">
                                Have any of these people been offered an individual coverage HRA (ICHRA) they haven't yet accepted through their job, or through the job of another person, like a spouse or parent?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Ability to Use HRA in Next 2 Months Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ability_to_use_HRA" id="ability_to_use_HRA">
                            <label class="form-check-label" for="ability_to_use_HRA">
                                In the next 2 months, will the household member be able to use this HRA?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Employer Offering Individual Coverage HRA Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Which employer offered Nadia Iqbal an individual coverage HRA?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="employer_HRA" />
                    </div>
                </div>
            </div>
            
            
         </div>

         <div class="col-12 grid-margin">
            <button type="button" class="btn btn-primary mr-2" >Add Employer </button> 
         </div>

         <p class="card-description">Additional questions</p>

         <div class="row">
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
                <!-- Employees Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Who works for this employer</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="employees" />
                    </div>
                </div>
            </div>

            <p class="card-description">ICHRA Information</p>
            
        
            
            <div class="col-md-6">
                <!-- ICHRA Start Date Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ICHRA Start Date</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="ichra_start_date" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- ICHRA End Date Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ICHRA End Date</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="ichra_end_date" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Maximum Reimbursement Amount Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What's the maximum self-only amount of reimbursement offered by employer?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="max_reimbursement_amount" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Reimbursement Frequency Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How often will Nadia Iqbal get this amount?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="reimbursement_frequency">
                            <option value="" disabled selected>Select</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="annually">Annually</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>

            
         </div>
         {{-- employee div end --}}

         <br>
         <p class="card-description">We may contact this person or department 
            for information about HRA offers.</p>

         <div class="row">
            <div class="col-md-6">
                <!-- First Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">First name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Middle Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Middle name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="middle_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Last Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Last name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Suffix Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Suffix (Optional)</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="suffix">
                            <option value="" disabled selected>Select</option>
                            <option value="jr">Jr</option>
                            <option value="sr">Sr</option>
                            <option value="ii">II</option>
                            <option value="iii">III</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Phone Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone number</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="phone_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Contact Email Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Contact email address</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="contact_email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Employer Identification Number (EIN) Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Employer Identification Number (EIN)</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ein" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Street Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Street address</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="street_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Suite Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Suite number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="suite_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- City Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- State Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">State</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Zip Code Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Zip code</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Offered Health Coverage through Own Job Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="offered_health_coverage" id="offered_health_coverage">
                            <label class="form-check-label" for="offered_health_coverage">
                                Will any of these people be offered health coverage through their own job?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Losing Qualifying Health Coverage Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="losing_health_coverage" id="losing_health_coverage">
                            <label class="form-check-label" for="losing_health_coverage">
                                Will anyone lose qualifying health coverage within the next 2 months?
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Life Changes Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Select any of the life changes that apply to any of the applicants.</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="life_changes">
                            <option value="" disabled selected>Select</option>
                            <option value="marriage">Marriage</option>
                            <option value="divorce">Divorce</option>
                            <option value="birth">Birth of Child</option>
                            <option value="adoption">Adoption of Child</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Offered ICHRA/QSEHRA Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="offered_ichra_qsehra" id="offered_ichra_qsehra">
                            <label class="form-check-label" for="offered_ichra_qsehra">
                                Have any of these people been offered an Individual Coverage Health Reimbursement Arrangement (ICHRA) or Qualified Small Employer Health Reimbursement Arrangement (QSEHRA) with a start date between the past 2 months and the next 2 months?
                            </label>
                        </div>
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

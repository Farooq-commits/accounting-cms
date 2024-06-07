@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('medicare/first')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== medicare start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Medicare </h4>
         <p class="card-description">Medicare Info</p>

         <div class="row">
            <div class="col-md-6">
                <!-- ZIP Code Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">ZIP code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            
         </div>

         <br>
         <p class="card-description">Prescriptions</p>


         <div class="row">
            <div class="col-md-6">
                <!-- Prescription Drugs Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you take any prescription drugs?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="take_prescription_drugs">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Prescription Drug Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Prescription Drug Name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="prescription_drug_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Prescription Drug Dosage Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Prescription Drug Dosage</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="prescription_drug_dosage" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Refill Frequency Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How often do you refill this medication?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="refill_frequency">
                            <option value="" disabled selected>Select</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="biannually">Biannually</option>
                            <option value="annually">Annually</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Quantity per Refill Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Quantity per refill</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="quantity_per_refill" />
                    </div>
                </div>
            </div>

            <div class="col-12 grid-margin">
                <button type="button" class="btn btn-primary mr-2" >ADD MORE PRESCRIPTION DRUGS + </button> 
             
             </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Your doctors / hospitals</p>

         <div class="row">
            <div class="col-md-6">
                <!-- City, State, or ZIP Code Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City, state or zip code</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="city_state_zip" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Doctor's Full Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What is your doctor's full name?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="doctor_full_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What is your address?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Hospital's Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What is your hospital's name?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="hospital_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Frequency of Doctor Visits Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How often do you see a doctor or receive medical care per year?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="frequency_doctor_visits">
                            <option value="" disabled selected>Select</option>
                            <option value="less_than_5">Less than 5 times</option>
                            <option value="5_to_10">5 to 10 times</option>
                            <option value="more_than_10">More than 10 times</option>
                        </select>
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Your phamarcy</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Pharmacy Shopping Preference Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you shop for your medications using a chain, local or mail order pharmacy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="pharmacy_shopping_preference">
                            <option value="" disabled selected>Select</option>
                            <option value="chain_pharmacy">Chain pharmacy</option>
                            <option value="local_pharmacy">Local pharmacy</option>
                            <option value="mail_order_pharmacy">Mail order pharmacy</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- ZIP Code for Pharmacy Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ZIP code for Pharmacy</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="pharmacy_zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Pharmacy Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Pharmacy Name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="pharmacy_name" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Existing Plan</p>

         
         <div class="row">

            <div class="col-md-6">
                <!-- Current Medicare Plan Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Your current Medicare plan</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="current_medicare_plan">
                            <option value="" disabled selected>Select</option>
                            <option value="original_medicare">Original Medicare</option>
                            <option value="medicare_advantage">Medicare Advantage</option>
                            <option value="medicare_part_d">Medicare Part D</option>
                            <option value="medicare_supplement">Medicare Supplement</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Company of Current Medicare Plan Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Company of current Medicare Plan</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="company_current_medicare_plan">
                            <option value="" disabled selected>Select</option>
                            <option value="company_a">Company A</option>
                            <option value="company_b">Company B</option>
                            <option value="company_c">Company C</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Specific Plan Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Specific Plan Name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="specific_medicare_plan_name" />
                    </div>
                </div>
            </div>
            

         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Enrollment Form</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Power of Attorney Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Who is completing this enrollment?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="enrollment_completer" />
                    </div>
                </div>
            </div>

            <p class="card-description">Power of Attorney</p>
            
            <div class="col-md-6">
                <!-- Relationship Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Relationship</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="relationship" />
                    </div>
                </div>
            </div>
            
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
                <!-- Last Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Last name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Phone Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="phone" />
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
                <!-- Apt, Suite, etc. Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Apt, suite, etc.</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="apt_suite" />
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
                <!-- ZIP Code Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ZIP code</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            

         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Applicant Information</p>

         <div class="row">
            <div class="col-md-6">
                <!-- First Name Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">First name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Last Name Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Last name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Date of Birth Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Date of birth</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" name="date_of_birth" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Sex Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Sex</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="sex">
                            <option value="" disabled selected>Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
         </div>
        {{-- div end --}}

        <br>
         <p class="card-description">Contact Information</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Phone Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Phone</label>
                    <div class="col-sm-9">
                        <input type="tel" class="form-control" name="phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Email Address Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Email address</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Residential Address</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Street Address Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Street Address (P.O. Box not allowed)</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="street_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Apt, Suite, etc. Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Apt, suite, etc.</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="apt_suite" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- City Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">City</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- State Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">State</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- ZIP Code Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">ZIP code</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- County Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">County</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="county" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <!-- Mailing Address Different Checkbox -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="mailing_address_checkbox">
                    <label class="form-check-label" for="mailing_address_checkbox">
                        Is your mailing address different from your permanent residential address?
                    </label>
                </div>
            </div>
            <br>
            
            <div class="col-md-6">
                <!-- Mailing Street Address Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Mailing Address</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="mailing_street_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing Apt, Suite, etc. Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Apt, suite, etc.</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="mailing_apt_suite" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing City Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">City</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="mailing_city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing State Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">State</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="mailing_state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing ZIP Code Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">ZIP code</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="mailing_zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing County Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">County</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="mailing_county" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}


         <br>
         <p class="card-description">Race and Ethnicity</p>

         <div class="row">
            <div class="col-md-12">
                <!-- Specify Race and Ethnicity Question -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you want to specify your race and ethnicity? Answering these questions is your choice. You can’t be denied coverage because you don’t fill them out.</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="race_ethnicity_choice">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Hispanic, Latino, or Spanish Origin Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you of Hispanic, Latino or Spanish origin?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="hispanic_latino_spanish_origin">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Select All That Apply Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Select all that apply</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="select_all_race_ethnicity">
                            <option value="" disabled selected>Select</option>
                            <option value="american_indian_alaska_native">American Indian or Alaska Native</option>
                            <option value="asian">Asian</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Define Race Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Would you like to define your race? (Select all that apply)</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="define_race">
                            <option value="" disabled selected>Select</option>
                            <option value="white">White</option>
                            <option value="black_african_american">Black or African American</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Select All That Apply Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Select all that apply</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="select_all_race_ethnicity">
                            <option value="" disabled selected>Select</option>
                            <option value="american_indian_alaska_native">American Indian or Alaska Native</option>
                            <option value="asian">Asian</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Language and Accessibility</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Preferred Language Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Preferred language</label>
                    <div class="col-sm-8">
                        <select class="form-control" name="preferred_language">
                            <option value="" disabled selected>Select</option>
                            <option value="english">English</option>
                            <option value="spanish">Spanish</option>
                            <!-- Add more languages as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Alternate Format Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Alternate format</label>
                    <div class="col-sm-8">
                        <select class="form-control" name="alternate_format">
                            <option value="" disabled selected>Select</option>
                            <option value="large_print">Large print</option>
                            <option value="braille">Braille</option>
                            <!-- Add more alternate formats as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <!-- Medicare Information Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Medicare Information</label>
                    <div class="col-sm-9">
                        <!-- Add input fields or select options for Medicare information -->
                        <!-- Example: -->
                        <input type="text" class="form-control" name="medicare_info" placeholder="Enter Medicare information">
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Medicare Information</p>

         <div class="row">
            <div class="col-md-4">
                <!-- Medicare Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Medicare number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="medicare_number" placeholder="Medicare number">
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Part A Effective Date Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Part A effective date</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="part_a_effective_date">
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Part B Effective Date Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Part B effective date</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="part_b_effective_date">
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Medicaid Information</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Enrolled in State Medicaid Assistance Program Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you enrolled in your state Medicaid Assistance Program?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="enrolled_in_medicaid">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Medicaid Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Medicaid number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="medicaid_number" placeholder="Medicaid number">
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Enrollment Period</p>

         <div class="row">
            <div class="col-md-12">
                <!-- Checkbox Options -->
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="medicare_advantage_change" name="medicare_advantage_change">
                        <label class="form-check-label" for="medicare_advantage_change">I’m in a Medicare Advantage Plan and want to make a change</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="special_enrollment_period" name="special_enrollment_period">
                        <label class="form-check-label" for="special_enrollment_period">I qualify for special enrollment period and want to make a change (SEP)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="turning_65" name="turning_65">
                        <label class="form-check-label" for="turning_65">I am new to Medicare or previously had Medicare and am now turning 65</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="medicare_medicaid_extra_help" name="medicare_medicaid_extra_help">
                        <label class="form-check-label" for="medicare_medicaid_extra_help">I have both Medicare and Medicaid, my state helps pay for my Medicare premiums, or I get Extra Help paying my Medicare drug coverage</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="emergency_disaster" name="emergency_disaster">
                        <label class="form-check-label" for="emergency_disaster">I was affected by an emergency or a major disaster (as declared by the Federal Emergency Management Agency, or by Federal, my state, or my local government). One of the other statements on this page applied to me, but I was unable to make my request because of the disaster</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="leaving_employer_coverage" name="leaving_employer_coverage">
                        <label class="form-check-label" for="leaving_employer_coverage">I’m leaving employer or union coverage</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="enrolling_5_star_plan" name="enrolling_5_star_plan">
                        <label class="form-check-label" for="enrolling_5_star_plan">I am enrolling in a 5-star Medicare plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="accessible_format_request" name="accessible_format_request">
                        <label class="form-check-label" for="accessible_format_request">I requested Medicare information in an accessible format. I got less time to make my decision, or I didn’t get it in time to make a choice before my enrollment period ended</label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <!-- Checkbox Options (Continued) -->
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="choose_different_plan" name="choose_different_plan">
                        <label class="form-check-label" for="choose_different_plan">I was enrolled in a plan by Medicare (or my state) and I want to choose a different plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lost_coverage" name="lost_coverage">
                        <label class="form-check-label" for="lost_coverage">I lost my coverage because my plan no longer covers the area that I live or it ended its contract with Medicare</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="part_a_part_b_join_medicare_advantage" name="part_a_part_b_join_medicare_advantage">
                        <label class="form-check-label" for="part_a_part_b_join_medicare_advantage">I already have Hospital (Part A) and recently signed up for Medical (Part B). I want to join a Medicare Advantage Plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="released_from_jail" name="released_from_jail">
                        <label class="form-check-label" for="released_from_jail">I was recently released from jail</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lawful_presence_status" name="lawful_presence_status">
                        <label class="form-check-label" for="lawful_presence_status">I recently got lawful presence status in the U.S.</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lost_coverage_creditable_coverage" name="lost_coverage_creditable_coverage">
                        <label class="form-check-label" for="lost_coverage_creditable_coverage">I lost other, non-Medicare drug coverage that’s as good as Medicare drug coverage (creditable coverage), or my other, non-Medicare coverage changed and is no longer considered creditable</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="low_star_rating_plan" name="low_star_rating_plan">
                        <label class="form-check-label" for="low_star_rating_plan">I’m in a plan that’s had a star rating of less than 3 stars for the last 3 years. I want to join a plan with a star rating of 3 stars or higher</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="long_term_care_facility" name="long_term_care_facility">
                        <label class="form-check-label" for="long_term_care_facility">I live in a long-term care facility, like a nursing home or a rehabilitation hospital</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="moved_out_long_term_care_facility" name="moved_out_long_term_care_facility">
                        <label class="form-check-label" for="moved_out_long_term_care_facility">I recently moved out of a long-term care facility, like a nursing home or a rehabilitation hospital</label>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <!-- Checkbox Options (Continued) -->
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="medicaid_change" name="medicaid_change">
                        <label class="form-check-label" for="medicaid_change">I recently had a change in my Medicaid (newly got Medicaid, had a change in level of Medicaid assistance, or lost Medicaid)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="moved_outside_service_area" name="moved_outside_service_area">
                        <label class="form-check-label" for="moved_outside_service_area">I recently moved outside of the service area for my current plan or I recently moved and this plan is a new option for me</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="medicare_contract_ended" name="medicare_contract_ended">
                        <label class="form-check-label" for="medicare_contract_ended">I lost my coverage because Medicare ended its contract with my plan. I got a letter from Medicare saying I could join another plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="extra_help_change" name="extra_help_change">
                        <label class="form-check-label" for="extra_help_change">I recently had a change in my Extra Help paying for my drug costs (newly got Extra Help, had a change in my level of Extra Help, or lost Extra Help)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dropped_coverage_pace" name="dropped_coverage_pace">
                        <label class="form-check-label" for="dropped_coverage_pace">I dropped my coverage in a PACE (Programs of All-Inclusive Care for the Elderly) plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="state_pharmaceutical_assistance_program" name="state_pharmaceutical_assistance_program">
                        <label class="form-check-label" for="state_pharmaceutical_assistance_program">I’m in a State Pharmaceutical Assistance Program, or I’m losing help from a State Pharmaceutical Assistance Program</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="plan_taken_over_by_state" name="plan_taken_over_by_state">
                        <label class="form-check-label" for="plan_taken_over_by_state">I’m in a plan that was recently taken over by the state because of financial issues. I want to switch to another plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="new_to_medicare" name="new_to_medicare">
                        <label class="form-check-label" for="new_to_medicare">I’m new to Medicare, and I was notified about getting Medicare after my Part A and/or Part B coverage started</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="moved_back_to_us" name="moved_back_to_us">
                        <label class="form-check-label" for="moved_back_to_us">I moved back to the U.S. after living outside the country</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lost_special_needs_plan" name="lost_special_needs_plan">
                        <label class="form-check-label" for="lost_special_needs_plan">I lost my Special Needs Plan because I no longer have a condition required for that plan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="exception_requested" name="exception_requested">
                        <label class="form-check-label" for="exception_requested">(Other) None of the above statements apply to me. However, I feel I have a special circumstance which allows me an exception to enroll. Carrier will contact you to determine if an exception can be granted. Must include the reason below.</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="proposed_effective_date">Proposed effective date</label>
                <input type="date" id="proposed_effective_date" name="proposed_effective_date" class="form-control">
            </div>
            
        


         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Other Important Questions</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Will you have any other prescription drug coverage when this plan becomes effective?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="prescription_drug_coverage">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Policy ID</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="policy_id" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Carrier name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="carrier_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Member ID</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="member_id" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you currently a resident in a nursing home or long-term care facility?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="nursing_home_resident">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of institution</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="institution_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date entered</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="entry_date" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address line 2</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_address_2" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">State</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ZIP code</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_zip" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">County</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="institution_county" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Will you have any medical insurance other than Medicare or Medicaid when this plan becomes effective?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="other_medical_insurance">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of this other coverage</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="other_coverage_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ID # for this coverage</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="other_coverage_id" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Group # for this coverage</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="other_coverage_group" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does this medical coverage also include medication coverage?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="medical_includes_medication">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Once enrolled, will you or your spouse work?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="spouse_works">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Primary Care Physician</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you wish to specify a primary care physician now?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="specify_pcp">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">PCP ID</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="pcp_id" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">PCP name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="pcp_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you currently a patient of this provider?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="current_patient">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Please select a premium payment option:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="premium_payment_option">
                            <option value="Option 1">Option 1</option>
                            <option value="Option 2">Option 2</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Agreements</p>

         <div class="row">
            <div class="form-group">
                <label>Please read this important information:</label>
                <p>
                    By completing this enrollment form, I agree to the following:
                    If I am enrolling in a Medicare Advantage health plan that has a contract with the federal government, I must keep both Hospital Part A and Medical Part B to stay in AARP Medicare Advantage from UHC TX-001P (HMO-POS). I must continue to pay my Medicare Part B premium. If I am enrolling in a Medicare prescription drug plan, I must keep Hospital Part A or Medical Part B. It is my responsibility to inform UnitedHealthcare of any prescription drug coverage that I have or may get in the future. I understand that if I don’t have Medicare prescription drug coverage, or creditable prescription drug coverage (as good as Medicare’s), I may have to pay a late enrollment penalty if I enroll in Medicare prescription drug coverage in the future. With few exceptions, I can only be in one Medicare Advantage health plan or Medicare prescription drug plan at a time. I understand that my enrollment in my selected plan will automatically end my enrollment in another Medicare Advantage health plan or prescription drug plan. Enrollment in my selected plan is generally for the entire year.
                    I understand that when my UnitedHealthcare coverage begins, I must get all of my medical and prescription drug benefits from UnitedHealthcare. Benefits and services provided by UnitedHealthcare and contained in my “Evidence of Coverage” document (also known as a member contract or subscriber agreement) will be covered. Neither Medicare nor UnitedHealthcare will pay for benefits or services that are not covered. I will abide by the rules of my Evidence of Coverage. Once I am a member of UnitedHealthcare, I have the right to appeal plan decisions about payment or services if I disagree.
                    This UnitedHealthcare plan serves a specific service area. If I move out of the area that this UnitedHealthcare plan serves, I need to notify UnitedHealthcare so I can disenroll and find a new plan in my new area. I understand that Medicare beneficiaries are generally not covered under Medicare while out of the country, except for limited coverage near the U.S. border. Once UnitedHealthcare has received my enrollment form, I may get a verification letter to make sure that I understand how my plan works and to confirm my intent to enroll. This is not a secondary plan to Medicare Parts A and B. UnitedHealthcare pays instead of Medicare, and I will be responsible for the amounts that UnitedHealthcare doesn’t cover, such as copayments and coinsurances. Medicare Parts A and B won’t pay for my healthcare while I am enrolled in UnitedHealthcare.
                    If you are requesting membership in a Private Fee For Service (PFFS) plan, the following statement applies: I understand that this plan is a Medicare Advantage PFFS plan which may have prescription drug coverage built in. Before seeing a provider, I should verify that the provider will accept this plan before each visit. My doctor or hospital isn’t required to agree to accept the plan’s terms and conditions, and thus may choose not to treat me, except for emergencies. I understand that my healthcare providers have the right to choose whether to accept a PFFS plan’s payment terms and conditions every time I see them. I understand that if my provider decides not to accept PFFS, I will need to find another provider that will. I understand that if my PFFS plan doesn’t offer Medicare prescription drug coverage, I may obtain coverage from another Medicare prescription drug plan. Once I enroll, I may leave this plan or make changes only at certain times of the year if an enrollment period is available (Example: Annual Enrollment Period from October 15 – December 7 of every year), or under certain special circumstances. If you are requesting membership in a Private Fee For Service (PFFS) plan, the following statement applies: Once AARP Medicare Advantage from UHC TX-001P (HMO-POS) has your enrollment form, you will get a call from a plan representative. This call is to make sure that you understand how a Private Fee-for-Service plan works and to confirm your intent to enroll in AARP Medicare Advantage from UHC TX-001P (HMO-POS). If AARP Medicare Advantage from UHC TX-001P (HMO-POS) isn’t able to reach you by telephone, then you will get a letter by mail that contains similar information. If you are requesting membership in a Private Fee For Service (PFFS) plan, the following statement applies: As a Medicare Private Fee-For-Service plan, AARP Medicare Advantage from UHC TX-001P (HMO-POS) works differently than a Medicare supplement plan as well as other Medicare Advantage plans. AARP Medicare Advantage from UHC TX-001P (HMO-POS) pays instead of Medicare, and you will be responsible for the amounts that AARP Medicare Advantage from UHC TX-001P (HMO-POS) doesn’t cover, such as copayments and coinsurances. Original Medicare won’t pay for my health care while I am enrolled in AARP Medicare Advantage from UHC TX-001P (HMO-POS). Your doctor or hospital isn’t required to agree to our plan’s terms and conditions, and may choose not to treat you, except in emergencies. You should verify that your provider(s) will accept before each visit Providers can find the plan
            
                    <!-- Acknowledgment checkbox -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="acknowledgeCheckbox" name="acknowledgeCheckbox">
                    <label class="form-check-label" for="acknowledgeCheckbox">I acknowledge that I have read the above information and understand the contents of the application.</label>
                </div>

                <!-- Signature field -->
                <div class="form-group">
                    <label for="signature">Signature</label>
                    <input type="text" class="form-control" id="signature" name="signature">
                </div>

                <!-- Date field -->
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" class="form-control" id="date" name="date">
                </div>


         </div>

         {{-- div end --}}

        
<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

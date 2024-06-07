@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">AccumUL-Answers DropTicket </h4>
         <p class="card-description"></p>


         <div class="row">
            <div class="col-md-6">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                </div>
                <!-- Case Description -->
                <div class="form-group">
                    <label for="case_description">Case Description:</label>
                    <textarea class="form-control" id="case_description" name="case_description" rows="3"></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <!-- Age -->
                <div class="form-group">
                    <label for="age">Age:</label>
                    <input type="number" class="form-control" id="age" name="age">
                </div>
                <!-- Gender -->
                <div class="form-group">
                    <label for="gender">Gender:</label>
                    <select class="form-control" id="gender" name="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Carrier and Product</p>

        <div class="row">
            <div class="col-md-6">
                <!-- State -->
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Product -->
                <div class="form-group">
                    <label for="product">Product:</label>
                    <input type="text" class="form-control" id="product" name="product">
                </div>
            </div>
        </div>
        
        {{-- div end --}}
        
        <br>
        <p class="card-description">Pre-Qualification</p>

         <div class="row">
            <div class="form-group">
                <label>1. There can only be one insured.</label>
                <select class="form-control" id="criteria_1" name="criteria_1">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>2. The insured must be at least 18 years old.</label>
                <select class="form-control" id="criteria_2" name="criteria_2">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>3. The face amount can be $100,000 - $99,999,999.</label>
                <select class="form-control" id="criteria_3" name="criteria_3">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>4. If the insured is age 65+, they cannot have a face amount of $1,000,000 or more.</label>
                <select class="form-control" id="criteria_4" name="criteria_4">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div class="form-group">
                <label>Will all of the above criteria be met?</label>
                <select class="form-control" id="criteria_4" name="criteria">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
       </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Producer Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
            </div>
            <div class="col-md-3">
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                </div>
            </div>
            <div class="col-md-3">
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <!-- Producer Number -->
                <div class="form-group">
                    <label for="producer_number">Producer Number:</label>
                    <input type="text" class="form-control" id="producer_number" name="producer_number">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">General Agent Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Contact Name -->
                <div class="form-group">
                    <label for="contact_name">Contact Name:</label>
                    <input type="text" class="form-control" id="contact_name" name="contact_name">
                </div>
                <!-- Producer First Name -->
                <div class="form-group">
                    <label for="producer_first_name">Producer First Name:</label>
                    <input type="text" class="form-control" id="producer_first_name" name="producer_first_name">
                </div>
                <!-- Office Address -->
                <div class="form-group">
                    <label for="office_address">Office Address:</label>
                    <input type="text" class="form-control" id="office_address" name="office_address">
                </div>
                <!-- Office Name -->
                <div class="form-group">
                    <label for="office_name">Office Name:</label>
                    <input type="text" class="form-control" id="office_name" name="office_name">
                </div>
                <!-- State -->
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <!-- Phone Number -->
                <div class="form-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number">
                </div>
                <!-- E-mail -->
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <!-- Will there be an additional producer associated with this contract? -->
                <div class="form-group">
                    <label>Will there be an additional producer associated with this contract?</label>
                    <select class="form-control" id="additional_producer" name="additional_producer">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- General Agent Number -->
                <div class="form-group">
                    <label for="general_agent_number">General Agent Number:</label>
                    <input type="text" class="form-control" id="general_agent_number" name="general_agent_number">
                </div>
                <!-- Producer Middle Initial -->
                <div class="form-group">
                    <label for="producer_middle_initial">Producer Middle Initial:</label>
                    <input type="text" class="form-control" id="producer_middle_initial" name="producer_middle_initial">
                </div>
                <!-- Producer Last Name -->
                <div class="form-group">
                    <label for="producer_last_name">Producer Last Name:</label>
                    <input type="text" class="form-control" id="producer_last_name" name="producer_last_name">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                </div>
                <!-- Office Address Line 2 -->
                <div class="form-group">
                    <label for="office_address_line_2">Office Address Line 2:</label>
                    <input type="text" class="form-control" id="office_address_line_2" name="office_address_line_2">
                </div>
                <!-- City -->
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <!-- Zip Code -->
                <div class="form-group">
                    <label for="zip_code">Zip Code:</label>
                    <input type="text" class="form-control" id="zip_code" name="zip_code">
                </div>
                <!-- Last 4 Digits of your Social Security No. (PIN) -->
                <div class="form-group">
                    <label for="ssn_last_4">Last 4 Digits of your Social Security No. (PIN):</label>
                    <input type="text" class="form-control" id="ssn_last_4" name="ssn_last_4">
                </div>
                <!-- Producer ID Number -->
                <div class="form-group">
                    <label for="producer_id_number">Producer ID Number:</label>
                    <input type="text" class="form-control" id="producer_id_number" name="producer_id_number">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Additional Producer Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Producer First Name -->
                <div class="form-group">
                    <label for="producer_first_name">Producer First Name:</label>
                    <input type="text" class="form-control" id="producer_first_name" name="producer_first_name">
                </div>
                <!-- Producer Middle Initial -->
                <div class="form-group">
                    <label for="producer_middle_initial">Producer Middle Initial:</label>
                    <input type="text" class="form-control" id="producer_middle_initial" name="producer_middle_initial">
                </div>
                <!-- Producer Last Name -->
                <div class="form-group">
                    <label for="producer_last_name">Producer Last Name:</label>
                    <input type="text" class="form-control" id="producer_last_name" name="producer_last_name">
                </div>
                <!-- Split % -->
                <div class="form-group">
                    <label for="split_percentage">Split %:</label>
                    <input type="text" class="form-control" id="split_percentage" name="split_percentage">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Office Address -->
                <div class="form-group">
                    <label for="office_address">Office Address:</label>
                    <input type="text" class="form-control" id="office_address" name="office_address">
                </div>
                <!-- Office Address Line 2 -->
                <div class="form-group">
                    <label for="office_address_line_2">Office Address Line 2:</label>
                    <input type="text" class="form-control" id="office_address_line_2" name="office_address_line_2">
                </div>
                <!-- Office Name -->
                <div class="form-group">
                    <label for="office_name">Office Name:</label>
                    <input type="text" class="form-control" id="office_name" name="office_name">
                </div>
                <!-- City -->
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <!-- State -->
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <!-- Zip Code -->
                <div class="form-group">
                    <label for="zip_code">Zip Code:</label>
                    <input type="text" class="form-control" id="zip_code" name="zip_code">
                </div>
                <!-- Phone Number -->
                <div class="form-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number">
                </div>
                <!-- Producer ID Number -->
                <div class="form-group">
                    <label for="producer_id_number">Producer ID Number:</label>
                    <input type="text" class="form-control" id="producer_id_number" name="producer_id_number">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Proposed Insured</p>

        <div class="row">
            <div class="col-md-6">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                </div>
                <!-- Gender -->
                <div class="form-group">
                    <label for="gender">Gender:</label>
                    <select class="form-control" id="gender" name="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                </div>
                <!-- Age -->
                <div class="form-group">
                    <label for="age">Age:</label>
                    <input type="number" class="form-control" id="age" name="age">
                </div>
                <!-- Social Security No. -->
                <div class="form-group">
                    <label for="ssn">Social Security No.:</label>
                    <input type="text" class="form-control" id="ssn" name="ssn">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Contact Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Legal Residence -->
                <div class="form-group">
                    <label for="legal_residence">Legal Residence:</label>
                    <input type="text" class="form-control" id="legal_residence" name="legal_residence">
                </div>
                <!-- State -->
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <!-- Telephone Number -->
                <div class="form-group">
                    <label for="telephone_number">Telephone Number:</label>
                    <input type="tel" class="form-control" id="telephone_number" name="telephone_number">
                </div>
            </div>
            <div class="col-md-6">
                <!-- City -->
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <!-- Zip Code -->
                <div class="form-group">
                    <label for="zip_code">Zip Code:</label>
                    <input type="text" class="form-control" id="zip_code" name="zip_code">
                </div>
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Employment Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Is the Insured currently employed? -->
                <div class="form-group">
                    <label>Is the Insured currently employed?</label>
                    <select class="form-control" id="currently_employed" name="currently_employed">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Employer -->
                <div class="form-group">
                    <label for="employer">Employer:</label>
                    <input type="text" class="form-control" id="employer" name="employer">
                </div>
                <!-- Date Policy to Save Age? -->
                <div class="form-group">
                    <label for="date_policy_to_save_age">Date Policy to Save Age?</label>
                    <input type="date" class="form-control" id="date_policy_to_save_age" name="date_policy_to_save_age">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Occupation/Duties -->
                <div class="form-group">
                    <label for="occupation_duties">Occupation/Duties:</label>
                    <input type="text" class="form-control" id="occupation_duties" name="occupation_duties">
                </div>
                <!-- Have you ever used any form of tobacco or any form of nicotine replacement therapy? -->
                <div class="form-group">
                    <label for="tobacco_usage">Have you ever used any form of tobacco or any form of nicotine replacement therapy?</label>
                    <select class="form-control" id="tobacco_usage" name="tobacco_usage">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Date Stopped -->
                <div class="form-group">
                    <label for="date_stopped">Date Stopped:</label>
                    <input type="date" class="form-control" id="date_stopped" name="date_stopped">
                </div>

                <div class="form-group">
                    <label for="date_stopped">Please provide details</label>
                    <input type="text" class="form-control" id="date_stopped" name="provideDetails">
                </div>
                <!-- Will the Proposed Insured be the Owner? -->
                <div class="form-group">
                    <label>Will the Proposed Insured be the Owner?</label>
                    <select class="form-control" id="owner" name="owner">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Plan Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Amount of Insurance Applied for -->
                <div class="form-group">
                    <label for="amount_insurance_applied">Amount of Insurance Applied for:</label>
                    <input type="text" class="form-control" id="amount_insurance_applied" name="amount_insurance_applied">
                </div>
                <!-- Risk / Rate Class Applied For -->
                <div class="form-group">
                    <label for="risk_rate_class">Risk / Rate Class Applied For:</label>
                    <input type="text" class="form-control" id="risk_rate_class" name="risk_rate_class">
                </div>

             
                <!-- Proposed Table -->
                <div class="form-group">
                    <label for="proposed_table">Proposed Table:</label>
                    <input type="text" class="form-control" id="proposed_table" name="proposed_table">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Tobacco Status -->
                <div class="form-group">
                    <label for="tobacco_status">Tobacco Status:</label>
                    <input type="text" class="form-control" id="tobacco_status" name="tobacco_status">
                </div>

                <div class="form-group">
                    <label for="">Amount of Insurance Applied for</label>
                    <input type="text" class="form-control" id="risk_rate_class" name="InsuranceApplied">
                </div>
                <!-- Term Period -->
                <div class="form-group">
                    <label for="term_period">Term Period:</label>
                    <input type="text" class="form-control" id="term_period" name="term_period">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Optional Benefit Riders</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Accidental Death Benefit Rider -->
                <div class="form-group">
                    <label for="adb_rider">Accidental Death Benefit Rider:</label>
                    <select class="form-control" id="adb_rider" name="adb_rider">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- ADB Amount -->
                <div class="form-group">
                    <label for="adb_amount">ADB Amount:</label>
                    <input type="text" class="form-control" id="adb_amount" name="adb_amount">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Additional Insured Term Rider (self) -->
                <div class="form-group">
                    <label for="additional_insured_rider">Additional Insured Term Rider (self):</label>
                    <select class="form-control" id="additional_insured_rider" name="additional_insured_rider">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Amount -->
                <div class="form-group">
                    <label for="additional_insured_amount">Amount:</label>
                    <input type="text" class="form-control" id="additional_insured_amount" name="additional_insured_amount">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Beneficiaries</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Is this an -->
                <div class="form-group">
                    <label for="relation_type">Is this an:</label>
                    <select class="form-control" id="relation_type" name="relation_type">
                        <option value="individual">Individual</option>
                        <option value="entity">Entity</option>
                    </select>
                </div>
                <!-- First Name -->
                <div class="form-group">
                    <label for="insured_middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="insured_middle_initial" name="insured_middle_initial">
                </div>
                
                <div class="form-group">
                    <label for="insured_last_name">Last Name:</label>
                    <input type="text" class="form-control" id="insured_last_name" name="insured_last_name">
                </div>

                <div class="form-group">
                    <label for="percentage_share">If Other: % Share:</label>
                    <input type="text" class="form-control" id="percentage_share" name="percentage_share">
                </div>

            </div>


                <div class="col-md-6">

                    <div class="form-group">
                        <label for="insured_first_name">First Name:</label>
                        <input type="text" class="form-control" id="insured_first_name" name="insured_first_name">
                    </div>
                    <!-- Middle Initial -->
                    <div class="form-group">
                        <label for="insured_middle_initial">Middle Initial:</label>
                        <input type="text" class="form-control" id="insured_middle_initial" name="insured_middle_initial">
                    </div>

                    <div class="form-group">
                        <label for="relationship">Relationship to Proposed Insured:</label>
                        <input type="text" class="form-control" id="relationship" name="relationship">
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth:</label>
                        <input type="date" class="form-control" id="dob" name="dob">
                    </div>

                </div>
        
                <br>
                <div class="col-12 grid-margin">
                    <button type="button" class="btn btn-primary mr-2" >Add More </button> 
                
                </div>

        </div>
        
        {{-- div end --}}



        <div class="row">
            <div class="col-md-6">
                <!-- Would you like to designate a contingent beneficiary? -->
                <div class="form-group">
                    <label for="contingent_beneficiary">Would you like to designate a contingent beneficiary?</label>
                    <select class="form-control" id="contingent_beneficiary" name="contingent_beneficiary">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Is this an -->
                <div class="form-group">
                    <label for="relation_type">Is this an:</label>
                    <select class="form-control" id="relation_type" name="relation_type">
                        <option value="individual">Individual</option>
                        <option value="entity">Entity</option>
                    </select>
                </div>
                <!-- First Name -->
                <div class="form-group">
                    <label for="insured_first_name">First Name:</label>
                    <input type="text" class="form-control" id="insured_first_name" name="insured_first_name">
                </div>
                <!-- Last Name -->
              
                <!-- Relationship to Proposed Insured -->
                <div class="form-group">
                    <label for="relationship">Relationship to Proposed Insured:</label>
                    <input type="text" class="form-control" id="relationship" name="relationship">
                </div>
                <!-- If Other: % Share -->
                <div class="form-group">
                    <label for="percentage_share">If Other: % Share:</label>
                    <input type="text" class="form-control" id="percentage_share" name="percentage_share">
                </div>
            </div>

            <div class="col-md-6">
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="insured_middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="insured_middle_initial" name="insured_middle_initial">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="dob">Date of Birth:</label>
                    <input type="date" class="form-control" id="dob" name="dob">
                </div>

                <div class="form-group">
                    <label for="insured_last_name">Last Name:</label>
                    <input type="text" class="form-control" id="insured_last_name" name="insured_last_name">
                </div>


            </div>

            <br>
            <div class="col-12 grid-margin">
                <button type="button" class="btn btn-primary mr-2" >Add More </button> 
            
            </div>
            
        </div>
        
        {{-- div end --}}


        <br>
        <p class="card-description">Insurance History</p>

        <div class="row">
            <div class="col-md-6">
                <!-- List of existing policies -->
                <div class="form-group">
                    <label>List below all life insurance policies and/or annuity contracts:</label>
                    <textarea class="form-control" rows="4" name="existing_policies"></textarea>
                </div>
                <!-- Check if none -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="none" id="none_checkbox" name="none_checkbox">
                    <label class="form-check-label" for="none_checkbox">
                        None
                    </label>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Intent to replace or discontinue -->
                <div class="form-group">
                    <label for="intent_to_replace">Has the Proposed Insured had, or intend to have, any life insurance policies, or annuity contracts replaced, converted, reduced, reissued, sold, subjected to borrowing, or otherwise discontinued because of this application?</label>
                    <select class="form-control" id="intent_to_replace" name="intent_to_replace">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        

        <div class="row">
            <div class="col-md-6">
                <!-- Existing Insurance Details -->
                <div class="form-group">
                    <label for="existing_insurance_details">Existing Insurance Details:</label>
                    <textarea class="form-control" id="existing_insurance_details" name="existing_insurance_details" rows="4"></textarea>
                </div>
                <!-- Policy for -->
                <div class="form-group">
                    <label for="policy_for">Policy for:</label>
                    <input type="text" class="form-control" id="policy_for" name="policy_for">
                </div>
                <!-- Is this a United of Omaha policy? -->
                <div class="form-group">
                    <label>Is this a United of Omaha policy?</label>
                    <select class="form-control" id="united_of_omaha_policy" name="united_of_omaha_policy">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Company -->
                <div class="form-group">
                    <label for="company">Company:</label>
                    <input type="text" class="form-control" id="company" name="company">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Policy Number -->
                <div class="form-group">
                    <label for="policy_number">Policy Number:</label>
                    <input type="text" class="form-control" id="policy_number" name="policy_number">
                </div>
                <!-- Face Amount -->
                <div class="form-group">
                    <label for="face_amount">Face Amount:</label>
                    <input type="text" class="form-control" id="face_amount" name="face_amount">
                </div>
                <!-- To Be Replaced or Converted? -->
                <div class="form-group">
                    <label for="replacement_intent">To Be Replaced or Converted?</label>
                    <input type="text" class="form-control" id="replacement_intent" name="replacement_intent">
                </div>
                <!-- Will this policy be replaced, or used as a source of financing? -->
                <div class="form-group">
                    <label for="replacement_or_financing">Will this policy be replaced, or used as a source of financing?</label>
                    <input type="text" class="form-control" id="replacement_or_financing" name="replacement_or_financing">
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-md-6">
                <!-- Consideration of using funds from existing policies -->
                <div class="form-group">
                    <label for="use_existing_funds">Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract?</label>
                    <select class="form-control" id="use_existing_funds" name="use_existing_funds">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Reason for replacement of existing policy -->
                <div class="form-group">
                    <label for="replacement_reason">The existing policy or contract is being replaced because:</label>
                    <input type="text" class="form-control" id="replacement_reason" name="replacement_reason">
                </div>
                <!-- Declination for life insurance coverage -->
                <div class="form-group">
                    <label for="declined_coverage">In the past 10 years, has the Proposed Insured been declined for life insurance coverage?</label>
                    <select class="form-control" id="declined_coverage" name="declined_coverage">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Offered consideration for obtaining policy -->
                <div class="form-group">
                    <label for="offered_consideration">Has the Proposed Insured been offered cash or any other consideration for obtaining this policy?</label>
                    <select class="form-control" id="offered_consideration" name="offered_consideration">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Finance arrangement for premium payments -->
                <div class="form-group">
                    <label for="finance_arrangement">Are you planning to enter into a finance arrangement to pay any premium payments due under this policy?</label>
                    <select class="form-control" id="finance_arrangement" name="finance_arrangement">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Intention to sell or transfer ownership -->
                <div class="form-group">
                    <label for="sell_transfer_intent">Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years?</label>
                    <select class="form-control" id="sell_transfer_intent" name="sell_transfer_intent">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Comments -->
                <div class="form-group">
                    <label for="comments">Comments:</label>
                    <textarea class="form-control" id="comments" name="comments" rows="4"></textarea>
                </div>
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

@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Income Advantage IUL-Drop Ticket </h4>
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
                    <label for="dob">Date of Birth:</label>
                    <input type="date" class="form-control" id="dob" name="dob">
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
                <!-- Case Description -->
                <div class="form-group">
                    <label for="case_description">Case Description:</label>
                    <textarea class="form-control" id="case_description" name="case_description" rows="4"></textarea>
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
        <p class="card-description">Pre-Qualification        </p>

        <div class="row">
            <div class="col-md-6">
                <!-- Criteria 1: One insured -->
                <div class="form-group">
                    <label>1. There can only be one insured.</label>
                    <select class="form-control" name="criteria_one">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Criteria 2: Insured must be at least 18 years old -->
                <div class="form-group">
                    <label>2. The insured must be at least 18 years old.</label>
                    <select class="form-control" name="criteria_two">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Criteria 3: Face amount range -->
                <div class="form-group">
                    <label>3. The face amount can be $100,000 - $99,999,999.</label>
                    <select class="form-control" name="criteria_three">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Criteria 4: Age restriction for face amount -->
                <div class="form-group">
                    <label>4. If the insured is age 65+, they cannot have a face amount of $1,000,000 or more.</label>
                    <select class="form-control" name="criteria_four">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Will all of the above criteria be met?</label>
                    <select class="form-control" name="criteria_met">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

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
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                </div>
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
                <!-- Producer Last Name -->
                <div class="form-group">
                    <label for="producer_last_name">Producer Last Name:</label>
                    <input type="text" class="form-control" id="producer_last_name" name="producer_last_name">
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
                    <input type="text" class="form-control" id="phone_number" name="phone_number">
                </div>
                <!-- E-mail -->
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <!-- Will there be an additional producer associated with this contract? -->
                <div class="form-group">
                    <label for="additional_producer">Will there be an additional producer associated with this contract?</label>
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
                    <label for="producer_id">Producer ID Number:</label>
                    <input type="text" class="form-control" id="producer_id" name="producer_id">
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
                <!-- Producer Last Name -->
                <div class="form-group">
                    <label for="producer_last_name">Producer Last Name:</label>
                    <input type="text" class="form-control" id="producer_last_name" name="producer_last_name">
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
                    <input type="text" class="form-control" id="phone_number" name="phone_number">
                </div>
                <!-- Producer ID Number -->
                <div class="form-group">
                    <label for="producer_id">Producer ID Number:</label>
                    <input type="text" class="form-control" id="producer_id" name="producer_id">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Producer Middle Initial -->
                <div class="form-group">
                    <label for="producer_middle_initial">Producer Middle Initial:</label>
                    <input type="text" class="form-control" id="producer_middle_initial" name="producer_middle_initial">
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
                    <label for="dob">Date of Birth:</label>
                    <input type="date" class="form-control" id="dob" name="dob">
                </div>
                <!-- Social Security No. -->
                <div class="form-group">
                    <label for="ssn">Social Security No.:</label>
                    <input type="text" class="form-control" id="ssn" name="ssn">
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
        <p class="card-description">Contact Information</p>
        <div class="row">
            <div class="col-md-6">
                <!-- Legal Residence -->
                <div class="form-group">
                    <label for="legal_residence">Legal Residence:</label>
                    <input type="text" class="form-control" id="legal_residence" name="legal_residence">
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
            </div>
            <div class="col-md-6">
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
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <!-- Are the persons proposed for insurance citizens of the United States? -->
                    <div class="form-group">
                        <label for="us_citizenship">Are the persons proposed for insurance citizens of the United States?</label>
                        <select class="form-control" id="us_citizenship" name="us_citizenship">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <!-- Does the Proposed Insured have a driver's license? -->
                    <div class="form-group">
                        <label for="driver_license">Does the Proposed Insured have a driver's license?</label>
                        <select class="form-control" id="driver_license" name="driver_license">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <!-- Driver's License No. -->
                    <div class="form-group">
                        <label for="license_number">Driver's License No.:</label>
                        <input type="text" class="form-control" id="license_number" name="license_number">
                    </div>
                    <!-- Driver's License State -->
                    <div class="form-group">
                        <label for="license_state">Driver's License State:</label>
                        <input type="text" class="form-control" id="license_state" name="license_state">
                    </div>
                    <!-- Does the Proposed Insured have a State ID? -->
                    <div class="form-group">
                        <label for="state_id">Does the Proposed Insured have a State ID?</label>
                        <select class="form-control" id="state_id" name="state_id">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <!-- State ID Number -->
                    <div class="form-group">
                        <label for="state_id_number">State ID Number:</label>
                        <input type="text" class="form-control" id="state_id_number" name="state_id_number">
                    </div>
                    <!-- State ID State -->
                    <div class="form-group">
                        <label for="state_id_state">State ID State:</label>
                        <input type="text" class="form-control" id="state_id_state" name="state_id_state">
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Has the Proposed Insured's Driver's License been suspended or revoked for legal reasons? -->
                    <div class="form-group">
                        <label for="license_status">Has the Proposed Insured's Driver's License been suspended or revoked for legal reasons?</label>
                        <select class="form-control" id="license_status" name="license_status">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <!-- Legal reasons for suspension/revocation -->
                    <div class="form-group">
                        <label for="legal_reasons">Please provide legal reasons:</label>
                        <textarea class="form-control" id="legal_reasons" name="legal_reasons" rows="4"></textarea>
                    </div>
                    <!-- Does the Proposed Insured have a medical condition that prevents him/her from obtaining a Driver's License? -->
                    <div class="form-group">
                        <label for="medical_condition">Does the Proposed Insured have a medical condition that prevents him/her from obtaining a Driver's License?</label>
                        <select class="form-control" id="medical_condition" name="medical_condition">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <!-- Medical condition(s) -->
                    <div class="form-group">
                        <label for="medical_conditions">Please list the medical condition(s):</label>
                        <textarea class="form-control" id="medical_conditions" name="medical_conditions" rows="4"></textarea>
                    </div>
                    <!-- Explanation for not having a Driver's License -->
                    <div class="form-group">
                        <label for="no_license_explanation">Explain why the Proposed Insured does not have a Driver's License:</label>
                        <textarea class="form-control" id="no_license_explanation" name="no_license_explanation" rows="4"></textarea>
                    </div>
                    <!-- In the past 12 months, has the Proposed Insured used tobacco or any product containing nicotine? -->
                    <div class="form-group">
                        <label for="tobacco_use">In the past 12 months, has the Proposed Insured used tobacco or any product containing nicotine?</label>
                        <select class="form-control" id="tobacco_use" name="tobacco_use">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <!-- Birth Country -->
                    <div class="form-group">
                        <label for="birth_country">Birth Country:</label>
                        <input type="text" class="form-control" id="birth_country" name="birth_country">
                    </div>
                    <!-- Will the Proposed Insured be the Owner? -->
                    <div class="form-group">
                        <label for="owner">Will the Proposed Insured be the Owner?</label>
                        <select class="form-control" id="owner" name="owner">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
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
                    <label for="employed">Is the Insured currently employed?</label>
                    <select class="form-control" id="employed" name="employed">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Employer -->
                <div class="form-group">
                    <label for="employer">Employer</label>
                    <input type="text" class="form-control" id="employer" name="employer">
                </div>
                <!-- Occupation/Duties -->
                <div class="form-group">
                    <label for="occupation">Occupation/Duties</label>
                    <input type="text" class="form-control" id="occupation" name="occupation">
                </div>
                <!-- Date Policy to Save Age? -->
                <div class="form-group">
                    <label for="policy_date">Date Policy to Save Age?</label>
                    <input type="date" class="form-control" id="policy_date" name="policy_date">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Tobacco usage -->
                <div class="form-group">
                    <label for="tobacco">Have you ever used any form of tobacco or any form of nicotine replacement therapy?</label>
                    <select class="form-control" id="tobacco" name="tobacco">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Tobacco details -->
                <div class="form-group">
                    <label for="tobacco_details">Please provide details</label>
                    <textarea class="form-control" id="tobacco_details" name="tobacco_details" rows="3"></textarea>
                </div>
                <!-- Date Stopped -->
                <div class="form-group">
                    <label for="date_stopped">Date Stopped</label>
                    <input type="date" class="form-control" id="date_stopped" name="date_stopped">
                </div>
                <!-- Will the Proposed Insured be the Owner? -->
                <div class="form-group">
                    <label for="insured_owner">Will the Proposed Insured be the Owner?</label>
                    <select class="form-control" id="insured_owner" name="insured_owner">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Owner  </p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="owner_type">Owner Type</label>
                    <select class="form-control" id="owner_type" name="owner_type">
                        <option value="individual">Individual</option>
                        <option value="trust">Trust</option>
                        <option value="corporation">Corporation</option>
                        <option value="partnership">Partnership</option>
                    </select>
                </div>
            </div>
        </div>
        

   
        
        {{-- div end --}}

        <br>
        <p class="card-description">Individual</p>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="relationship_to_insured">Relationship to Proposed Insured</label>
                    <select class="form-control" id="relationship_to_insured" name="relationship_to_insured">
                        <option value="parent">Parent</option>
                        <option value="grandparent">Grandparent</option>
                        <option value="great-grandparent">Great Grandparent</option>
                        <option value="stepparent">Stepparent</option>
                        <option value="legal-guardian">Legal Guardian</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ssn">Social Security No.</label>
                    <input type="text" class="form-control" id="ssn" name="ssn">
                </div>
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <div class="form-group">
                    <label for="middle_initial">Middle Initial</label>
                    <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <div class="form-group">
                    <label for="suffix">Suffix</label>
                    <input type="text" class="form-control" id="suffix" name="suffix">
                </div>
                <div class="form-group">
                    <label for="gender">Gender at Birth</label>
                    <select class="form-control" id="gender" name="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" class="form-control" id="age" name="age">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Owner Address and Contact Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Address same as Proposed Insured -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="same_as_proposed_insured">
                    <label class="form-check-label" for="same_as_proposed_insured">
                        Address same as Proposed Insured
                    </label>
                </div>
                <!-- Street Address -->
                <div class="form-group">
                    <label for="street_address">Street Address</label>
                    <input type="text" class="form-control" id="street_address" name="street_address">
                </div>
                <!-- City -->
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <!-- State -->
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <!-- Zip Code -->
                <div class="form-group">
                    <label for="zip_code">Zip Code</label>
                    <input type="text" class="form-control" id="zip_code" name="zip_code">
                </div>
            </div>
            <div class="col-md-6">
                <!-- E-Mail -->
                <div class="form-group">
                    <label for="email">E-Mail</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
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
                    <label for="amount_insurance">Amount of Insurance Applied for</label>
                    <input type="text" class="form-control" id="amount_insurance" name="amount_insurance">
                </div>
                <!-- Risk / Rate Class Applied For -->
                <div class="form-group">
                    <label for="risk_rate_class">Risk / Rate Class Applied For</label>
                    <select class="form-control" id="risk_rate_class" name="risk_rate_class">
                        <option value="standard">Standard</option>
                        <option value="preferred">Preferred</option>
                        <option value="substandard">Substandard</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Proposed Table -->
                <div class="form-group">
                    <label for="proposed_table">Proposed Table</label>
                    <input type="text" class="form-control" id="proposed_table" name="proposed_table">
                </div>
                <!-- Tobacco Status -->
                <div class="form-group">
                    <label for="tobacco_status">Tobacco Status</label>
                    <select class="form-control" id="tobacco_status" name="tobacco_status">
                        <option value="nonsmoker">Nonsmoker</option>
                        <option value="smoker">Smoker</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tobacco_status">Choose One</label>
                    <select class="form-control" id="ChooseOne" name="ChooseOne">
                        <option value="nonsmoker">1</option>
                        <option value="smoker">2</option>
                    </select>
                </div>

            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Premium Allocation</p>
        <p>Allocations</p>
        <div class="row">
            <div class="col-md-6">
                <!-- Fixed Account -->
                <div class="form-group">
                    <label for="fixed_account">Fixed Account</label>
                    <input type="text" class="form-control" id="fixed_account" name="fixed_account">
                </div>
                <!-- S&P 500 One-Year 100% Participation -->
                <div class="form-group">
                    <label for="sp_500_100_participation">S&P 500 One-Year 100% Participation</label>
                    <input type="text" class="form-control" id="sp_500_100_participation" name="sp_500_100_participation">
                </div>
                <!-- S&P 500 One-Year High Participation -->
                <div class="form-group">
                    <label for="sp_500_high_participation">S&P 500 One-Year High Participation</label>
                    <input type="text" class="form-control" id="sp_500_high_participation" name="sp_500_high_participation">
                </div>
            </div>
            <div class="col-md-6">
                <!-- S&P 500 One-Year Uncapped -->
                <div class="form-group">
                    <label for="sp_500_uncapped">S&P 500 One-Year Uncapped</label>
                    <input type="text" class="form-control" id="sp_500_uncapped" name="sp_500_uncapped">
                </div>
                <!-- BofA U.S. Agility Index: One-Year Uncapped -->
                <div class="form-group">
                    <label for="boa_us_agility">BofA U.S. Agility Index: One-Year Uncapped</label>
                    <input type="text" class="form-control" id="boa_us_agility" name="boa_us_agility">
                </div>
                <!-- Total -->
                <div class="form-group">
                    <label for="total">Total</label>
                    <input type="text" class="form-control" id="total" name="total">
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
                    <label for="adb_rider">Accidental Death Benefit Rider</label>
                    <input type="text" class="form-control" id="adb_rider" name="adb_rider">
                </div>
                <!-- Additional Insured Term Rider (self) -->
                <div class="form-group">
                    <label for="additional_insured_self">Additional Insured Term Rider (self)</label>
                    <input type="text" class="form-control" id="additional_insured_self" name="additional_insured_self">
                </div>
            </div>
            <div class="col-md-6">
                <!-- ADB Amount -->
                <div class="form-group">
                    <label for="adb_amount">ADB Amount</label>
                    <input type="text" class="form-control" id="adb_amount" name="adb_amount">
                </div>
                <!-- Amount for Additional Insured Term Rider -->
                <div class="form-group">
                    <label for="additional_insured_amount">Amount for Additional Insured Term Rider</label>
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
        <p class="card-description">Insurance History        </p>

        <div class="row">
            <div class="col-md-6">
                <!-- Accidental Death Benefit Rider -->
                <div class="form-group">
                    <label for="adb_rider">Accidental Death Benefit Rider</label>
                    <input type="text" class="form-control" id="adb_rider" name="adb_rider">
                </div>
                <!-- Additional Insured Term Rider (self) -->
                <div class="form-group">
                    <label for="additional_insured_self">Additional Insured Term Rider (self)</label>
                    <input type="text" class="form-control" id="additional_insured_self" name="additional_insured_self">
                </div>
            </div>
            <div class="col-md-6">
                <!-- ADB Amount -->
                <div class="form-group">
                    <label for="adb_amount">ADB Amount</label>
                    <input type="text" class="form-control" id="adb_amount" name="adb_amount">
                </div>
                <!-- Amount for Additional Insured Term Rider -->
                <div class="form-group">
                    <label for="additional_insured_amount">Amount for Additional Insured Term Rider</label>
                    <input type="text" class="form-control" id="additional_insured_amount" name="additional_insured_amount">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

      

        <div class="row">
            <div class="col-md-6">
                <!-- Policy for -->
                <div class="form-group">
                    <label for="existing_policy_for">Policy for</label>
                    <input type="text" class="form-control" id="existing_policy_for" name="existing_policy_for">
                </div>
                <!-- Is this a United of Omaha policy? -->
                <div class="form-group">
                    <label for="is_united_of_omaha">Is this a United of Omaha policy?</label>
                    <select class="form-control" id="is_united_of_omaha" name="is_united_of_omaha">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Policy Number -->
                <div class="form-group">
                    <label for="policy_number">Policy Number</label>
                    <input type="text" class="form-control" id="policy_number" name="policy_number">
                </div>
                <!-- Face Amount -->
                <div class="form-group">
                    <label for="face_amount">Face Amount</label>
                    <input type="text" class="form-control" id="face_amount" name="face_amount">
                </div>
            </div>
            <div class="col-md-6">
                <!-- To Be Replaced or Converted? -->
                <div class="form-group">
                    <label for="to_be_replaced">To Be Replaced or Converted?</label>
                    <select class="form-control" id="to_be_replaced" name="to_be_replaced">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Will this policy be replaced or used as a source of financing? -->
                <div class="form-group">
                    <label for="replace_or_financing">Will this policy be replaced or used as a source of financing?</label>
                    <input type="text" class="form-control" id="replace_or_financing" name="replace_or_financing">
                </div>
                <!-- Assigned or Sold? -->
                <div class="form-group">
                    <label for="assigned_or_sold">Assigned or Sold?</label>
                    <select class="form-control" id="assigned_or_sold" name="assigned_or_sold">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Date Sold -->
                <div class="form-group">
                    <label for="date_sold">Date Sold</label>
                    <input type="text" class="form-control" id="date_sold" name="date_sold">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <!-- Type of Policy -->
                <div class="form-group">
                    <label for="type_of_policy">Type of Policy</label>
                    <input type="text" class="form-control" id="type_of_policy" name="type_of_policy">
                </div>
                <!-- Pending? -->
                <div class="form-group">
                    <label for="pending">Pending?</label>
                    <select class="form-control" id="pending" name="pending">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Is this policy for Business or Personal? -->
                <div class="form-group">
                    <label for="policy_for">Is this policy for Business or Personal?</label>
                    <select class="form-control" id="policy_for" name="policy_for">
                        <option value="business">Business</option>
                        <option value="personal">Personal</option>
                    </select>
                </div>
                <!-- Year Issued -->
                <div class="form-group">
                    <label for="year_issued">Year Issued</label>
                    <input type="text" class="form-control" id="year_issued" name="year_issued">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

     

        <div class="row">
            <div class="col-md-6">
                <!-- Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract? -->
                <div class="form-group">
                    <label for="using_funds">Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract?</label>
                    <select class="form-control" id="using_funds" name="using_funds">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- The existing policy or contract is being replaced because -->
                <div class="form-group">
                    <label for="replacement_reason">The existing policy or contract is being replaced because</label>
                    <input type="text" class="form-control" id="replacement_reason" name="replacement_reason">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <!-- List of preprinted or electronic sales material presented -->
                <div class="form-group">
                    <label for="sales_material">List below the form number(s) and brief description(s) of preprinted or electronic sales material which was presented</label>
                    <textarea class="form-control" id="sales_material" name="sales_material" rows="3"></textarea>
                </div>
            </div>
        </div>
        
        {{-- div end --}}

      

        <div class="row">
            <div class="col-md-6">
                <!-- In the past 10 years, has the Proposed Insured been declined for life insurance coverage? -->
                <div class="form-group">
                    <label for="declined_coverage">In the past 10 years, has the Proposed Insured been declined for life insurance coverage?</label>
                    <select class="form-control" id="declined_coverage" name="declined_coverage">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Has the Proposed Insured been offered cash or any other consideration for obtaining this policy? -->
                <div class="form-group">
                    <label for="offered_cash">Has the Proposed Insured been offered cash or any other consideration for obtaining this policy?</label>
                    <select class="form-control" id="offered_cash" name="offered_cash">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Are you planning to enter into a finance arrangement to pay any premium payments due under this policy? -->
                <div class="form-group">
                    <label for="finance_arrangement">Are you planning to enter into a finance arrangement to pay any premium payments due under this policy?</label>
                    <select class="form-control" id="finance_arrangement" name="finance_arrangement">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years? -->
                <div class="form-group">
                    <label for="intent_to_sell">Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years?</label>
                    <select class="form-control" id="intent_to_sell" name="intent_to_sell">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <!-- Comments -->
                <div class="form-group">
                    <label for="comments">Comments</label>
                    <textarea class="form-control" id="comments" name="comments" rows="3"></textarea>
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

@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">AccumUl Answers- Full Application  </h4>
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
        <p class="card-description">Owner</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Owner Type -->
                <div class="form-group">
                    <label for="owner_type">Owner Type:</label>
                    <select class="form-control" id="owner_type" name="owner_type">
                        <option value="individual">Individual</option>
                        <option value="joint">Joint</option>
                        <option value="trust">Trust</option>
                        <option value="corporate">Corporate</option>
                    </select>
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Individual</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Relationship to Proposed Insured -->
                <div class="form-group">
                    <label for="relationship">Relationship to Proposed Insured:</label>
                    <input type="text" class="form-control" id="relationship" name="relationship">
                </div>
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
                <!-- Suffix -->
                <div class="form-group">
                    <label for="suffix">Suffix:</label>
                    <input type="text" class="form-control" id="suffix" name="suffix">
                </div>
                <!-- Gender at Birth -->
                <div class="form-group">
                    <label for="gender">Gender at Birth:</label>
                    <input type="text" class="form-control" id="gender" name="gender">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="dob">Date of Birth:</label>
                    <input type="date" class="form-control" id="dob" name="dob">
                </div>
                <!-- Age -->
                <div class="form-group">
                    <label for="age">Age:</label>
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
                <div class="form-group">
                    <label for="same_as_proposed">Address same as Proposed Insured:</label>
                    <select class="form-control" id="same_as_proposed" name="same_as_proposed">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- E-Mail -->
                <div class="form-group">
                    <label for="email">E-Mail:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Street Address -->
                <div class="form-group">
                    <label for="street_address">Street Address:</label>
                    <input type="text" class="form-control" id="street_address" name="street_address">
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
                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Employer </p>

        <div class="row">
            <div class="col-md-6">
                <!-- Employer Name -->
                <div class="form-group">
                    <label for="employer_name">Employer Name:</label>
                    <input type="text" class="form-control" id="employer_name" name="employer_name">
                </div>
                <!-- Officer Name -->
                <div class="form-group">
                    <label for="officer_name">Officer Name:</label>
                    <input type="text" class="form-control" id="officer_name" name="officer_name">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Position or Title -->
                <div class="form-group">
                    <label for="position_title">Position or Title:</label>
                    <input type="text" class="form-control" id="position_title" name="position_title">
                </div>
                <!-- Tax ID No. -->
                <div class="form-group">
                    <label for="tax_id">Tax ID No.:</label>
                    <input type="text" class="form-control" id="tax_id" name="tax_id">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Owner Address and Contact Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Address same as Proposed Insured -->
                <div class="form-group">
                    <label for="same_as_proposed">Address same as Proposed Insured:</label>
                    <select class="form-control" id="same_as_proposed" name="same_as_proposed">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- E-Mail -->
                <div class="form-group">
                    <label for="email">E-Mail:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Street Address -->
                <div class="form-group">
                    <label for="street_address">Street Address:</label>
                    <input type="text" class="form-control" id="street_address" name="street_address">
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
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Trust</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Trust Name -->
                <div class="form-group">
                    <label for="trust_name">Trust Name:</label>
                    <input type="text" class="form-control" id="trust_name" name="trust_name">
                </div>

                <div class="form-group">
                    <label for="Details">Details</label>
                    <input type="text" class="form-control" id="Details" name="Details">
                </div>
                <!-- Trustee #1 -->
                <div class="form-group">
                    <label for="trustee_1">Trustee #1:</label>
                    <input type="text" class="form-control" id="trustee_1" name="trustee_1">
                </div>
                <!-- Trustee #3 -->
                <div class="form-group">
                    <label for="trustee_3">Trustee #3:</label>
                    <input type="text" class="form-control" id="trustee_3" name="trustee_3">
                </div>
                <!-- Tax ID No. -->
                <div class="form-group">
                    <label for="tax_id">Tax ID No.:</label>
                    <input type="text" class="form-control" id="tax_id" name="tax_id">
                </div>
            </div>
            <div class="col-md-6">
                <!-- The Trust authorizes you to accept instructions from -->
                <div class="form-group">
                    <label for="trust_instructions">The Trust authorizes you to accept instructions from:</label>
                    <input type="text" class="form-control" id="trust_instructions" name="trust_instructions">
                </div>
                <!-- Trustee #2 -->
                <div class="form-group">
                    <label for="trustee_2">Trustee #2:</label>
                    <input type="text" class="form-control" id="trustee_2" name="trustee_2">
                </div>
                <!-- Trustee #4 -->
                <div class="form-group">
                    <label for="trustee_4">Trustee #4:</label>
                    <input type="text" class="form-control" id="trustee_4" name="trustee_4">
                </div>
                <!-- Date of Trust -->
                <div class="form-group">
                    <label for="date_of_trust">Date of Trust:</label>
                    <input type="date" class="form-control" id="date_of_trust" name="date_of_trust">
                </div>
            </div>

        </div>
        
        {{-- div end --}}


        <br>
        <p class="card-description">Owner Address and Contact Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Address same as Proposed Insured -->
                <div class="form-group">
                    <label for="same_as_proposed">Address same as Proposed Insured:</label>
                    <select class="form-control" id="same_as_proposed" name="same_as_proposed">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- E-Mail -->
                <div class="form-group">
                    <label for="email">E-Mail:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Street Address -->
                <div class="form-group">
                    <label for="street_address">Street Address:</label>
                    <input type="text" class="form-control" id="street_address" name="street_address">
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
            </div>

        </div>
        
        {{-- div end --}}


        <br>
        <p class="card-description">Plan Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Amount of Insurance Applied for (1) -->
                <div class="form-group">
                    <label for="amount_applied_1">Amount of Insurance Applied for:</label>
                    <input type="text" class="form-control" id="amount_applied_1" name="amount_applied_1">
                </div>
                <!-- Risk / Rate Class Applied For -->
                <div class="form-group">
                    <label for="risk_rate_class">Risk / Rate Class Applied For:</label>
                    <input type="text" class="form-control" id="risk_rate_class" name="risk_rate_class">
                </div>
                <!-- Tobacco Status -->
                <div class="form-group">
                    <label for="tobacco_status">Tobacco Status:</label>
                    <input type="text" class="form-control" id="tobacco_status" name="tobacco_status">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Amount of Insurance Applied for (2) -->
                <div class="form-group">
                    <label for="amount_applied_2">Amount of Insurance Applied for:</label>
                    <input type="text" class="form-control" id="amount_applied_2" name="amount_applied_2">
                </div>
                <!-- Proposed Table -->
                <div class="form-group">
                    <label for="proposed_table">Proposed Table:</label>
                    <input type="text" class="form-control" id="proposed_table" name="proposed_table">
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
                    <input type="text" class="form-control" id="adb_rider" name="adb_rider">
                </div>
                <!-- Additional Insured Term Rider (self) -->
                <div class="form-group">
                    <label for="term_rider_self">Additional Insured Term Rider (self):</label>
                    <input type="text" class="form-control" id="term_rider_self" name="term_rider_self">
                </div>

                <div class="form-group">
                    <label for="term_rider_amount">Amount:</label>
                    <input type="text" class="form-control" id="term_rider_amount" name="term_rider_amount">
                </div>
            </div>
            <div class="col-md-6">
                <!-- ADB Amount -->
                <div class="form-group">
                    <label for="adb_amount">ADB Amount:</label>
                    <input type="text" class="form-control" id="adb_amount" name="adb_amount">
                </div>
                <!-- Additional Insured Term Rider (others) -->
                <div class="form-group">
                    <label for="term_rider_others">Additional Insured Term Rider (others):</label>
                    <input type="text" class="form-control" id="term_rider_others" name="term_rider_others">
                </div>
                <!-- Amount -->
                <div class="form-group">
                    <label for="term_rider_amount">Amount:</label>
                    <input type="text" class="form-control" id="term_rider_amount" name="term_rider_amount">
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
        <p class="card-description">Other Insured</p>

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
                    <input type="text" class="form-control" id="gender" name="gender">
                </div>
                <!-- Relationship to Proposed Insured -->
                <div class="form-group">
                    <label for="relationship">Relationship to Proposed Insured:</label>
                    <input type="text" class="form-control" id="relationship" name="relationship">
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
                <!-- Telephone Number -->
                <div class="form-group">
                    <label for="telephone">Telephone Number:</label>
                    <input type="tel" class="form-control" id="telephone" name="telephone">
                </div>
            </div>
            <div class="col-md-6">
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
                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>



        </div>
        
        {{-- div end --}}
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
                    <label for="dl_number">Driver's License No.:</label>
                    <input type="text" class="form-control" id="dl_number" name="dl_number">
                </div>
                <!-- Driver's License State -->
                <div class="form-group">
                    <label for="dl_state">Driver's License State:</label>
                    <input type="text" class="form-control" id="dl_state" name="dl_state">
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
                    <label for="license_suspension">Has the Proposed Insured's Driver's License been suspended or revoked for legal reasons?</label>
                    <select class="form-control" id="license_suspension" name="license_suspension">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Legal reasons for Driver's License suspension -->
                <div class="form-group">
                    <label for="suspension_reason">Please provide legal reasons:</label>
                    <textarea class="form-control" id="suspension_reason" name="suspension_reason" rows="3"></textarea>
                </div>
                <!-- Does the Proposed Insured have a medical condition that prevents him/her from obtaining a Driver's License? -->
                <div class="form-group">
                    <label for="medical_condition">Does the Proposed Insured have a medical condition that prevents him/her from obtaining a Driver's License?</label>
                    <select class="form-control" id="medical_condition" name="medical_condition">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Medical conditions -->
                <div class="form-group">
                    <label for="medical_conditions">Please list the medical condition(s):</label>
                    <textarea class="form-control" id="medical_conditions" name="medical_conditions" rows="3"></textarea>
                </div>
                <!-- Explanation why Proposed Insured does not have a Driver's License -->
                <div class="form-group">
                    <label for="no_license_reason">Explain why the Proposed Insured does not have a Driver's License:</label>
                    <textarea class="form-control" id="no_license_reason" name="no_license_reason" rows="3"></textarea>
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
            </div>
        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Other Insured Beneficiaries</p>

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
        <p class="card-description">Finances</p>

         <div class="row">
            <div class="form-group">
                <label for="insurance_purpose">What is the purpose of this insurance?</label>
                <select class="form-control" id="insurance_purpose" name="insurance_purpose">
                    <option value="protection">Protection</option>
                    <option value="investment">Investment</option>
                    <option value="retirement">Retirement</option>
                    <option value="estate_planning">Estate Planning</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
       </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Purpose of Insurance - Personal</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="insurance_purpose">Purpose of Insurance</label>
                    <select class="form-control" id="insurance_purpose" name="insurance_purpose">
                        <option value="income_replacement">Income Replacement</option>
                        <option value="debt_repayment">Debt Repayment</option>
                        <option value="estate_conservation">Estate Conservation</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="details">Details</label>
                    <textarea class="form-control" id="details" name="details" rows="3"></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="gross_annual_income">Gross Annual Income</label>
                    <input type="text" class="form-control" id="gross_annual_income" name="gross_annual_income">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="total_assets">Total Assets</label>
                    <input type="text" class="form-control" id="total_assets" name="total_assets">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="total_liabilities">Total Liabilities</label>
                    <input type="text" class="form-control" id="total_liabilities" name="total_liabilities">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="bankruptcy_judgments_liens">Bankruptcy, Judgments, or Liens in past 5 years</label>
                    <textarea class="form-control" id="bankruptcy_judgments_liens" name="bankruptcy_judgments_liens" rows="3"></textarea>
                </div>
            </div>
        </div>
        
        
        {{-- div end --}}

        <br>
        <p class="card-description">Purpose of Insurance - Business</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="buy_sell_type">Buy/Sell Agreement Type</label>
                    <select class="form-control" id="buy_sell_type" name="buy_sell_type">
                        <option value="entity_stock_redemption">Entity/Stock Redemption</option>
                        <option value="cross_purchase">Cross Purchase</option>
                        <option value="wait_and_see">Wait-and-See</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="buy_sell_details">Buy/Sell Agreement Details</label>
                    <textarea class="form-control" id="buy_sell_details" name="buy_sell_details" rows="3"></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="key_person">Key Person</label>
                    <textarea class="form-control" id="key_person" name="key_person" rows="3"></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="key_person_details">Key Person Details (Special Skills, Relationship)</label>
                    <textarea class="form-control" id="key_person_details" name="key_person_details" rows="3"></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="proposed_insured_salary">Proposed Insured's Salary (include bonus)</label>
                    <input type="text" class="form-control" id="proposed_insured_salary" name="proposed_insured_salary">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="company_book_value">Company Book Value</label>
                    <input type="text" class="form-control" id="company_book_value" name="company_book_value">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="company_market_value">Company Market Value</label>
                    <input type="text" class="form-control" id="company_market_value" name="company_market_value">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="proposed_insured_ownership_percentage">Proposed Insured's % Ownership</label>
                    <input type="text" class="form-control" id="proposed_insured_ownership_percentage" name="proposed_insured_ownership_percentage">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="proposed_insured_ownership_market_value">Market Value of Proposed Insured's Ownership</label>
                    <input type="text" class="form-control" id="proposed_insured_ownership_market_value" name="proposed_insured_ownership_market_value">
                </div>
            </div>
        </div>
        
        
        {{-- div end --}}

        <br>
        <p class="card-description">Business Insurance Carried by Other Owners, Officers, Partners or Key Persons:</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Name -->
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name">
                </div>
                <!-- Amounts Now Carried and Company -->
                <div class="form-group">
                    <label for="amounts_carried">Amounts Now Carried and Company:</label>
                    <input type="text" class="form-control" id="amounts_carried" name="amounts_carried">
                </div>
                <!-- Within the past 5 years, has the business filed for bankruptcy or had any judgments or liens filed against it? -->
                <div class="form-group">
                    <label for="business_bankruptcy">Within the past 5 years, has the business filed for bankruptcy or had any judgments or liens filed against it?</label>
                    <select class="form-control" id="business_bankruptcy" name="business_bankruptcy">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Title and Interest -->
                <div class="form-group">
                    <label for="title_interest">Title and Interest:</label>
                    <input type="text" class="form-control" id="title_interest" name="title_interest">
                </div>
                <!-- Amount Now Applied For and Company -->
                <div class="form-group">
                    <label for="amounts_applied">Amount Now Applied For and Company:</label>
                    <input type="text" class="form-control" id="amounts_applied" name="amounts_applied">
                </div>
                <!-- Please explain and provide the filing and discharge dates -->
                <div class="form-group">
                    <label for="bankruptcy_explanation">Please explain and provide the filing and discharge dates:</label>
                    <textarea class="form-control" id="bankruptcy_explanation" name="bankruptcy_explanation" rows="3"></textarea>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Business Insurance Questionnaire</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Name of Company -->
                <div class="form-group">
                    <label for="company_name">Name of Company:</label>
                    <input type="text" class="form-control" id="company_name" name="company_name">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Type of Organization -->
                <div class="form-group">
                    <label for="organization_type">Type of Organization:</label>
                    <select class="form-control" id="organization_type" name="organization_type">
                        <option value="corporation">Corporation</option>
                        <option value="partnership">Partnership</option>
                        <option value="sole_proprietorship">Sole Proprietorship</option>
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Current Company Book Value</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Assets -->
                <div class="form-group">
                    <label for="assets">Assets:</label>
                    <input type="text" class="form-control" id="assets" name="assets">
                </div>
                <!-- Liabilities -->
                <div class="form-group">
                    <label for="liabilities">Liabilities:</label>
                    <input type="text" class="form-control" id="liabilities" name="liabilities">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Net Worth -->
                <div class="form-group">
                    <label for="net_worth">Net Worth:</label>
                    <input type="text" class="form-control" id="net_worth" name="net_worth">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Current Company Market Value</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Market Value -->
                <div class="form-group">
                    <label for="market_value">Market Value:</label>
                    <input type="text" class="form-control" id="market_value" name="market_value">
                </div>
                <!-- Insured's % Ownership -->
                <div class="form-group">
                    <label for="ownership_percentage">Insured's % Ownership:</label>
                    <input type="text" class="form-control" id="ownership_percentage" name="ownership_percentage">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Market Value of Insured's Ownership -->
                <div class="form-group">
                    <label for="ownership_value">Market Value of Insured's Ownership:</label>
                    <input type="text" class="form-control" id="ownership_value" name="ownership_value">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Company Net Profit - Past Two Years (Before taxes and bonuses)</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Previous Year -->
                <div class="form-group">
                    <label for="previous_year">Previous Year:</label>
                    <input type="text" class="form-control" id="previous_year" name="previous_year">
                </div>
                <div class="form-group">
                    <label for="previous_amount">Amount:</label>
                    <input type="text" class="form-control" id="previous_amount" name="previous_amount">
                </div>
                <!-- Current Year -->
                <div class="form-group">
                    <label for="current_year">Current Year:</label>
                    <input type="text" class="form-control" id="current_year" name="current_year">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Amount -->
                <div class="form-group">
                    <label for="previous_amount">Amount:</label>
                    <input type="text" class="form-control" id="previous_amount" name="previous_amount">
                </div>
                <!-- This Year (Est.) -->
                <div class="form-group">
                    <label for="this_year">This Year (Est.):</label>
                    <input type="text" class="form-control" id="this_year" name="this_year">
                </div>
                <!-- What other Stockholders, Partners or Key persons are also being insured in favor of the Company? -->
                <div class="form-group">
                    <label for="other_insureds">What other Stockholders, Partners or Key persons are also being insured in favor of the Company?</label>
                    <textarea class="form-control" id="other_insureds" name="other_insureds" rows="3"></textarea>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Purpose of Insurance</p>
        <div class="row">
            <div class="col-md-6">
                <!-- Key Person -->
                <div class="form-group">
                    <label for="key_person">Key Person:</label>
                    <input type="text" class="form-control" id="key_person" name="key_person">
                </div>
                <!-- Business Loan -->
                <div class="form-group">
                    <label for="business_loan">Business Loan:</label>
                    <input type="text" class="form-control" id="business_loan" name="business_loan">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Buy-Sell Funding -->
                <div class="form-group">
                    <label for="buy_sell_funding">Buy-Sell Funding:</label>
                    <input type="text" class="form-control" id="buy_sell_funding" name="buy_sell_funding">
                </div>
                <!-- Other Purpose -->
                <div class="form-group">
                    <label for="other_purpose">Other Purpose:</label>
                    <input type="text" class="form-control" id="other_purpose" name="other_purpose">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Key Person</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Salary -->
                <div class="form-group">
                    <label for="salary">Salary:</label>
                    <input type="text" class="form-control" id="salary" name="salary">
                </div>
                <!-- Total Compensation -->
                <div class="form-group">
                    <label for="total_compensation">Total Compensation:</label>
                    <input type="text" class="form-control" id="total_compensation" name="total_compensation">
                </div>
                <!-- Why is this person to be insured important? -->
                <div class="form-group">
                    <label for="insured_importance">Why is this person to be insured important?</label>
                    <textarea class="form-control" id="insured_importance" name="insured_importance" rows="3"></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Bonus -->
                <div class="form-group">
                    <label for="bonus">Bonus:</label>
                    <input type="text" class="form-control" id="bonus" name="bonus">
                </div>
                <!-- Insured's % of business ownership -->
                <div class="form-group">
                    <label for="ownership_percentage">Insured's % of business ownership:</label>
                    <input type="text" class="form-control" id="ownership_percentage" name="ownership_percentage">
                </div>
                <!-- What special skills/relationships does this person possess? -->
                <div class="form-group">
                    <label for="special_skills">What special skills/relationships does this person possess?</label>
                    <textarea class="form-control" id="special_skills" name="special_skills" rows="3"></textarea>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Buy-Sell Funding</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Insured's % of business ownership -->
                <div class="form-group">
                    <label for="ownership_percentage">Insured's % of business ownership:</label>
                    <input type="text" class="form-control" id="ownership_percentage" name="ownership_percentage">
                </div>
                <!-- Type of Agreement -->
                <div class="form-group">
                    <label for="agreement_type">Type of Agreement:</label>
                    <input type="text" class="form-control" id="agreement_type" name="agreement_type">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Fair market value of the business -->
                <div class="form-group">
                    <label for="business_value">Fair market value of the business:</label>
                    <input type="text" class="form-control" id="business_value" name="business_value">
                </div>
                <!-- Are all business owners being insured? -->
                <div class="form-group">
                    <label for="all_insured">Are all business owners being insured?</label>
                    <select class="form-control" id="all_insured" name="all_insured">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Why not? -->
                <div class="form-group">
                    <label for="reason_not_insured">Why not?</label>
                    <textarea class="form-control" id="reason_not_insured" name="reason_not_insured" rows="3"></textarea>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Business Loan</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Name/Address of lender -->
                <div class="form-group">
                    <label for="lender_info">Name/Address of lender:</label>
                    <input type="text" class="form-control" id="lender_info" name="lender_info">
                </div>
                <!-- Date and term of loan -->
                <div class="form-group">
                    <label for="loan_term">Date and term of loan:</label>
                    <input type="text" class="form-control" id="loan_term" name="loan_term">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Amount of loan -->
                <div class="form-group">
                    <label for="loan_amount">Amount of loan:</label>
                    <input type="text" class="form-control" id="loan_amount" name="loan_amount">
                </div>
                <!-- Is lender requiring this insurance? -->
                <div class="form-group">
                    <label for="lender_insurance">Is lender requiring this insurance?</label>
                    <select class="form-control" id="lender_insurance" name="lender_insurance">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Purpose of loan -->
                <div class="form-group">
                    <label for="loan_purpose">Purpose of loan:</label>
                    <textarea class="form-control" id="loan_purpose" name="loan_purpose" rows="3"></textarea>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Other Purpose</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Details -->
                <div class="form-group">
                    <label for="insurance_details">Details:</label>
                    <textarea class="form-control" id="insurance_details" name="insurance_details" rows="3"></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Total amount of business-owned insurance on proposed insured -->
                <div class="form-group">
                    <label for="business_insurance_amount">Total amount of business-owned insurance on proposed insured:</label>
                    <input type="text" class="form-control" id="business_insurance_amount" name="business_insurance_amount">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Please enter all business insurance carried by other Owners, Officers, Partners or Key Persons in grid below</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Name -->
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name">
                </div>
                <!-- Amount Now Carried and Company -->
                <div class="form-group">
                    <label for="amount_carried">Amount Now Carried and Company:</label>
                    <input type="text" class="form-control" id="amount_carried" name="amount_carried">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Title and Interest -->
                <div class="form-group">
                    <label for="title_interest">Title and Interest:</label>
                    <input type="text" class="form-control" id="title_interest" name="title_interest">
                </div>
                <!-- Amount Now Applied for and Company -->
                <div class="form-group">
                    <label for="amount_applied">Amount Now Applied for and Company:</label>
                    <input type="text" class="form-control" id="amount_applied" name="amount_applied">
                </div>
            </div>

        </div>
        
        {{-- div end --}}
        
        <br>
        <div class="col-12 grid-margin">
            <button type="submit" class="btn btn-primary mr-2" >Add More </button> 
        
        </div>

            <br>
         <p class="card-description">Insurance History</p>

         <div class="row">
            <div class="col-md-6">
                <!-- Have you been offered cash, or any other consideration for obtaining this policy? -->
                <div class="form-group">
                    <label for="offered_cash">Have you been offered cash, or any other consideration for obtaining this policy?</label>
                    <select class="form-control" id="offered_cash" name="offered_cash">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Are you planning to enter into a finance arrangement to pay any premium payments due under this policy? -->
                <div class="form-group">
                    <label for="finance_arrangement">Are you planning to enter into a finance arrangement to pay any premium payments due under this policy?</label>
                    <select class="form-control" id="finance_arrangement" name="finance_arrangement">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Do you have existing life insurance or annuity contracts with the company or any other company? -->
                <div class="form-group">
                    <label for="existing_insurance">Do you have existing life insurance or annuity contracts with the company or any other company?</label>
                    <select class="form-control" id="existing_insurance" name="existing_insurance">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years? -->
                <div class="form-group">
                    <label for="sell_transfer">Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years?</label>
                    <select class="form-control" id="sell_transfer" name="sell_transfer">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- In the past 12 months, have you applied for any life insurance or do you have any life insurance currently pending, excluding this application? -->
                <div class="form-group">
                    <label for="applied_insurance">In the past 12 months, have you applied for any life insurance or do you have any life insurance currently pending, excluding this application?</label>
                    <select class="form-control" id="applied_insurance" name="applied_insurance">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Will this insurance replace or change any existing life insurance or annuity contract with the company or any other company? -->
                <div class="form-group">
                    <label for="replace_insurance">Will this insurance replace or change any existing life insurance or annuity contract with the company or any other company?</label>
                    <select class="form-control" id="replace_insurance" name="replace_insurance">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

        </div>
        
		 {{-- div end --}}

         <br>

         <div class="row">
            <div class="col-md-6">
                <!-- Existing Insurance Details -->
                <div class="form-group">
                    <label for="existing_insurance_details">Existing Insurance Details:</label>
                    <textarea class="form-control" id="existing_insurance_details" name="existing_insurance_details" rows="3"></textarea>
                </div>
                <!-- Company -->
                <div class="form-group">
                    <label for="existing_company">Company:</label>
                    <input type="text" class="form-control" id="existing_company" name="existing_company">
                </div>
                <!-- Face Amount -->
                <div class="form-group">
                    <label for="face_amount">Face Amount:</label>
                    <input type="text" class="form-control" id="face_amount" name="face_amount">
                </div>
                <!-- Will this policy be replaced, or used as a source of financing? -->
                <div class="form-group">
                    <label for="replacement_financing">Will this policy be replaced, or used as a source of financing?</label>
                    <select class="form-control" id="replacement_financing" name="replacement_financing">
                        <option value="replace">Replace</option>
                        <option value="finance">Finance</option>
                    </select>
                </div>
                <!-- Date Sold -->
                <div class="form-group">
                    <label for="date_sold">Date Sold:</label>
                    <input type="date" class="form-control" id="date_sold" name="date_sold">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Policy for -->
                <div class="form-group">
                    <label for="policy_for">Policy for:</label>
                    <input type="text" class="form-control" id="policy_for" name="policy_for">
                </div>
                <!-- Is this a United of Omaha policy? -->
                <div class="form-group">
                    <label for="united_omaha_policy">Is this a United of Omaha policy?</label>
                    <select class="form-control" id="united_omaha_policy" name="united_omaha_policy">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <!-- Policy Number -->
                <div class="form-group">
                    <label for="policy_number">Policy Number:</label>
                    <input type="text" class="form-control" id="policy_number" name="policy_number">
                </div>
                <!-- To Be Replaced or Converted? -->
                <div class="form-group">
                    <label for="replaced_converted">To Be Replaced or Converted?</label>
                    <select class="form-control" id="replaced_converted" name="replaced_converted">
                        <option value="replace">Replace</option>
                        <option value="convert">Convert</option>
                    </select>
                </div>
                <!-- Assigned or Sold? -->
                <div class="form-group">
                    <label for="assigned_sold">Assigned or Sold?</label>
                    <select class="form-control" id="assigned_sold" name="assigned_sold">
                        <option value="assigned">Assigned</option>
                        <option value="sold">Sold</option>
                    </select>
                </div>
            </div>

        </div>
        
		 {{-- div end --}}

         <br>
         <p class="card-description">Life One</p>

         <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="discontinuing_premium_payments">Are you considering discontinuing making premium payments, surrendering, forfeiting, assigning to the insurer, or otherwise terminating your existing policy or contract?</label>
                    <select class="form-control" id="discontinuing_premium_payments" name="discontinuing_premium_payments">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="using_funds_for_premiums">Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract?</label>
                    <select class="form-control" id="using_funds_for_premiums" name="using_funds_for_premiums">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="existing_policy_replacement_reason">The existing policy or contract is being replaced because</label>
                    <input type="text" class="form-control" id="existing_policy_replacement_reason" name="existing_policy_replacement_reason">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="state_requirement">Your state requires that you ask the client if they want the replacement form read to them.</label>
                    <input type="checkbox" id="state_requirement" name="state_requirement">
                </div>
            </div>

          
        </div>

        <div class="row">
            
            <div class="col">
                <div class="form-group">
                    <label for="sales_material">List below the form number(s) and brief description(s) of preprinted or electronic sales material which was presented</label>
                    <textarea class="form-control" id="sales_material" name="sales_material" rows="3"></textarea>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="details">Details</label>
                    <input type="text" class="form-control" id="details" name="details">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="">Click here if they do not want the form read, or click "View Forms" at the top of the screen to read the form to the client.</label>
                    <input type="checkbox" id="" name="field">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="">None</label>
                    <input type="checkbox" id="" name="None">
                </div>
            </div>
        </div>
        
        
		 {{-- div end --}}

         <br>
         <p class="card-description">Life Two</p>

         <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="discontinuing_premium_payments">Are you considering discontinuing making premium payments, surrendering, forfeiting, assigning to the insurer, or otherwise terminating your existing policy or contract?</label>
                    <select class="form-control" id="discontinuing_premium_payments" name="discontinuing_premium_payments">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="using_funds_for_premiums">Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract?</label>
                    <select class="form-control" id="using_funds_for_premiums" name="using_funds_for_premiums">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="existing_policy_replacement_reason">The existing policy or contract is being replaced because</label>
                    <input type="text" class="form-control" id="existing_policy_replacement_reason" name="existing_policy_replacement_reason">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="state_requirement">Your state requires that you ask the client if they want the replacement form read to them.</label>
                    <input type="checkbox" id="state_requirement" name="state_requirement">
                </div>
            </div>

          
        </div>

        <div class="row">
            
            <div class="col">
                <div class="form-group">
                    <label for="sales_material">List below the form number(s) and brief description(s) of preprinted or electronic sales material which was presented</label>
                    <textarea class="form-control" id="sales_material" name="sales_material" rows="3"></textarea>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="details">Details</label>
                    <input type="text" class="form-control" id="details" name="details">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="">Click here if they do not want the form read, or click "View Forms" at the top of the screen to read the form to the client.</label>
                    <input type="checkbox" id="" name="field">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="">None</label>
                    <input type="checkbox" id="" name="None">
                </div>
            </div>
        </div>
        
		 {{-- div end --}}

         <br>
         <p class="card-description">HIV Consent (Life One)
            Name of Physician for reporting a possible positive test result:
         </p>

         <div class="row">
            <div class="col-md-6">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <!-- Address -->
                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" class="form-control" id="address" name="address">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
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
                <!-- Zip -->
                <div class="form-group">
                    <label for="zip">Zip:</label>
                    <input type="text" class="form-control" id="zip" name="zip">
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

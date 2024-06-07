@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">living promise Final Expense  </h4>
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
                    <label for="office_name">Office Name:</label>
                    <input type="text" class="form-control" id="office_name" name="office_name">
                </div>
                <div class="form-group">
                    <label for="office_name">Split %</label>
                    <input type="text" class="form-control" id="Split" name="Split">
                </div>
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
        <p class="card-description">Insurance History</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Have you been offered cash... -->
                <div class="form-group">
                    <label for="offered_cash">Have you been offered cash, or any other consideration for obtaining this policy?</label>
                    <select class="form-control" id="offered_cash" name="offered_cash">
                        <!-- Options for offered cash -->
                    </select>
                </div>
                <!-- Are you planning to enter into a finance arrangement... -->
                <div class="form-group">
                    <label for="finance_arrangement">Are you planning to enter into a finance arrangement to pay any premium payments due under this policy?</label>
                    <select class="form-control" id="finance_arrangement" name="finance_arrangement">
                        <!-- Options for finance arrangement -->
                    </select>
                </div>
                <!-- Do you intend to sell or transfer ownership... -->
                <div class="form-group">
                    <label for="transfer_ownership">Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years?</label>
                    <select class="form-control" id="transfer_ownership" name="transfer_ownership">
                        <!-- Options for transfer ownership -->
                    </select>
                </div>
                <!-- Details -->
                <div class="form-group">
                    <label for="details">If you have answered yes to any of the above questions, please provide details:</label>
                    <textarea class="form-control" id="details" name="details" rows="4"></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <!-- In the past 12 months, have you applied for... -->
                <div class="form-group">
                    <label for="applied_life_insurance">In the past 12 months, have you applied for any life insurance or do you have any life insurance currently pending, excluding this application?</label>
                    <select class="form-control" id="applied_life_insurance" name="applied_life_insurance">
                        <!-- Options for applied life insurance -->
                    </select>
                </div>
                <!-- Do you have existing life insurance or annuity contracts... -->
                <div class="form-group">
                    <label for="existing_insurance">Do you have existing life insurance or annuity contracts with the company or any other company?</label>
                    <select class="form-control" id="existing_insurance" name="existing_insurance">
                        <!-- Options for existing insurance -->
                    </select>
                </div>
                <!-- Will this insurance replace or change... -->
                <div class="form-group">
                    <label for="replace_insurance">Will this insurance replace or change any existing life insurance or annuity contract with the company or any other company?</label>
                    <select class="form-control" id="replace_insurance" name="replace_insurance">
                        <!-- Options for replace insurance -->
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <div class="row">
            <div class="col-md-6">
                <!-- Policy for -->
                <div class="form-group">
                    <label for="policy_for">Policy for</label>
                    <input type="text" class="form-control" id="policy_for" name="policy_for">
                </div>
                <!-- Is this a United of Omaha policy? -->
                <div class="form-group">
                    <label for="is_united_of_omaha">Is this a United of Omaha policy?</label>
                    <select class="form-control" id="is_united_of_omaha" name="is_united_of_omaha">
                        <!-- Options for United of Omaha policy -->
                    </select>
                </div>
                <!-- Company -->
                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" class="form-control" id="company" name="company">
                </div>
                <!-- Policy Number -->
                <div class="form-group">
                    <label for="policy_number">Policy Number</label>
                    <input type="text" class="form-control" id="policy_number" name="policy_number">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Face Amount -->
                <div class="form-group">
                    <label for="face_amount">Face Amount</label>
                    <input type="text" class="form-control" id="face_amount" name="face_amount">
                </div>
                <!-- To Be Replaced or Converted? -->
                <div class="form-group">
                    <label for="replace_or_convert">To Be Replaced or Converted?</label>
                    <select class="form-control" id="replace_or_convert" name="replace_or_convert">
                        <!-- Options for replace or convert -->
                    </select>
                </div>
                <!-- Will this policy be replaced... -->
                <div class="form-group">
                    <label for="replace_source_financing">Will this policy be replaced, or used as a source of financing?</label>
                    <select class="form-control" id="replace_source_financing" name="replace_source_financing">
                        <!-- Options for replace or financing -->
                    </select>
                </div>
                <!-- Assigned or Sold? -->
                <div class="form-group">
                    <label for="assigned_or_sold">Assigned or Sold?</label>
                    <select class="form-control" id="assigned_or_sold" name="assigned_or_sold">
                        <!-- Options for assigned or sold -->
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <!-- Date Sold -->
                <div class="form-group">
                    <label for="date_sold">Date Sold</label>
                    <input type="date" class="form-control" id="date_sold" name="date_sold">
                </div>
                <!-- Type of Policy -->
                <div class="form-group">
                    <label for="type_of_policy">Type of Policy</label>
                    <input type="text" class="form-control" id="type_of_policy" name="type_of_policy">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Pending? -->
                <div class="form-group">
                    <label for="pending">Pending?</label>
                    <select class="form-control" id="pending" name="pending">
                        <!-- Options for pending -->
                    </select>
                </div>
                <!-- Is this policy for Business or Personal? -->
                <div class="form-group">
                    <label for="policy_purpose">Is this policy for Business or Personal?</label>
                    <select class="form-control" id="policy_purpose" name="policy_purpose">
                        <!-- Options for policy purpose -->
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

        <br>
        <p class="card-description">Plan Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Maximum coverage allowed message -->
                <div class="form-group">
                    <label for="insurance_applied_for">This is the maximum coverage allowed based on existing United of Omaha policies:</label>
                    <input type="text" class="form-control" id="Omahapolicies" name="Omahapolicies">
                </div>
            </div>
            <div class="col-md-6">

             
                <!-- Amount of Insurance Applied for -->
                <div class="form-group">
                    <label for="insurance_applied_for">Amount of Insurance Applied for</label>
                    <input type="text" class="form-control" id="insurance_applied_for" name="insurance_applied_for">
                </div>
                <!-- Risk / Rate Class Applied For -->
                <div class="form-group">
                    <label for="risk_rate_class">Risk / Rate Class Applied For</label>
                    <input type="text" class="form-control" id="risk_rate_class" name="risk_rate_class">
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

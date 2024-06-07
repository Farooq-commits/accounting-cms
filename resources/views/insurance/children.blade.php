@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Children's Whole Life  </h4>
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
        <p class="card-description">Owner</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Will the relationship of the Owner to the Proposed Insured(s) be either parent, grandparent, great grandparent, stepparent or legal guardian? -->
                <div class="form-group">
                    <label for="relationship_owner">Will the relationship of the Owner to the Proposed Insured(s) be either parent, grandparent, great grandparent, stepparent or legal guardian?</label>
                    <select class="form-control" id="relationship_owner" name="relationship_owner">
                        <option value="parent">Parent</option>
                        <option value="grandparent">Grandparent</option>
                        <option value="great_grandparent">Great Grandparent</option>
                        <option value="stepparent">Stepparent</option>
                        <option value="legal_guardian">Legal Guardian</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="gender">Gender at Birth:</label>
                    <input type="text" class="form-control" id="gender" name="gender">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="dob">Date of Birth:</label>
                    <input type="text" class="form-control" id="dob" name="dob">
                </div>
                <!-- Age -->
                <div class="form-group">
                    <label for="age">Age:</label>
                    <input type="text" class="form-control" id="age" name="age">
                </div>


            </div>
            <div class="col-md-6">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Middle Name:</label>
                    <input type="text" class="form-control" id="Middle_name" name="Middle_name">
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <!-- Suffix -->
                <div class="form-group">
                    <label for="suffix">Suffix:</label>
                    <input type="text" class="form-control" id="suffix" name="suffix">
                </div>
                <!-- Social Security No. -->
                <div class="form-group">
                    <label for="ssn">Social Security No.:</label>
                    <input type="text" class="form-control" id="ssn" name="ssn">
                </div>
                <!-- Gender at Birth -->
          
            </div>

        </div>
        
        {{-- div end --}}
        
        <br>
        <p class="card-description">Owner Address and Contact Information</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Address same as Proposed Insured -->
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="address_same" name="address_same">
                        <label class="form-check-label" for="address_same">
                            Address same as Proposed Insured
                        </label>
                    </div>
                </div>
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
                <!-- Would you like to appoint a Secondary Addressee? -->
                <div class="form-group">
                    <label for="secondary_addressee">Would you like to appoint a Secondary Addressee?</label>
                    <select class="form-control" id="secondary_addressee" name="secondary_addressee">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Secondary Addressee</p>

        <div class="row">
            <div class="col-md-6">
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                </div>
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <!-- Suffix -->
                <div class="form-group">
                    <label for="suffix">Suffix:</label>
                    <input type="text" class="form-control" id="suffix" name="suffix">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Mailing Address -->
                <div class="form-group">
                    <label for="mailing_address">Mailing Address:</label>
                    <input type="text" class="form-control" id="mailing_address" name="mailing_address">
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
        <p class="card-description">Proposed Insured</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Select Owner's relationship to the Proposed Insured -->
                <div class="form-group">
                    <label for="relationship">Owner's relationship to the Proposed Insured:</label>
                    <select class="form-control" id="relationship" name="relationship">
                        <!-- Options for the relationship -->
                    </select>
                </div>
                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                </div>
                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <!-- Suffix -->
                <div class="form-group">
                    <label for="suffix">Suffix:</label>
                    <input type="text" class="form-control" id="suffix" name="suffix">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Social Security No. -->
                <div class="form-group">
                    <label for="ssn">Social Security No.:</label>
                    <input type="text" class="form-control" id="ssn" name="ssn">
                </div>
                <!-- Gender -->
                <div class="form-group">
                    <label for="gender">Gender:</label>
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
                <!-- Amount of Insurance Applied for -->
                <div class="form-group">
                    <label for="insurance_amount">Amount of Insurance Applied for:</label>
                    <input type="text" class="form-control" id="insurance_amount" name="insurance_amount">
                </div>
                <!-- Is the insured a legal permanent resident of the United States? -->
                <div class="form-group">
                    <label for="resident_status">Is the insured a legal permanent resident of the United States?</label>
                    <select class="form-control" id="resident_status" name="resident_status">
                        <!-- Options for residency status -->
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Other Coverage Information</p>

        <p>Do any of the Proposed Insureds:</p>
        <div class="row">
            <div class="col-md-6">
                <!-- Have any existing life insurance or annuity contracts? -->
                <div class="form-group">
                    <label for="existing_contracts">Have any existing life insurance or annuity contracts?</label>
                    <select class="form-control" id="existing_contracts" name="existing_contracts">
                        <!-- Options for existing contracts -->
                    </select>
                </div>
                <!-- Intend for this insurance to replace or change any existing contracts? -->
                <div class="form-group">
                    <label for="replace_contract">Intend for this insurance to replace or change any existing contract?</label>
                    <select class="form-control" id="replace_contract" name="replace_contract">
                        <!-- Options for replacing contracts -->
                    </select>
                </div>

                    <!-- Policy Number -->
                    <div class="form-group">
                        <label for="policy_number">Policy Number:</label>
                        <input type="text" class="form-control" id="policy_number" name="policy_number">
                    </div>
                    <!-- Will this policy be replaced? -->
                    <div class="form-group">
                        <label for="replace_policy">Will this policy be replaced?</label>
                        <select class="form-control" id="replace_policy" name="replace_policy">
                            <!-- Options for replacing policy -->
                        </select>
                    </div>
                    <!-- Will this policy be used as a source of financing? -->
                    <div class="form-group">
                        <label for="financing_source">Will this policy be used as a source of financing?</label>
                        <select class="form-control" id="financing_source" name="financing_source">
                            <!-- Options for financing source -->
                        </select>
                    </div>


            </div>
            <div class="col-md-6">
                <!-- Existing Insurance Details -->
                <div class="form-group">
                    <label for="existing_details">Existing Insurance Details:</label>
                    <textarea class="form-control" id="existing_details" name="existing_details" rows="5"></textarea>
                </div>
                <!-- ADD+ -->

                <br>
                <div class="col-12 grid-margin">
                    <button type="button" class="btn btn-primary mr-2" >ADD+ </button> 
                
                </div>
             
                <!-- Proposed Insured -->
                <div class="form-group">
                    <label for="proposed_insured">Proposed Insured:</label>
                    <input type="text" class="form-control" id="proposed_insured" name="proposed_insured">
                </div>
                <!-- Is this a United of Omaha policy? -->
                <div class="form-group">
                    <label for="omaha_policy">Is this a United of Omaha policy?</label>
                    <select class="form-control" id="omaha_policy" name="omaha_policy">
                        <!-- Options for Omaha policy -->
                    </select>
                </div>
                <!-- Company -->
                <div class="form-group">
                    <label for="company">Company:</label>
                    <input type="text" class="form-control" id="company" name="company">
                </div>

                <div class="form-group">
                    <label for="company">Unknown:</label>
                    <input type="text" class="form-control" id="Unknown" name="Unknown">
                </div>
            

            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Beneficiaries</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Primary Beneficiary -->
                <div class="form-group">
                    <label for="primary_beneficiary">Would you like to name a primary beneficiary other than yourself?</label>
                    <select class="form-control" id="primary_beneficiary" name="primary_beneficiary">
                        <!-- Options for primary beneficiary -->
                    </select>
                </div>
                <!-- First Name -->
                <div class="form-group">
                    <label for="primary_first_name">First Name:</label>
                    <input type="text" class="form-control" id="primary_first_name" name="primary_first_name">
                </div>
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="primary_middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="primary_middle_initial" name="primary_middle_initial">
                </div>
                <!-- Last Name -->
                <div class="form-group">
                    <label for="primary_last_name">Last Name:</label>
                    <input type="text" class="form-control" id="primary_last_name" name="primary_last_name">
                </div>
                <!-- Suffix -->
                <div class="form-group">
                    <label for="primary_suffix">Suffix:</label>
                    <input type="text" class="form-control" id="primary_suffix" name="primary_suffix">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="primary_dob">Date of Birth:</label>
                    <input type="date" class="form-control" id="primary_dob" name="primary_dob">
                </div>
                <!-- Relationship to Insured -->
                <div class="form-group">
                    <label for="primary_relationship">Relationship to Insured:</label>
                    <input type="text" class="form-control" id="primary_relationship" name="primary_relationship">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Contingency Beneficiary -->
                <div class="form-group">
                    <label for="contingency_beneficiary">Would you like to name a contingency beneficiary?</label>
                    <select class="form-control" id="contingency_beneficiary" name="contingency_beneficiary">
                        <!-- Options for contingency beneficiary -->
                    </select>
                </div>
                <!-- First Name -->
                <div class="form-group">
                    <label for="contingency_first_name">First Name:</label>
                    <input type="text" class="form-control" id="contingency_first_name" name="contingency_first_name">
                </div>
                <!-- Middle Initial -->
                <div class="form-group">
                    <label for="contingency_middle_initial">Middle Initial:</label>
                    <input type="text" class="form-control" id="contingency_middle_initial" name="contingency_middle_initial">
                </div>
                <!-- Last Name -->
                <div class="form-group">
                    <label for="contingency_last_name">Last Name:</label>
                    <input type="text" class="form-control" id="contingency_last_name" name="contingency_last_name">
                </div>
                <!-- Suffix -->
                <div class="form-group">
                    <label for="contingency_suffix">Suffix:</label>
                    <input type="text" class="form-control" id="contingency_suffix" name="contingency_suffix">
                </div>
                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="contingency_dob">Date of Birth:</label>
                    <input type="date" class="form-control" id="contingency_dob" name="contingency_dob">
                </div>
                <!-- Relationship to Insured -->
                <div class="form-group">
                    <label for="contingency_relationship">Relationship to Insured:</label>
                    <input type="text" class="form-control" id="contingency_relationship" name="contingency_relationship">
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

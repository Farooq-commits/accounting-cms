@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Term Life Express </h4>
         <p class="card-description"></p>


          <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="first_name">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name">
                    </div>
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth:</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="age">Age:</label>
                        <input type="number" class="form-control" id="age" name="age">
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select class="form-control" id="gender" name="gender">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="case_description">Case Description:</label>
                        <textarea class="form-control" id="case_description" name="case_description" rows="3"></textarea>
                    </div>
                </div>
            </div>
            
        </div>
        
        <br>
        <p class="card-description">Carrier and Product</p>

         <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="state">State:</label>
                        <input type="text" class="form-control" id="state" name="state">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="product">Product:</label>
                        <input type="text" class="form-control" id="product" name="product">
                    </div>
                </div>
            </div>
            
       </div>

       <br>
       <p class="card-description">Producer Information</p>

        <div class="row">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="middle_initial">Middle Initial:</label>
                        <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="last_name">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="producer_number">Producer Number:</label>
                        <input type="text" class="form-control" id="producer_number" name="producer_number">
                    </div>
                </div>
            </div>
            
      </div>

      <br>
      <p class="card-description">General Agent Information</p>

       <div class="row">
        <div class="row">
            <div class="col-md-6">
                <!-- Contact Information -->
                <div class="form-group">
                    <label for="contact_name">Contact Name:</label>
                    <input type="text" class="form-control" id="contact_name" name="contact_name">
                </div>
                <div class="form-group">
                    <label for="general_agent_number">General Agent Number:</label>
                    <input type="text" class="form-control" id="general_agent_number" name="general_agent_number">
                </div>
                <div class="form-group">
                    <label for="producer_first_name">Producer First Name:</label>
                    <input type="text" class="form-control" id="producer_first_name" name="producer_first_name">
                </div>
                <div class="form-group">
                    <label for="producer_middle_initial">Producer Middle Initial:</label>
                    <input type="text" class="form-control" id="producer_middle_initial" name="producer_middle_initial">
                </div>
                <div class="form-group">
                    <label for="producer_last_name">Producer Last Name:</label>
                    <input type="text" class="form-control" id="producer_last_name" name="producer_last_name">
                </div>
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Office Information -->
                <div class="form-group">
                    <label for="office_address">Office Address:</label>
                    <input type="text" class="form-control" id="office_address" name="office_address">
                </div>
                <div class="form-group">
                    <label for="office_address_line2">Office Address Line 2:</label>
                    <input type="text" class="form-control" id="office_address_line2" name="office_address_line2">
                </div>
                <div class="form-group">
                    <label for="office_name">Office Name:</label>
                    <input type="text" class="form-control" id="office_name" name="office_name">
                </div>
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <div class="form-group">
                    <label for="zip_code">Zip Code:</label>
                    <input type="text" class="form-control" id="zip_code" name="zip_code">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number">
                </div>
                <div class="form-group">
                    <label for="ssn_last_4">Last 4 Digits of SSN (PIN):</label>
                    <input type="text" class="form-control" id="ssn_last_4" name="ssn_last_4">
                </div>
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="producer_id_number">Producer ID Number:</label>
                    <input type="text" class="form-control" id="producer_id_number" name="producer_id_number">
                </div>
                <div class="form-group">
                    <label for="additional_producer">Will there be an additional producer associated with this contract?</label>
                    <select class="form-control" id="additional_producer" name="additional_producer">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
     </div>

     <br>
     <p class="card-description">Additional Producer Information</p>

      <div class="row">
        <div class="row">
            <div class="col-md-6">
                <!-- Producer Information -->
                <div class="form-group">
                    <label for="producer_first_name">Producer First Name:</label>
                    <input type="text" class="form-control" id="producer_first_name" name="producer_first_name">
                </div>
                <div class="form-group">
                    <label for="producer_middle_initial">Producer Middle Initial:</label>
                    <input type="text" class="form-control" id="producer_middle_initial" name="producer_middle_initial">
                </div>
                <div class="form-group">
                    <label for="producer_last_name">Producer Last Name:</label>
                    <input type="text" class="form-control" id="producer_last_name" name="producer_last_name">
                </div>
                <div class="form-group">
                    <label for="split_percentage">Split %:</label>
                    <input type="text" class="form-control" id="split_percentage" name="split_percentage">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Office Information -->
                <div class="form-group">
                    <label for="office_address">Office Address:</label>
                    <input type="text" class="form-control" id="office_address" name="office_address">
                </div>
                <div class="form-group">
                    <label for="office_address_line2">Office Address Line 2:</label>
                    <input type="text" class="form-control" id="office_address_line2" name="office_address_line2">
                </div>
                <div class="form-group">
                    <label for="office_name">Office Name:</label>
                    <input type="text" class="form-control" id="office_name" name="office_name">
                </div>
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <div class="form-group">
                    <label for="zip_code">Zip Code:</label>
                    <input type="text" class="form-control" id="zip_code" name="zip_code">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="tel" class="form-control" id="phone_number" name="phone_number">
                </div>
                <div class="form-group">
                    <label for="producer_id_number">Producer ID Number:</label>
                    <input type="text" class="form-control" id="producer_id_number" name="producer_id_number">
                </div>
            </div>
        </div>
        
    </div>

        <br>
        <p class="card-description">Proposed Insured</p>

            <div class="row">
                <div class="row">
                    <div class="col-md-4">
                        <!-- Personal Information -->
                        <div class="form-group">
                            <label for="first_name">First Name:</label>
                            <input type="text" class="form-control" id="first_name" name="first_name">
                        </div>
                        <div class="form-group">
                            <label for="middle_initial">Middle Initial:</label>
                            <input type="text" class="form-control" id="middle_initial" name="middle_initial">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name:</label>
                            <input type="text" class="form-control" id="last_name" name="last_name">
                        </div>
                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth:</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <!-- Additional Personal Information -->
                        <div class="form-group">
                            <label for="age">Age:</label>
                            <input type="number" class="form-control" id="age" name="age">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender:</label>
                            <select class="form-control" id="gender" name="gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="social_security_number">Social Security No.:</label>
                            <input type="text" class="form-control" id="social_security_number" name="social_security_number">
                        </div>
                    </div>
                </div>
                
        </div>

        <br>
        <p class="card-description">Contact Information</p>

         <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <!-- Address Information -->
                    <div class="form-group">
                        <label for="legal_residence">Legal Residence:</label>
                        <input type="text" class="form-control" id="legal_residence" name="legal_residence">
                    </div>
                    <div class="form-group">
                        <label for="city">City:</label>
                        <input type="text" class="form-control" id="city" name="city">
                    </div>
                    <div class="form-group">
                        <label for="state">State:</label>
                        <input type="text" class="form-control" id="state" name="state">
                    </div>
                    <div class="form-group">
                        <label for="zip_code">Zip Code:</label>
                        <input type="text" class="form-control" id="zip_code" name="zip_code">
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Contact Information -->
                    <div class="form-group">
                        <label for="telephone_number">Telephone Number:</label>
                        <input type="tel" class="form-control" id="telephone_number" name="telephone_number">
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Are the persons proposed for insurance citizens of the United States?</label>
                <select class="form-control" id="us_citizenship" name="us_citizenship">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Does the Proposed Insured have a driver's license?</label>
                <select class="form-control" id="has_drivers_license" name="has_drivers_license">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <!-- Driver's License Information -->
                    <div class="form-group">
                        <label for="drivers_license_number">Driver's License No.:</label>
                        <input type="text" class="form-control" id="drivers_license_number" name="drivers_license_number">
                    </div>
                    <div class="form-group">
                        <label for="drivers_license_state">Driver's License State:</label>
                        <input type="text" class="form-control" id="drivers_license_state" name="drivers_license_state">
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- State ID Information -->
                    <div class="form-group">
                        <label for="has_state_id">Does the Proposed Insured have a State ID?</label>
                        <select class="form-control" id="has_state_id" name="has_state_id">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="state_id_number">State ID Number:</label>
                        <input type="text" class="form-control" id="state_id_number" name="state_id_number">
                    </div>
                    <div class="form-group">
                        <label for="state_id_state">State ID State:</label>
                        <input type="text" class="form-control" id="state_id_state" name="state_id_state">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Has the Proposed Insured's Driver's License been suspended or revoked for legal reasons?</label>
                <select class="form-control" id="license_suspended" name="license_suspended">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Please provide legal reasons:</label>
                <input type="text" class="form-control" id="suspension_reasons" name="suspension_reasons">
            </div>
            
            <div class="form-group">
                <label>Does the Proposed Insured have a medical condition that prevents him/her from obtaining a Driver's License?</label>
                <select class="form-control" id="medical_condition" name="medical_condition">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Please list the medical condition(s):</label>
                <input type="text" class="form-control" id="medical_conditions_list" name="medical_conditions_list">
            </div>
            
            <div class="form-group">
                <label>Explain why the Proposed Insured does not have a Driver's License:</label>
                <input type="text" class="form-control" id="no_license_reason" name="no_license_reason">
            </div>
            
            <div class="form-group">
                <label>In the past 12 months, has the Proposed Insured used tobacco or any product containing nicotine?</label>
                <select class="form-control" id="tobacco_use" name="tobacco_use">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="birth_country">Birth Country:</label>
                <input type="text" class="form-control" id="birth_country" name="birth_country">
            </div>
            
            <div class="form-group">
                <label>Will the Proposed Insured be the Owner?</label>
                <select class="form-control" id="is_owner" name="is_owner">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            
            
       </div>

       <br>
       <p class="card-description">Owner</p>

       <div class="row">
        <div class="col-md-6">
            <!-- Owner Type -->
            <div class="form-group">
                <label for="owner_type">Owner Type:</label>
                <input type="text" class="form-control" id="owner_type" name="owner_type">
            </div>
            <!-- Citizenship Country -->
            <div class="form-group">
                <label for="citizenship_country">Citizenship Country:</label>
                <input type="text" class="form-control" id="citizenship_country" name="citizenship_country">
            </div>
        </div>
        <div class="col-md-6">
            <!-- Relationship to Insured -->
            <div class="form-group">
                <label for="relationship_to_insured">Relationship to Insured:</label>
                <input type="text" class="form-control" id="relationship_to_insured" name="relationship_to_insured">
            </div>
        </div>
    </div>

    <br>
    <p class="card-description">Individual</p>

    <div class="row">
        <div class="col-md-6">
            <!-- Relationship to Proposed Insured -->
            <div class="form-group">
                <label for="relationship_to_proposed_insured">Relationship to Proposed Insured:</label>
                <input type="text" class="form-control" id="relationship_to_proposed_insured" name="relationship_to_proposed_insured">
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
        </div>
        <div class="col-md-6">
            <!-- Suffix -->
            <div class="form-group">
                <label for="suffix">Suffix:</label>
                <input type="text" class="form-control" id="suffix" name="suffix">
            </div>
            <!-- Social Security Number -->
            <div class="form-group">
                <label for="social_security_number">Social Security No.:</label>
                <input type="text" class="form-control" id="social_security_number" name="social_security_number">
            </div>
            <!-- Gender at Birth -->
            <div class="form-group">
                <label for="gender_at_birth">Gender at Birth:</label>
                <input type="text" class="form-control" id="gender_at_birth" name="gender_at_birth">
            </div>
            <!-- Date of Birth -->
            <div class="form-group">
                <label for="date_of_birth">Date of Birth:</label>
                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
            </div>
            <!-- Age (if applicable) -->
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" class="form-control" id="age" name="age">
            </div>
        </div>
    </div>

    
    <br>
    <p class="card-description">Owner Address and Contact Information</p>

    <div class="form-group">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="same_address">
            <label class="form-check-label" for="same_address">
                Same as Proposed Insured Address
            </label>
        </div>
    </div>
    
    <div class="row">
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
        </div>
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

    <br>
    <p class="card-description">Employer  </p>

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
                <label for="position_or_title">Position or Title:</label>
                <input type="text" class="form-control" id="position_or_title" name="position_or_title">
            </div>
            <!-- Tax ID No. -->
            <div class="form-group">
                <label for="tax_id_number">Tax ID No.:</label>
                <input type="text" class="form-control" id="tax_id_number" name="tax_id_number">
            </div>
        </div>

    </div>
    
    <br>
    <p class="card-description">Owner Address and Contact Information</p>

     <div class="row">
        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="same_address">
                <label class="form-check-label" for="same_address">
                    Same as Proposed Insured Address
                </label>
            </div>
        </div>
        
        <div class="row">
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
            </div>
            <div class="col-md-6">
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
            </div>
        </div>
        
   </div>


   <br>
   <p class="card-description">Insurance History</p>

        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="none_insurance">
                <label class="form-check-label" for="none_insurance">
                    None
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="replacement">Has the Proposed Insured had, or intend to have, any life insurance policies, or annuity contracts replaced, converted, reduced, reissued, sold, subjected to borrowing, or otherwise discontinued because of this application?</label>
            <select class="form-control" id="replacement" name="replacement">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6">
                <!-- Existing Insurance Details -->
                <div class="form-group">
                    <label for="policy_for">Policy for:</label>
                    <input type="text" class="form-control" id="policy_for" name="policy_for">
                </div>
                <div class="form-group">
                    <label for="is_united_omaha">Is this a United of Omaha policy?</label>
                    <select class="form-control" id="is_united_omaha" name="is_united_omaha">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="company">Company:</label>
                    <input type="text" class="form-control" id="company" name="company">
                </div>
                <div class="form-group">
                    <label for="policy_number">Policy Number:</label>
                    <input type="text" class="form-control" id="policy_number" name="policy_number">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="face_amount">Face Amount:</label>
                    <input type="text" class="form-control" id="face_amount" name="face_amount">
                </div>
                <div class="form-group">
                    <label for="replace_or_convert">To Be Replaced or Converted?</label>
                    <select class="form-control" id="replace_or_convert" name="replace_or_convert">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="source_of_financing">Will this policy be replaced, or used as a source of financing?</label>
                    <select class="form-control" id="source_of_financing" name="source_of_financing">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="assigned_or_sold">Assigned or Sold?</label>
                    <select class="form-control" id="assigned_or_sold" name="assigned_or_sold">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="date_sold">Date Sold:</label>
                    <input type="date" class="form-control" id="date_sold" name="date_sold">
                </div>
                <div class="form-group">
                    <label for="policy_type">Type of Policy:</label>
                    <input type="text" class="form-control" id="policy_type" name="policy_type">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="pending">Pending?</label>
                    <select class="form-control" id="pending" name="pending">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="business_or_personal">Is this policy for Business or Personal?</label>
                    <select class="form-control" id="business_or_personal" name="business_or_personal">
                        <option value="business">Business</option>
                        <option value="personal">Personal</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="year_issued">Year Issued:</label>
                    <input type="text" class="form-control" id="year_issued" name="year_issued">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract?</label>
            <select class="form-control" id="using_funds" name="using_funds">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>The existing policy or contract is being replaced because</label>
            <input type="text" class="form-control" id="replacement_reason" name="replacement_reason">
        </div>
        
        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="no_sales_material">
                <label class="form-check-label" for="no_sales_material">
                    None
                </label>
            </div>
            <label>List below the form number(s) and brief description(s) of preprinted or electronic sales material which was presented or check 'NONE' box if no sales material was used in this sale:</label>
            <textarea class="form-control" id="sales_material" name="sales_material" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <label>In the past 10 years, has the Proposed Insured been declined for life insurance coverage?</label>
            <select class="form-control" id="declined_insurance" name="declined_insurance">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Has the Proposed Insured been offered cash or any other consideration for obtaining this policy?</label>
            <select class="form-control" id="offered_cash" name="offered_cash">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Are you planning to enter into a finance arrangement to pay any premium payments due under this policy?</label>
            <select class="form-control" id="finance_arrangement" name="finance_arrangement">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years?</label>
            <select class="form-control" id="sell_or_transfer" name="sell_or_transfer">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Comments:</label>
            <textarea class="form-control" id="comments" name="comments" rows="3"></textarea>
        </div>

        
        <br>
        <p class="card-description">Plan Information</p>

         <div class="row">

            <div class="form-group">
                <label for="max_coverage">This is the maximum coverage allowed based on existing United of Omaha policies:</label>
                <input type="text" class="form-control" id="max_coverage" name="max_coverage">
            </div>
            
            <div class="form-group">
                <label for="insurance_amount">Amount of Insurance Applied for:</label>
                <input type="text" class="form-control" id="insurance_amount" name="insurance_amount">
            </div>
            
            <div class="form-group">
                <label for="term_period">Term Period:</label>
                <input type="text" class="form-control" id="term_period" name="term_period">
            </div>
            
       </div>



<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

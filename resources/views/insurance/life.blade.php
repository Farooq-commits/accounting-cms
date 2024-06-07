@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Term Life Answers - Drop Ticket </h4>
         <p class="card-description"></p>

      <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">First Name:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Last Name:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Date of Birth:</label>
                <div class="col-sm-8">
                    <input type="date" class="form-control" name="date_of_birth" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Age:</label>
                <div class="col-sm-8">
                    <input type="number" class="form-control" name="age" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Gender:</label>
                <div class="col-sm-8">
                    <select class="form-control" name="gender">
                        <option value="select">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Case Description:</label>
                <div class="col-sm-10">
                    <textarea class="form-control" name="case_description" rows="4"></textarea>
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Carrier and Product</p>

      <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">State:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="state" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Product:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="product" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Pre-Qualification</p>

      <p>1. There can only be one insured.
        2. The insured must be at least 18 years old.
        3. The face amount can be $100,000 - $99,999.999.
        4. If the insured is age 65+, they cannot have a face amount of $1,000,000 or more.</p>
      <div class="row">
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Will all of the above criteria be met?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="criteria_meet">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

     
      <br>
      <p class="card-description"> Producer Information</p>

      <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">First Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Middle Initial:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="middle_initial" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Last Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer Number:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_number" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">General Agent Information</p>

      <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Contact Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="contact_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">General Agent Number:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="general_agent_number" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer First Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer Middle Initial:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_middle_initial" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer Last Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Date of Birth:</label>
                <div class="col-sm-6">
                    <input type="date" class="form-control" name="date_of_birth" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Office Address:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="office_address" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Office Address Line 2:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="office_address_line_2" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Office Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="office_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">City:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="city" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">State:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="state" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Zip Code:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="zip_code" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Phone Number:</label>
                <div class="col-sm-6">
                    <input type="tel" class="form-control" name="phone_number" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Last 4 Digits of your Social Security No. (PIN):</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="social_security_pin" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">E-mail:</label>
                <div class="col-sm-6">
                    <input type="email" class="form-control" name="email" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer ID Number:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_id_number" />
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Will there be an additional producer associated with this contract?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="additional_producer_associated">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Additional Producer Information</p>

      <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer First Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer Middle Initial:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_middle_initial" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer Last Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Split %:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="split_percentage" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Office Address:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="office_address" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Office Address Line 2:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="office_address_line_2" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Office Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="office_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">City:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="city" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">State:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="state" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Zip Code:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="zip_code" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Phone Number:</label>
                <div class="col-sm-6">
                    <input type="tel" class="form-control" name="phone_number" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Producer ID Number:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="producer_id_number" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Proposed Insured</p>

      <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">First Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Middle Initial:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="middle_initial" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Last Name:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Date of Birth:</label>
                <div class="col-sm-6">
                    <input type="date" class="form-control" name="date_of_birth" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Age:</label>
                <div class="col-sm-6">
                    <input type="number" class="form-control" name="age" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Gender:</label>
                <div class="col-sm-6">
                    <select class="form-control" name="gender">
                        <option value="select">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Social Security No.:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="social_security_no" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Contact Information</p>

      <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Legal Residence:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="legal_residence" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">City:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="city" />
                </div>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">State:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="state" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Zip Code:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="zip_code" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Telephone Number:</label>
                <div class="col-sm-8">
                    <input type="tel" class="form-control" name="telephone_number" />
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Email:</label>
                <div class="col-sm-8">
                    <input type="email" class="form-control" name="email" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      
      <br>
      <p class="card-description">Employment Information</p>

      <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Is the Insured currently employed?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="currently_employed">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Employer:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="employer" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Occupation/Duties:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="occupation_duties" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Date Policy to Save Age:</label>
                <div class="col-sm-6">
                    <input type="date" class="form-control" name="date_policy_to_save_age" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Have you ever used any form of tobacco or any form of nicotine replacement therapy?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="tobacco_used">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Please provide details:</label>
                <div class="col-sm-6">
                    <textarea class="form-control" name="tobacco_details" rows="4"></textarea>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Date Stopped:</label>
                <div class="col-sm-6">
                    <input type="date" class="form-control" name="date_stopped" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Will the Proposed Insured be the Owner?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="proposed_insured_owner">
                        <option value="select">Select</option>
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
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Owner Type:</label>
                <div class="col-sm-6">
                    <select class="form-control" name="owner_type">
                        <option value="select">Select</option>
                        <option value="individual">Individual</option>
                        <option value="corporation">Corporation</option>
                        <option value="trust">Trust</option>
                        <option value="partnership">Partnership</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Individual</p>

      <div class="row">
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Relationship to Proposed Insured:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="relationship_to_proposed_insured" />
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">First Name:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Middle Initial:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="middle_initial" />
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Last Name:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Suffix:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="suffix" />
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Social Security No.:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="social_security_no" />
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Gender at Birth:</label>
                <div class="col-sm-7">
                    <select class="form-control" name="gender_at_birth">
                        <option value="select">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Date of Birth:</label>
                <div class="col-sm-7">
                    <input type="date" class="form-control" name="date_of_birth" />
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Age:</label>
                <div class="col-sm-8">
                    <input type="number" class="form-control" name="age" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Owner Address and Contact Information</p>

      <div class="row">
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Address same as Proposed Insured:</label>
                <div class="col-sm-6">
                    <select class="form-control" name="address_same_as_proposed_insured">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Street Address:</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="street_address" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">City:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="city" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">State:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="state" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Zip Code:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="zip_code" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">E-Mail:</label>
                <div class="col-sm-9">
                    <input type="email" class="form-control" name="email" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Phone:</label>
                <div class="col-sm-9">
                    <input type="tel" class="form-control" name="phone" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Employer  </p>

      <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Employer Name:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="employer_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Officer Name:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="officer_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Position or Title:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="position_or_title" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Tax ID No.:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="tax_id_no" />
                </div>
            </div>
        </div>
        
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Owner Address and Contact Information</p>

       <div class="row">
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Address same as Proposed Insured:</label>
                <div class="col-sm-6">
                    <select class="form-control" name="address_same_as_proposed_insured">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Street Address:</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="street_address" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">City:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="city" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">State:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="state" />
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Zip Code:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="zip_code" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">E-Mail:</label>
                <div class="col-sm-9">
                    <input type="email" class="form-control" name="email" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Phone:</label>
                <div class="col-sm-9">
                    <input type="tel" class="form-control" name="phone" />
                </div>
            </div>
        </div>
        
     </div>
   {{-- div end --}}

        <br>
        <p class="card-description">Trust</p>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Trust Name:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="trust_name" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">The Trust authorizes you to accept instructions from:</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="trust_instructions">
                                <option value="select">Select</option>
                                <option value="Trustee #1">Trustee #1</option>
                                <option value="Trustee #2">Trustee #2</option>
                                <option value="Trustee #3">Trustee #3</option>
                                <option value="Trustee #4">Trustee #4</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Details:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="trust_details" rows="4"></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Trustee #1</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="Trustee1" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Trustee #2</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="Trustee2" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Trustee #3</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="Trustee3" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Trustee #4</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="Trustee4" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Tax ID No.:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="trust_tax_id" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Date of Trust:</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" name="date_of_trust" />
                        </div>
                    </div>
                </div>
                
        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Owner Address and Contact Information</p>

         <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address same as Proposed Insured:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="address_same_as_proposed_insured">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Street Address:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="street_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">City:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">State:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Zip Code:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">E-Mail:</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Phone:</label>
                    <div class="col-sm-9">
                        <input type="tel" class="form-control" name="phone" />
                    </div>
                </div>
            </div>
            
       </div>
     {{-- div end --}}

            <br>
            <p class="card-description">Plan Information</p>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Amount of Insurance Applied for:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="amount_insurance_applied_for" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Risk / Rate Class Applied For:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="risk_rate_class_applied_for" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Amount of Insurance Applied for:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="amount_insurance_applied_for" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Proposed Table:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="proposed_table" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Tobacco Status:</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="tobacco_status">
                                <option value="select">Select</option>
                                <option value="tobacco_user">Tobacco User</option>
                                <option value="non_tobacco_user">Non-Tobacco User</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Term Period:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="term_period" />
                        </div>
                    </div>
                </div>
                

            </div>
        {{-- div end --}}

                <br>
                <p class="card-description">Optional Benefit Riders</p>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-6 col-form-label">Accidental Death Benefit Rider:</label>
                            <div class="col-sm-6">
                                <input type="checkbox" class="form-check-input" name="accidental_death_benefit_rider" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-6 col-form-label">ADB Amount:</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="adb_amount" />
                            </div>
                        </div>
                    </div>
                    
            </div>
            {{-- div end --}}

            
            <br>
            <p class="card-description">Beneficiaries</p>
   
             <div class="row">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Is this an:</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="is_this_an">
                                <option value="select">Select</option>
                                <option value="individual">Individual</option>
                                <option value="company">Company</option>
                                <option value="trust">Trust</option>
                                <!-- Add more options as needed -->
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group row">
                        <label class="col-sm-5 col-form-label">First Name:</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control" name="first_name" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <div class="form-group row">
                        <label class="col-sm-5 col-form-label">Middle Initial:</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control" name="middle_initial" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group row">
                        <label class="col-sm-5 col-form-label">Last Name:</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control" name="last_name" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-sm-5 col-form-label">Relationship to Proposed Insured:</label>
                        <div class="col-sm-7">
                            <select class="form-control" name="relationship_to_proposed_insured">
                                <option value="select">Select</option>
                                <option value="spouse">Spouse</option>
                                <option value="child">Child</option>
                                <option value="parent">Parent</option>
                                <option value="sibling">Sibling</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-5 col-form-label">If Other:</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control" name="other_relationship" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group row">
                        <label class="col-sm-5 col-form-label">% Share:</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control" name="share_percentage" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Date of Birth:</label>
                        <div class="col-sm-6">
                            <input type="date" class="form-control" name="date_of_birth" />
                        </div>
                    </div>
                </div>

                <br>
                <div class="col-12 grid-margin">
                    <button type="button" class="btn btn-primary mr-2" >Add More </button> 
                
                </div>
                
           </div>
         {{-- div end --}}

        

          <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Would you like to designate a contingent beneficiary?</label>
                    <div class="col-sm-6">
                        <input type="checkbox" class="form-check-input" name="contingent_beneficiary" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is this an:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="is_this_an">
                            <option value="select">Select</option>
                            <option value="individual">Individual</option>
                            <option value="company">Company</option>
                            <option value="trust">Trust</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">First Name:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Middle Initial:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="middle_initial" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Last Name:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Relationship to Proposed Insured:</label>
                    <div class="col-sm-7">
                        <select class="form-control" name="relationship_to_proposed_insured">
                            <option value="select">Select</option>
                            <option value="spouse">Spouse</option>
                            <option value="child">Child</option>
                            <option value="parent">Parent</option>
                            <option value="sibling">Sibling</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">If Other:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="other_relationship" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">% Share:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="share_percentage" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of Birth:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_of_birth" />
                    </div>
                </div>
            </div>
            
        </div>
      {{-- div end --}}

      <br>
        <div class="col-12 grid-margin">
            <button type="button" class="btn btn-primary mr-2" >Add More </button> 
        
        </div>

      <br>
      <p class="card-description">Insurance History</p>

       <div class="row">
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">In the past 12 months, have you applied for any life insurance or do you have any life insurance currently pending, excluding this application?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="life_insurance_pending">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Do you have existing life insurance or annuity contracts with the company or any other company?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="existing_life_insurance">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Will this insurance replace or change any existing life insurance or annuity contract with the company or any other company?</label>
                <div class="col-sm-6">
                    <select class="form-control" name="replace_existing_insurance">
                        <option value="select">Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>

        <br>
        <div class="col-12 grid-margin">
            <button type="button" class="btn btn-primary mr-2" >Add </button> 
        
        </div>
        
     </div>
   {{-- div end --}}

        <br>
        <p class="card-description">Existing Insurance Details</p>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Is this a United of Omaha policy?</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="united_of_omaha_policy">
                                <option value="select">Select</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Company:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="company" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Policy Number:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="policy_number" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Face Amount:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="face_amount" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">To Be Replaced or Converted?</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="replace_or_convert">
                                <option value="select">Select</option>
                                <option value="replace">Replace</option>
                                <option value="convert">Convert</option>
                                <option value="neither">Neither</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Pending?</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="pending">
                                <option value="select">Select</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Is this policy for Business or Personal?</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="policy_for">
                                <option value="select">Select</option>
                                <option value="business">Business</option>
                                <option value="personal">Personal</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Year Issued:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="year_issued" />
                        </div>
                    </div>
                </div>
                
        </div>
        {{-- div end --}}


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>
</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

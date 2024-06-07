@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Brokerage</h4>
         <p class="card-description">Brokerage Info</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">First Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Last Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of Birth:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_of_birth" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Age:</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="age" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Gender:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="gender">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Case Description:</label>
                    <div class="col-sm-9">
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
                    <label class="col-sm-6 col-form-label">State:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Product:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="product" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Primary Insured</p>

         <div class="row">
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">First Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Middle Initial:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="middle_initial" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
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
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Social Security No.:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="ssn" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Contact Information</p>

         <div class="row">
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Legal Residence:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="legal_residence" />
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
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone Number:</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="telephone_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Email:</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is the Primary Insured a citizen of the United States?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="us_citizen">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does the Primary Insured have a Permanent Resident Card (green card) Number?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="has_green_card">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Please provide the permanent resident card number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="green_card_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of arrival in U.S.?</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="arrival_date_us" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Beneficiaries</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is this an:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="is_this_an">
                            <option value="select">Select</option>
                            <option value="individual">Individual</option>
                            <option value="company">Company</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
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
                    <label class="col-sm-6 col-form-label">Relationship to Proposed Insured:</label>
                    <div class="col-sm-6">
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
                    <label class="col-sm-6 col-form-label">If Other:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="other_relationship" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">% Share:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="percentage_share" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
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

        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Would you like to designate a contingent beneficiary?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="contingent_beneficiary">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is this an:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="is_this_an">
                            <option value="select">Select</option>
                            <option value="individual">Individual</option>
                            <option value="company">Company</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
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
                    <label class="col-sm-6 col-form-label">Relationship to Proposed Insured:</label>
                    <div class="col-sm-6">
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
                    <label class="col-sm-6 col-form-label">If Other:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="other_relationship" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">% Share:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="percentage_share" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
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
         <p class="card-description">Plan Information</p>
         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Benefit Amount:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="benefit_amount" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Type of Plan:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="type_of_plan" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Spouse Date of Birth:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="spouse_date_of_birth" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Age:</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="age" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">Existing Insurance</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is the coverage applied for replacing any existing coverage for any Proposed Insured?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="existing_coverage_replacement">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Will the coverage being applied for be added to any existing coverage for any Proposed Insured?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="existing_coverage_addition">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Details:</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="details" rows="4"></textarea>
                    </div>
                </div>
            </div>

            <p  class="card-description">Existing Insurance Details:</p>
            
         
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Policy Holder:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="PolicyHolder" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">

                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is this a Mutual of Omaha policy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="mutual_of_omaha_policy">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="company" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Policy Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="policy_number" />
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
            
            <div class="col-md-6">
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
            
            <div class="col-md-6">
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
         <p class="card-description">Producer Statement, Cont</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">I/We certify that during an interview with the Proposed Insured(s), I/we asked each question exactly as written and recorded the answers provided by the Proposed Insured(s) completely and accurately:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="certify_interview">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Explain:</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="explain_certify_interview" rows="4"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">I conducted said interview in person:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="interview_in_person">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Explain:</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="explain_interview_in_person" rows="4"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you have any reason to believe the policy applied for has replaced or will replace any existing insurance?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="existing_insurance_replacement">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Did you give the Notice of Information Practices to the Proposed Insured?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="notice_of_information_practices">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Calculate Modal Premium:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="modal_premium" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Please select the mode of premium payment:</label>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="direct_bill_annual" id="direct_bill_annual">
                            <label class="form-check-label" for="direct_bill_annual">
                                Direct Bill Annual
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="direct_bill_semi_annual" id="direct_bill_semi_annual">
                            <label class="form-check-label" for="direct_bill_semi_annual">
                                Direct Bill Semi-Annual
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="direct_bill_quarterly" id="direct_bill_quarterly">
                            <label class="form-check-label" for="direct_bill_quarterly">
                                Direct Bill Quarterly
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="monthly_bank_service_plan" id="monthly_bank_service_plan">
                            <label class="form-check-label" for="monthly_bank_service_plan">
                                Monthly Bank Service Plan
                            </label>
                        </div>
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

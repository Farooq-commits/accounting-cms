@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('insurance/FullApplication/2')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Term Life Answers - Full Application </h4>
         <p class="card-description"></p>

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
                    <label class="col-sm-6 col-form-label">Case Description:</label>
                    <div class="col-sm-6">
                        <textarea class="form-control" name="case_description" rows="3"></textarea>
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
        <p class="card-description">Producer Information</p>

         <div class="row">
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">First Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Middle Initial:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="middle_initial" />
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
                    <label class="col-sm-4 col-form-label">Producer Number:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="producer_number" />
                    </div>
                </div>
            </div>
            
       </div>
        {{-- div end --}}

        <br>
        <p class="card-description">General Agent Information</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Contact Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="contact_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">General Agent Number:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="general_agent_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Producer First Name:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="producer_first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Producer Middle Initial:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="producer_middle_initial" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Producer Last Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="producer_last_name" />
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
                    <label class="col-sm-4 col-form-label">Office Address:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="office_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Office Address Line 2:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="office_address_line2" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Office Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="office_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">City:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">State:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Zip Code:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Phone Number:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="phone_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Last 4 Digits of SSN (PIN):</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="pin" />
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
                        <select class="form-control" name="additional_producer">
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
                    <label class="col-sm-4 col-form-label">Producer First Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="producer_first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Producer Middle Initial:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="producer_middle_initial" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Producer Last Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="producer_last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Split %:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="split_percentage" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Office Address:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="office_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Office Address Line 2:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="office_address_line2" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Office Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="office_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">City:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">State:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Zip Code:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Phone Number:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="phone_number" />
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
                    <label class="col-sm-4 col-form-label">First Name:</label>
                    <div class="col-sm-8">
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
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Last Name:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Date of Birth:</label>
                    <div class="col-sm-8">
                        <input type="date" class="form-control" name="date_of_birth" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Age:</label>
                    <div class="col-sm-7">
                        <input type="number" class="form-control" name="age" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Gender:</label>
                    <div class="col-sm-7">
                        <select class="form-control" name="gender">
                            <option value="select">Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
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
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Legal Residence:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="legal_residence" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">State:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Zip Code:</label>
                    <div class="col-sm-7">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone Number:</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="telephone_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Email:</label>
                    <div class="col-sm-6">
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
                        <input type="text" class="form-control" name="occupation" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date Policy to Save Age?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="policy_age_date">
                            <option value="select">Select</option>
                            <!-- Add options for policy age dates -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Have you ever used any form of tobacco or any form of nicotine replacement therapy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="tobacco_use">
                            <option value="select">Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Please provide details:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="tobacco_details" />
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
                        <option value="trust">Trust</option>
                        <option value="corporation">Corporation</option>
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

        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Relationship to Proposed Insured:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="relationship_to_insured" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">First Name:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="first_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Middle Initial:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="middle_initial" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Last Name:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="last_name" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Suffix:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="suffix" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Social Security No.:</label>
                <div class="col-sm-7">
                    <input type="text" class="form-control" name="ssn" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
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
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Date of Birth:</label>
                <div class="col-sm-7">
                    <input type="date" class="form-control" name="date_of_birth" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-5 col-form-label">Age:</label>
                <div class="col-sm-7">
                    <input type="number" class="form-control" name="age" />
                </div>
            </div>
        </div>
        
        
    </div>
    {{-- div end --}}

        <br>
        <p class="card-description">Owner Address and Contact Information</p>

        <div class="row">

            <div class="col-md-6">
                <div class="form-group row">
                    <div class="col-sm-12">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input" name="address_same_as_insured" />
                            Address same as Proposed Insured
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Street Address:</label>
                    <div class="col-sm-8">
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
                    <label class="col-sm-4 col-form-label">E-Mail:</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Phone:</label>
                    <div class="col-sm-8">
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
                        <input type="text" class="form-control" name="position_title" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Tax ID No.:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="tax_id" />
                    </div>
                </div>
            </div>
            
       </div>
       {{-- div end --}}


       
       <br>
       <p class="card-description">Owner Address and Contact Information</p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <div class="col-sm-12">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input" name="address_same_as_insured" />
                            Address same as Proposed Insured
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Street Address:</label>
                    <div class="col-sm-8">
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
                    <label class="col-sm-4 col-form-label">E-Mail:</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Phone:</label>
                    <div class="col-sm-8">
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
                <label class="col-sm-4 col-form-label">The Trust authorizes you to accept instructions from:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="instructions_from" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Details:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="trust_details" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Trustee #1:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="trustee_1" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Trustee #2:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="trustee_2" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Trustee #3:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="trustee_3" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Trustee #4:</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="trustee_4" />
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
        <div class="col-md-6">
            <div class="form-group row">
                <div class="col-sm-12">
                    <label class="form-check-label">
                        <input type="checkbox" class="form-check-input" name="address_same_as_insured" />
                        Address same as Proposed Insured
                    </label>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Street Address:</label>
                <div class="col-sm-8">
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
                <label class="col-sm-4 col-form-label">E-Mail:</label>
                <div class="col-sm-8">
                    <input type="email" class="form-control" name="email" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-4 col-form-label">Phone:</label>
                <div class="col-sm-8">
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
                    <input type="text" class="form-control" name="insurance_amount" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Risk / Rate Class Applied For:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="rate_class" />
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
                    <input type="text" class="form-control" name="tobacco_status" />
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
                            <div class="col-sm-12">
                                <label class="form-check-label">
                                    <input type="checkbox" class="form-check-input" name="other_insured_rider" />
                                    Other Insured Rider
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-6 col-form-label">Face Amount:</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="face_amount_other_insured" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <label class="form-check-label">
                                    <input type="checkbox" class="form-check-input" name="accidental_death_benefit_rider" />
                                    Accidentaly Death Benefit Rider
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-6 col-form-label">Face Amount:</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="face_amount_accidental_death_benefit" />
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
                                <input type="text" class="form-control" name="is_this_an" />
                            </div>
                        </div>
                    </div>
                    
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
                            <label class="col-sm-4 col-form-label">Middle Initial:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="middle_initial" />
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
                            <label class="col-sm-6 col-form-label">Relationship to Proposed Insured:</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="relationship_to_proposed_insured" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-6 col-form-label">If Other:</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="if_other" />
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


               <div class="col-12 grid-margin">
                <button type="button" class="btn btn-primary mr-2" >Add More </button> 
             
             </div>

             
    
             <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="contingent_beneficiary">Would you like to designate a contingent beneficiary?</label>
                        <select class="form-control" id="contingent_beneficiary" name="contingent_beneficiary">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_type">Is this an:</label>
                        <select class="form-control" id="beneficiary_type" name="beneficiary_type">
                            <option value="individual">Individual</option>
                            <option value="entity">Entity</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_name">First Name</label>
                        <input type="text" class="form-control" id="beneficiary_name" name="beneficiary_name">
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_middle_initial">Middle Initial</label>
                        <input type="text" class="form-control" id="beneficiary_middle_initial" name="beneficiary_middle_initial">
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_last_name">Last Name</label>
                        <input type="text" class="form-control" id="beneficiary_last_name" name="beneficiary_last_name">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_relationship">Relationship to Proposed Insured</label>
                        <input type="text" class="form-control" id="beneficiary_relationship" name="beneficiary_relationship">
                    </div>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_other">If Other:</label>
                        <input type="text" class="form-control" id="beneficiary_other" name="beneficiary_other">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_share">Percentage Share</label>
                        <input type="text" class="form-control" id="beneficiary_share" name="beneficiary_share">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="form-group">
                        <label for="beneficiary_dob">Date of Birth</label>
                        <input type="date" class="form-control" id="beneficiary_dob" name="beneficiary_dob">
                    </div>
                </div>

            </div>
            
             {{-- div end --}}

    
             
             <br>
             <p class="card-description">Finances</p>
    
              <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">What is the purpose of this insurance?</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="insurance_purpose">
                                <option value="Personal">Personal</option>
                                <option value="Business">Business</option>
                                <option value="Investment">Investment</option>
                                <option value="Estate Planning">Estate Planning</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
                
            </div>
            {{-- div end --}}

            <br>
            <p class="card-description">Purpose of Insurance - Personal</p>
   
             <div class="row">
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="income_replacement" />
                                Income Replacement
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="debt_repayment" />
                                Debt Repayment
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="estate_conservation" />
                                Estate Conservation
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="other" />
                                Other
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Details:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="other_details" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Gross Annual Income:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="gross_annual_income" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Total Assets:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="total_assets" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Total Liabilities:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="total_liabilities" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Within the past 5 years, have you filed for bankruptcy or had any judgments or liens filed against you?</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="bankruptcy_judgments_liens">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Please explain and provide the filing and discharge dates:</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="explanation_bankruptcy" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
           </div>
           {{-- div end --}}

           <br>
           <p class="card-description">Purpose of Insurance - Business</p>
  
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Buy/Sell (Entity/Stock Redemption):</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="buy_sell_entity_stock_redemption" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Buy/Sell (Cross Purchase):</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="buy_sell_cross_purchase" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Buy/Sell (Wait-and-See):</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="buy_sell_wait_and_see" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Other:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="other" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Details:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="details" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Is there a key person and what are their special skills and relationship to the business?</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="key_person_skills_relationship" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Details:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="key_person_details" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Proposed Insured's Salary (include bonus):</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="proposed_insured_salary" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Company Book Value:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="company_book_value" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Company Market Value:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="company_market_value" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Proposed Insured's % Ownership:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="proposed_insured_ownership_percentage" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Market Value of Proposed Insured's Ownership:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="market_value_insured_ownership" />
                        </div>
                    </div>
                </div>
                
          </div>
          {{-- div end --}}

          <br>
          <p class="card-description">Business Insurance Carried by Other Owners, Officers, Partners or Key Persons:</p>
 
           <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Title and Interest:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="title_and_interest" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Amounts Now Carried and Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="amounts_now_carried_and_company" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Amount Now Applied For and Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="amount_now_applied_for_and_company" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Within the past 5 years, has the business filed for bankruptcy or had any judgments or liens filed against it?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="business_bankruptcy_judgments_liens">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Please explain and provide the filing and discharge dates:</label>
                    <div class="col-sm-6">
                        <textarea class="form-control" name="explanation_bankruptcy" rows="3"></textarea>
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}



         <br>
         <p class="card-description">Business Insurance Questionnaire</p>

          <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="company_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Type of Organization:</label>
                    <div class="col-sm-6">
                        <input type="checkbox" class="form-check-input" name="organization_type_corporation" />
                        <label class="form-check-label">Corporation</label>
                        <br>
                        <input type="checkbox" class="form-check-input" name="organization_type_partnership" />
                        <label class="form-check-label">Partnership</label>
                        <br>
                        <input type="checkbox" class="form-check-input" name="organization_type_sole_proprietorship" />
                        <label class="form-check-label">Sole Proprietorship</label>
                    </div>
                </div>
            </div>
            
        </div>
		{{-- div end --}}

        <br>
        <p class="card-description">Current Company Book Value</p>

         <div class="row">
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Assets:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="assets" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Liabilities:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="liabilities" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Net Worth:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="net_worth" />
                    </div>
                </div>
            </div>
            
       </div>
       {{-- div end --}}
    
       <br>
       <p class="card-description">Current Company Market Value</p>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Market Value:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="market_value" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Insured's % Ownership:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="insured_ownership_percentage" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Market Value of Insured's Ownership:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="market_value_insured_ownership" />
                    </div>
                </div>
            </div>
            
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">Company Net Profit - Past Two Years (Before taxes and bonuses)</p>

       <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Previous Year:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="previous_year" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Amount:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="previous_year_amount" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Current Year:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="current_year" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Amount:</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="current_year_amount" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">This Year (Est.):</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="this_year_estimated" />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">What other Stockholders, Partners or Key persons are also being insured in favor of the Company?</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="other_insured_persons" />
                </div>
            </div>
        </div>
        
     </div>
     {{-- div end --}}

     <br>
     <p class="card-description">Purpose of Insurance</p>

      <div class="row">
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Key Person:</label>
                <div class="col-sm-6">
                    <input type="checkbox" class="form-check-input" name="key_person" />
                    <label class="form-check-label">Key Person</label>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Buy-Sell Funding:</label>
                <div class="col-sm-6">
                    <input type="checkbox" class="form-check-input" name="buy_sell_funding" />
                    <label class="form-check-label">Buy-Sell Funding</label>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Business Loan:</label>
                <div class="col-sm-6">
                    <input type="checkbox" class="form-check-input" name="business_loan" />
                    <label class="form-check-label">Business Loan</label>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Other Purpose:</label>
                <div class="col-sm-6">
                    <input type="checkbox" class="form-check-input" name="other_purpose" />
                    <label class="form-check-label">Other Purpose</label>
                </div>
            </div>
        </div>
        
    </div>
    {{-- div end --}}


            <br>
            <p class="card-description">Key Person</p>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Salary:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="salary" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Bonus:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="bonus" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Total Compensation:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="total_compensation" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Insured's % of Business Ownership:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="business_ownership_percentage" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Why is this person to be insured important?</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="importance_of_insured" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">What special skills/relationships does this person possess?</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="special_skills_relationships" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
            </div>
            {{-- div end --}}

            <br>
            <p class="card-description">Buy-Sell Funding</p>
   
             <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Insured's % of Business Ownership:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="business_ownership_percentage" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Fair Market Value of the Business:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="fair_market_value" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Type of Agreement:</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="type_of_agreement">
                                <option value="Cross-Purchase Agreement">Cross-Purchase Agreement</option>
                                <option value="Entity Purchase Agreement">Entity Purchase Agreement</option>
                                <option value="Wait-and-See Agreement">Wait-and-See Agreement</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Are all business owners being insured?</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="all_owners_insured">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Why not?</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="reason_for_not_insuring_owners" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
            </div>
            {{-- div end --}}

            <br>
            <p class="card-description">Business Loan</p>
   
             <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Name/Address of Lender:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="lender_name_address" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Amount of Loan:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="loan_amount" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Date and Term of Loan:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="loan_date_term" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Is Lender Requiring This Insurance?</label>
                        <div class="col-sm-6">
                            <select class="form-control" name="lender_requiring_insurance">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Purpose of Loan:</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="loan_purpose" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
           </div>
           {{-- div end --}}

           <br>
           <p class="card-description">Other Purpose</p>
  
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Details:</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="details" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Total Amount of Business-Owned Insurance on Proposed Insured:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="total_insurance_amount" />
                        </div>
                    </div>
                </div>
                
          </div>
          {{-- div end --}}

          <br>
          <p class="card-description">Please enter all business insurance carried by other Owners, Officers, Partners or Key Persons in grid below</p>
 
           <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Title and Interest:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="title_and_interest" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Amount Now Carried and Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="amount_carried" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Amount Now Applied for and Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="amount_applied_for" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}
         <br>
        <div class="col-12 grid-margin">
            <button type="button" class="btn btn-primary mr-2" >Add </button> 
        </div>

         <br>
         <p class="card-description">Insurance History</p>

          <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Have you been offered cash, or any other consideration for obtaining this policy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="offered_cash">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you planning to enter into a finance arrangement to pay any premium payments due under this policy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="finance_arrangement">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you intend to sell or transfer ownership to a third party in the next five years, or have you sold or transferred ownership of a policy to a third party in the last five years?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="intend_to_sell">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">If you have answered yes to any of the above questions, please provide details:</label>
                    <div class="col-sm-6">
                        <textarea class="form-control" name="details" rows="3"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">In the past 12 months, have you applied for any life insurance or do you have any life insurance currently pending, excluding this application?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="applied_for_insurance">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you have existing life insurance or annuity contracts with the company or any other company?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="existing_insurance">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Will this insurance replace or change any existing life insurance or annuity contract with the company or any other company?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="replace_insurance">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Existing Insurance Details:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="policy_for">
                            <option value="Self">Self</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is this a United of Omaha policy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="united_of_omaha_policy">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Company:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="company" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Policy Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="policy_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Face Amount:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="face_amount" />
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">To Be Replaced or Converted?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="to_be_replaced_converted">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Will this policy be replaced, or used as a source of financing?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="source_of_financing">
                            <option value="Replaced">Replaced</option>
                            <option value="Used_as_Source">Used as Source</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Assigned or Sold?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="assigned_sold">
                            <option value="Assigned">Assigned</option>
                            <option value="Sold">Sold</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date Sold:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_sold" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Type of Policy:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="type_of_policy">
                            <option value="Whole Life">Whole Life</option>
                            <option value="Term Life">Term Life</option>
                            <option value="Universal Life">Universal Life</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Pending?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="pending">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is this policy for Business or Personal?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="policy_for">
                            <option value="Business">Business</option>
                            <option value="Personal">Personal</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Year Issued:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="year_issued" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you considering discontinuing making premium payments, surrendering, forfeiting, assigning to the insurer, or otherwise terminating your existing policy or contract?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="considering_discontinuing">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you considering using funds from your existing policies or contracts to pay premiums due on the new policy or contract?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="considering_using_funds">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">The existing policy or contract is being replaced because:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="replaced_reason">
                            <option value="Lower_Premiums">Lower Premiums</option>
                            <option value="Better_Benefits">Better Benefits</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Your state requires that you ask the client if they want the replacement form read to them?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="state_requirement">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="form-check-label">Click here if they do not want the form read, or click "View Forms" at the top of the screen to read the form to the client.</label>
                        <input type="checkbox" class="form-check-input" name="no_form_read" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="form-check-label">List below the form number(s) and brief description(s) of preprinted or electronic sales material which was presented or check 'NONE' box if no sales material was used in this sale:</label>
                        <input type="checkbox" class="form-check-input" name="no_sales_material" />
                        <label class="form-check-label">None</label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Details:</label>
                    <div class="col-sm-6">
                        <textarea class="form-control" rows="4" name="replacement_details"></textarea>
                    </div>
                </div>
            </div>

            
            
        </div>
		{{-- div end --}}

        <br>
        <p class="card-description">Application Part 2</p>

         <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">As a producer, you can choose to stop here and submit the Application Part 1, or you can choose to continue on to complete Application Part 2. Do you wish to stop here and submit Application Part 1?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="submit_part_1">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is the name used for medical records different than the name entered on the application?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="different_name">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Enter Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="medical_record_name" />
                    </div>
                </div>
            </div>
            
       </div>
       {{-- div end --}}

       <br>
       <p class="card-description">Proposed Insured(s) Information</p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Height (in inches):</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="height" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Weight (in pounds):</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="weight" />
                    </div>
                </div>
            </div>
            
      </div>
      {{-- div end --}}

      <br>
         <p class="card-description">Physician Information</p>

          <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does any person proposed for insurance currently have a personal physician?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="has_personal_physician">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Physician For:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="physician_for">
                            <option value="Proposed Insured">Proposed Insured</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Child">Child</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">First Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="physician_first_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Last Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="physician_last_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Healthcare Facility's Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="healthcare_facility_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Street Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="physician_street_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="physician_city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">State:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="physician_state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Zip Code:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="physician_zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone No.:</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="physician_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date Last Seen:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_last_seen" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Reason, Findings, Treatment:</label>
                    <div class="col-sm-6">
                        <textarea class="form-control" rows="4" name="physician_notes"></textarea>
                    </div>
                </div>
            </div>
            
        </div>
		{{-- div end --}}

        <br>
        <p class="card-description">Medical History (Life One)</p>

         <div class="row">
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">1. Have you ever been diagnosed by a member of the medical profession or been tested positive for Human Immunodeficiency Virus (HIV) or Acquired Immune Deficiency Syndrome (AIDS)?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="hiv_aids_diagnosis">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <br>
            <div class="col-12 grid-margin">
                <button type="button" class="btn btn-primary mr-2" >Add More </button> 
            
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Diagnosis:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="hiv_aids_diagnosis_detail" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of Condition:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="hiv_aids_date_condition" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Duration of Condition:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="hiv_aids_duration" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Prescription:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="hiv_aids_prescription" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Dosage/Frequency:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="hiv_aids_dosage_frequency" />
                    </div>
                </div>
            </div>
            
       </div>
       {{-- div end --}}

        <br>
        <p class="card-description">Prescribing Physician/Medical Facility</p>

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
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Health Care Facility's Name:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="facility_name" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Street Address:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="street_address" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">City:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="city" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">State:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="state" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Zip:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="zip" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Phone:</label>
                        <div class="col-sm-6">
                            <input type="tel" class="form-control" name="phone" />
                        </div>
                    </div>
                </div>
                
        </div>
        {{-- div end --}}

       

         <div class="row">

            <div class="form-group">
                <label>2. Have you ever (a) received treatment for, or (b) been advised by a member of the medical profession to seek treatment regarding:</label>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="heart_condition_treatment" name="heart_condition_treatment">
                    <label class="form-check-label" for="heart_condition_treatment">(a) any disease, or abnormal condition of the heart, circulatory system, or blood vessels, including high blood pressure, abnormal heart rhythm, pacemaker or defibrillator, valvular disease, or murmur, coronary artery blockage, chest pain, or stroke/mini-stroke?</label>
                </div>
            </div>
            

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Question 2a Details:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="question_2a_details" />
                        </div>
                    </div>

                    <br>
                    <div class="col-12 grid-margin">
                        <button type="button" class="btn btn-primary mr-2" >Add More </button> 
                    
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Diagnosis:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="diagnosis" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Date of Condition:</label>
                        <div class="col-sm-6">
                            <input type="date" class="form-control" name="date_of_condition" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Duration of Condition:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="duration_of_condition" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Prescription:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="prescription" />
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Dosage/Frequency:</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="dosage_frequency" />
                        </div>
                    </div>
                </div>
            </div>
            
       </div>
       {{-- div end --}}

       <br>
       <p class="card-description">Prescribing Physician/Medical Facility</p>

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
                <label for="street_address">Street Address:</label>
                <input type="text" class="form-control" id="street_address" name="street_address">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="facility_name">Health Care Facility's Name:</label>
                <input type="text" class="form-control" id="facility_name" name="facility_name">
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
                <label for="zip">Zip:</label>
                <input type="text" class="form-control" id="zip" name="zip">
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" class="form-control" id="phone" name="phone">
            </div>
        </div>

    </div>
    
      {{-- div end --}}

     

        <!-- Question 2b -->
        <div class="form-group">
            <label>(b) any disease of the lungs, or respiratory system, including tuberculosis, asthma, chronic bronchitis, emphysema, sleep apnea or shortness of breath?</label>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="respiratory_condition" name="respiratory_condition">
                <label class="form-check-label" for="respiratory_condition">Yes</label>
            </div>
        </div>

        <!-- Details for Question 2b -->
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="question_2b_details">Question 2b Details:</label>
                    <input type="text" class="form-control" id="question_2b_details" name="question_2b_details">
                </div>
                <div class="form-group">
                    <label for="diagnosis">Diagnosis:</label>
                    <input type="text" class="form-control" id="diagnosis" name="diagnosis">
                </div>
                <div class="form-group">
                    <label for="date_of_condition">Date of Condition:</label>
                    <input type="date" class="form-control" id="date_of_condition" name="date_of_condition">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="duration_of_condition">Duration of Condition:</label>
                    <input type="text" class="form-control" id="duration_of_condition" name="duration_of_condition">
                </div>
                <div class="form-group">
                    <label for="prescription">Prescription:</label>
                    <input type="text" class="form-control" id="prescription" name="prescription">
                </div>
                <div class="form-group">
                    <label for="dosage_frequency">Dosage/Frequency:</label>
                    <input type="text" class="form-control" id="dosage_frequency" name="dosage_frequency">
                </div>
            </div>

        </div>

     {{-- div end --}}

    
     <br>
     <p class="card-description">Prescribing Physician/Medical Facility</p>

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
             
             <div class="col-md-12">
                 <div class="form-group row">
                     <label class="col-sm-6 col-form-label">Health Care Facility's Name:</label>
                     <div class="col-sm-6">
                         <input type="text" class="form-control" name="facility_name" />
                     </div>
                 </div>
             </div>
             
             <div class="col-md-12">
                 <div class="form-group row">
                     <label class="col-sm-6 col-form-label">Street Address:</label>
                     <div class="col-sm-6">
                         <input type="text" class="form-control" name="street_address" />
                     </div>
                 </div>
             </div>
             
             <div class="col-md-6">
                 <div class="form-group row">
                     <label class="col-sm-6 col-form-label">City:</label>
                     <div class="col-sm-6">
                         <input type="text" class="form-control" name="city" />
                     </div>
                 </div>
             </div>
             
             <div class="col-md-3">
                 <div class="form-group row">
                     <label class="col-sm-6 col-form-label">State:</label>
                     <div class="col-sm-6">
                         <input type="text" class="form-control" name="state" />
                     </div>
                 </div>
             </div>
             
             <div class="col-md-3">
                 <div class="form-group row">
                     <label class="col-sm-6 col-form-label">Zip:</label>
                     <div class="col-sm-6">
                         <input type="text" class="form-control" name="zip" />
                     </div>
                 </div>
             </div>
             
             <div class="col-md-6">
                 <div class="form-group row">
                     <label class="col-sm-6 col-form-label">Phone:</label>
                     <div class="col-sm-6">
                         <input type="tel" class="form-control" name="phone" />
                     </div>
                 </div>
             </div>
             
     </div>
     {{-- div end --}}

     <p style="color: rgb(251, 255, 0)">same loop going till h</p>


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Next </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

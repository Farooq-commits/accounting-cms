@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">
        
         <h4 class="card-title">FREELANCER REGISTRATION </h4>
         <br>
         <p class="card-description">FREELANCER INFO</p> 
        
         <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="full_name">Full Name (*)</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth (*)</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                    </div>
                    <!-- Address -->
                    <div class="form-group">
                        <label for="address">Address (*)</label>
                        <input type="text" class="form-control" id="address" name="address" required>
                    </div>
                    <!-- Gender -->
                    <div class="form-group">
                        <label for="gender">Gender (*)</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- City -->
                    <div class="form-group">
                        <label for="city">City (*)</label>
                        <select class="form-control" id="city" name="city" required>
                            <!-- Add options for cities here -->
                        </select>
                    </div>
                    <!-- CNIC or B Form No. -->
                    <div class="form-group">
                        <label for="cnic_or_b_form">CNIC or B Form No. (if under 18 years of age) (*)</label>
                        <input type="text" class="form-control" id="cnic_or_b_form" name="cnic_or_b_form">
                    </div>
                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email (*)</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <!-- Cell No -->
                    <div class="form-group">
                        <label for="cell_no">Cell No (*)</label>
                        <input type="tel" class="form-control" id="cell_no" name="cell_no" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <!-- Alternate Contact No -->
                    <div class="form-group">
                        <label for="alternate_contact_no">Alternate Contact No</label>
                        <input type="tel" class="form-control" id="alternate_contact_no" name="alternate_contact_no">
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Education Level -->
                    <div class="form-group">
                        <label for="education_level">Education Level (*)</label>
                        <select class="form-control" id="education_level" name="education_level" required>
                            <option value="matriculation">Matriculation</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="bachelor">Bachelor</option>
                            <option value="masters">Masters</option>
                            <option value="phd">PHD</option>
                            <option value="undergraduate">Undergraduate</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <!-- Number of Clients -->
                    <div class="form-group">
                        <label for="number_of_clients">Number of Clients</label>
                        <input type="number" class="form-control" id="number_of_clients" name="number_of_clients">
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Certification (if any) -->
                    <div class="form-group">
                        <label for="certification">Certification (if any)</label>
                        <input type="text" class="form-control" id="certification" name="certification">
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <div class="row">
            <div class="col-md-6">
                <!-- CNIC -->
                <div class="form-group">
                    <label for="guardian_cnic">CNIC</label>
                    <input type="text" class="form-control" id="guardian_cnic" name="guardian_cnic">
                </div>
                <!-- Name -->
                <div class="form-group">
                    <label for="guardian_name">Name</label>
                    <input type="text" class="form-control" id="guardian_name" name="guardian_name">
                </div>
                <!-- Relation with Freelancer -->
                <div class="form-group">
                    <label for="guardian_relation">Relation with Freelancer</label>
                    <input type="text" class="form-control" id="guardian_relation" name="guardian_relation">
                </div>
            </div>
            <div class="col-md-6">
                <!-- Email -->
                <div class="form-group">
                    <label for="guardian_email">Email</label>
                    <input type="email" class="form-control" id="guardian_email" name="guardian_email">
                </div>
                <!-- Contact -->
                <div class="form-group">
                    <label for="guardian_contact">Contact</label>
                    <input type="tel" class="form-control" id="guardian_contact" name="guardian_contact">
                </div>
            </div>

        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Freelancing Details:</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Freelancing Since -->
                <div class="form-group">
                    <label for="freelancing_since">Freelancing Since</label>
                    <input type="text" class="form-control" id="freelancing_since" name="freelancing_since">
                </div>
                <!-- Address as per CNIC -->
                <div class="form-group">
                    <label for="address_cnic">Address as per CNIC</label>
                    <input type="text" class="form-control" id="address_cnic" name="address_cnic">
                </div>
                <!-- City as per CNIC -->
                <div class="form-group">
                    <label for="city_cnic">City as per CNIC</label>
                    <select class="form-control" id="city_cnic" name="city_cnic">
                        <option value="Karachi">Karachi</option>
                        <option value="Lahore">Lahore</option>
                        <!-- Add more options -->
                    </select>
                </div>
                <!-- Areas of Expertise -->
                <div class="form-group">
                    <label for="expertise">Areas of Expertise</label>
                    <select multiple class="form-control" id="expertise" name="expertise">
                        <option value="IT Consulting">IT Consulting</option>
                        <option value="Software Consulting">Software Consulting</option>
                        <!-- Add more options -->
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <!-- Freelancing Platforms -->
                <div class="form-group">
                    <label for="platforms">Freelancing Platforms</label>
                    <select class="form-control" id="platforms" name="platforms">
                        <option value="Toptal">Toptal</option>
                        <option value="Guru">Guru</option>
                        <!-- Add more options -->
                    </select>
                </div>
                <!-- Freelancing Profile Link -->
                <div class="form-group">
                    <label for="profile_link">Freelancing Profile Link</label>
                    <input type="text" class="form-control" id="profile_link" name="profile_link">
                </div>
                <!-- Target International Market -->
                <div class="form-group">
                    <label for="target_market">Target International Market</label>
                    <select class="form-control" id="target_market" name="target_market">
                        <option value="North America">North America</option>
                        <option value="Europe">Europe</option>
                        <!-- Add more options -->
                    </select>
                </div>
                <!-- NTN -->
                <div class="form-group">
                    <label for="ntn">NTN</label>
                    <input type="text" class="form-control" id="ntn" name="ntn">
                </div>
            </div>

        </div>
        
        {{-- div end --}}
        
        <br>
        <p class="card-description">Documents:</p>

        <div class="row">
            <div class="col-md-4">
                <!-- CNIC Front & Back -->
                <div class="form-group">
                    <label for="cnic_front_back">CNIC Front & Back (pdf or jpeg)</label>
                    <input type="file" class="form-control" id="cnic_front_back" name="cnic_front_back">
                </div>
            </div>
            <div class="col-md-4">
                <!-- NTN Document without business name -->
                <div class="form-group">
                    <label for="ntn_document">NTN Document without business name (pdf or jpeg)</label>
                    <input type="file" class="form-control" id="ntn_document" name="ntn_document">
                </div>
            </div>
            <div class="col-md-4">
                <!-- Bank Account Letter/Certificate -->
                <div class="form-group">
                    <label for="bank_account_letter">Bank Account Letter/Certificate (pdf or jpeg)</label>
                    <input type="file" class="form-control" id="bank_account_letter" name="bank_account_letter">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Declaration:</p>

         <div class="row">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation_checkbox" checked>
                <label class="form-check-label" for="confirmation_checkbox">
                    1- I confirm that I am not an employee of any company that restricts my working as a freelancer (NOC from employer is required if there is such restriction in the employment contract)
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation_checkbox" checked>
                <label class="form-check-label" for="confirmation_checkbox">
                    2- I confirm that the information provided by me in this form is correct and it is open to verification by PSEB.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation_checkbox" checked>
                <label class="form-check-label" for="confirmation_checkbox">
                    3- I do understand that my application for registration/renewal can be rejected by PSEB on the basis of non-provision of required information.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation_checkbox" checked>
                <label class="form-check-label" for="confirmation_checkbox">
                    4- I hereby confirm that the Application Form has been read and understood fully and I agree upon all conditions set forth in the form.
                </label>
            </div>
            
       </div>
        {{-- div end --}}




<br>

<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

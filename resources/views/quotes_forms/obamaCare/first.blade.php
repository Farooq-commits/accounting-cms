@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Obamacare/income')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Obamacare </h4>


         <p class="card-description">Primary contact</p>

        <div class="row">
            <div class="col-md-6">
                <!-- First Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">First Name*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="first_name" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Last Name Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Last Name*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="last_name" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Date of Birth Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of Birth*</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_of_birth" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Coverage State Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Coverage State*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="coverage_state" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Permission Checkbox Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permission" id="permission" required />
                            <label class="form-check-label" for="permission">
                                I've received permission from this consumer to work on their behalf.
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Sex Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Sex*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="sex" required>
                            <option value="" disabled selected>Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Social Security Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Social Security Number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ssn" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Street Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Street Address*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="street_address" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Apt. / Ste. Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Apt. / Ste.</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="apt_ste" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- City Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="city" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- State Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">State*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="state" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Zip Code Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Zip code*</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="zip_code" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- County Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">County</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="county" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- No Permanent Address Checkbox -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="no_permanent_address" id="no_permanent_address">
                            <label class="form-check-label" for="no_permanent_address">
                                Click here if you don't have a permanent address.
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing Address Same as Permanent Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is your mailing address the same as your permanent address?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="mailing_same_as_permanent" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing Street Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Mailing Address</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mailing_street_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing Apt./Ste. Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Apt. / Ste.</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mailing_apt_ste" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing City Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">City</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mailing_city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing State Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">State</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mailing_state" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing Zip Code Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Zip code</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mailing_zip_code" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Mailing County Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">County</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mailing_county" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Email Address Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Email Address*</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="email_address" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Phone Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone Number*</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="phone_number" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Extension Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Extension</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="extension" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Type Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Type*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="type" required>
                            <option value="" disabled selected>Select</option>
                            <option value="home">Home</option>
                            <option value="work">Work</option>
                            <option value="cell">Cell</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Written Language Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Written Language*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="written_language" required>
                            <option value="" disabled selected>Select</option>
                            <option value="english">English</option>
                            <option value="spanish">Spanish</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Spoken Language Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Spoken Language*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="spoken_language" required>
                            <option value="" disabled selected>Select</option>
                            <option value="english">English</option>
                            <option value="spanish">Spanish</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Notice Preference Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How would you like to get notices about your application?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="notice_preference" required>
                            <option value="" disabled selected>Select</option>
                            <option value="email">Email</option>
                            <option value="phone">Phone</option>
                            <option value="mail">Mail</option>
                        </select>
                    </div>
                </div>
            </div>
            
            
        </div>
        {{-- row div end --}}

        <p class="card-description">Household</p>

        <div class="row">
            <div class="col-md-6">
                <!-- Nadia Iqbal Applying for Coverage Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is Nadia Iqbal applying for coverage?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="nadia_iqbal_coverage" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Eligibility for Cost Savings Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you want to see if you are eligible for cost savings?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="cost_savings_eligibility" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Who Else Applying for Coverage Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Who else is applying for coverage?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="other_coverage_applicants" required>
                            <option value="" disabled selected>Select</option>
                            <option value="spouse">Spouse</option>
                            <option value="child">Child</option>
                            <option value="parent">Parent</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            

        </div>
        {{-- div end --}}
        <br>
        <p class="card-description">Household Members</p>

        <div class="row">
            <div class="col-md-4">
                <!-- First Name Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">First Name*</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="first_name" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Middle Name Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Middle (Optional)</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="middle_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Last Name Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Last Name*</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="last_name" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Date of Birth Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of Birth*</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_of_birth" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Sex Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Sex*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="sex" required>
                            <option value="" disabled selected>Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Relationship to You Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Relationship to you*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="relationship_to_you" required>
                            <option value="" disabled selected>Select</option>
                            <option value="spouse">Spouse</option>
                            <option value="child">Child</option>
                            <option value="parent">Parent</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Does Everyone Live with You Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does everyone applying for coverage live with you at the following address?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="everyone_lives_with_you" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Who Does Not Live with You Checkbox Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Who does not live with you?</label>
                    <div class="col-sm-6">
                        <input type="checkbox" class="form-check-input" name="does_not_live_with_you" id="does_not_live_with_you">
                        <label class="form-check-label" for="does_not_live_with_you">Check if applicable</label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Plan to File a Federal Income Tax Return Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you plan to file a federal income tax return for 2024?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="plan_to_file_tax_return" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Filing Taxes Jointly with Spouse Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you filing taxes jointly with your spouse for 2024?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="filing_taxes_jointly" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Claiming Dependents Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you and your spouse claiming any dependents on your taxes for 2024?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="claiming_dependents" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Dependents Checkbox Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Who are these dependents?</label>
                    <div class="col-sm-6">
                        <input type="checkbox" class="form-check-input" name="dependents_claimed" id="dependents_claimed">
                        <label class="form-check-label" for="dependents_claimed">Check if applicable</label>
                    </div>
                </div>
            </div>
            
        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Add Dependant</p>


        <div class="row" id="">
            <div class="col-md-4">
                <!-- First Name Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">First Name*</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="first_name" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Middle Name Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Middle (Optional)</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="middle_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Last Name Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Last Name*</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="last_name" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Suffix Field -->
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Suffix (Optional)</label>
                    <div class="col-sm-8">
                        <select class="form-control" name="suffix">
                            <option value="" selected>Select</option>
                            <option value="jr">Jr</option>
                            <option value="sr">Sr</option>
                            <option value="ii">II</option>
                            <option value="iii">III</option>
                            <option value="iv">IV</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Date of Birth Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date of Birth*</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date_of_birth" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Sex Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Sex*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="sex" required>
                            <option value="" disabled selected>Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Relationship to You Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Relationship to you*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="relationship_to_you" required>
                            <option value="" disabled selected>Select</option>
                            <option value="spouse">Spouse</option>
                            <option value="child">Child</option>
                            <option value="parent">Parent</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- List All Relationships Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">List all relationships between household members</label>
                    <div class="col-sm-6">
                        <textarea class="form-control" name="household_relationships" rows="3"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Nadia Iqbal Live with Anyone Under 19 Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does Nadia Iqbal live with anyone else under the age of 19?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="nadia_live_with_under_19" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Primary Caretaker Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is Nadia Iqbal the primary person taking care of the child under 19?*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="nadia_primary_caretaker" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- SSN Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What is your Social Security Number (SSN)?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ssn" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- No SSN Checkbox Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="no_ssn" id="no_ssn">
                            <label class="form-check-label" for="no_ssn">
                                I don't have an SSN
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Tobacco Use Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Have you used tobacco 4 or more times a week in the past 6 months?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="tobacco_use">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- US Citizenship Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you a US citizen or US national?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="us_citizenship">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Immigration Status Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does the household member have eligible immigration status?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="immigration_status">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Document Type Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Document type that verifies this status</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="document_type">
                            <option value="" disabled selected>Select</option>
                            <option value="passport">Passport</option>
                            <option value="visa">Visa</option>
                            <option value="green_card">Green Card</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Alien Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Alien Number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="alien_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Card Number Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Card Number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="card_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Expiration Date Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Expiration Date</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="expiration_date" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Additional Documents or Status Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does the household member also have any of these documents or status types?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="additional_documents_status">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Name Matching Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Does the name below match the name on this document?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="name_matching">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Lived in the US Since 1996 Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Has the household member lived in the U.S. since 1996?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="us_lived_since_1996">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            
            <div class="col-md-6">
                <!-- Incarceration Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you currently incarcerated (detained or jailed)?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="currently_incarcerated">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- American Indian or Alaska Native Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you an American Indian or Alaska Native?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="american_indian_alaska_native">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Hispanic, Latino, or Spanish Origin Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Are you of Hispanic, Latino, or Spanish origin?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="hispanic_latino_spanish_origin">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Race and Ethnicity Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Race and ethnicity</label>
                    <div class="col-sm-6">
                        <!-- You can use a text input, dropdown, or other appropriate field here based on your specific requirements -->
                        <input type="text" class="form-control" name="race_ethnicity" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Decline to Answer Checkbox Field -->
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="decline_to_answer" id="decline_to_answer">
                            <label class="form-check-label" for="decline_to_answer">
                                Decline to answer
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Sex Assigned at Birth Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What was the household member's sex assigned at birth?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="sex_assigned_at_birth">
                            <option value="" disabled selected>Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Gender Identity Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What's the household member's gender identity? (optional)</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="gender_identity">
                            <option value="" disabled selected>Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Sexual Orientation Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">What's the household member's sexual orientation? (optional)</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="sexual_orientation">
                            <option value="" disabled selected>Select</option>
                            <option value="heterosexual">Heterosexual</option>
                            <option value="homosexual">Homosexual</option>
                            <option value="bisexual">Bisexual</option>
                            <option value="other">Other</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Naturalized or Derived Citizen Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is the household member a naturalized or derived citizen? (optional)</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="naturalized_derived_citizen">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Pregnancy Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Is the household member pregnant?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="pregnant">
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Number of Expected Babies Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How many babies is Nadia expecting during this pregnancy?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="expected_babies">
                            <option value="" disabled selected>Select</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>
            
            
        </div>
        {{-- div end depent --}}
 

<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Next </button> 
 
 </div>


</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


@endsection

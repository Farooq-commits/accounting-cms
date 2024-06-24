@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Non Medical Proposal</h4>

<div class="row">

    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Life Proposed's full name (IN  CAPITAL LETTERS)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="life_proposed_full_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">C.N.I.C No.</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="cnic_no">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Expiry Date</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="expiry_date">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Insurance Date</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="insurance_date">
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Father's/Husband Name of Proposed</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="father_husband_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name of Proposer if ther than life proposed(if yes,also fill in separate supplymentary propsal form) </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="name_of_proposer">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name of the Child Life Proposed (if Child Protection Policy)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="child_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Mother's Maiden Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="mothers_maiden_name">
            </div>
        </div>
    </div>
    

    <h4 class="card-title">particulars of life proposed</h4>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Birth Place</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="birth_place">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date of Birth</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="date_of_birth">
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Age Nearest Birth-Date</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="age_nearest_birth_date">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Sex</label>
            <div class="col-sm-6">
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" name="sex_male" id="male">
                    <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" name="sex_female" id="female">
                    <label class="form-check-label" for="female">Female</label>
                </div>
            </div>
        </div>


        

            
    </div>



    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">What age proof will you give </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="age_proof">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Nationality</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="nationality">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Religion</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="religion">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Address for Correspondence</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="correspondence_address">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Permanent Residential Address</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="permanent_address">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Email Address</label>
            <div class="col-sm-6">
                <input type="email" class="form-control" name="email">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Phone Number</label>
            <div class="col-sm-6">
                <input type="tel" class="form-control" name="phone_number">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Fax Number</label>
            <div class="col-sm-6">
                <input type="tel" class="form-control" name="fax_number">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Nature of work / occupation (with full detail)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="occupation">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Employer's Name and Address</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="employer_address">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">If businessman, state nature of business</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_nature">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name of Business and Address</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_name_address">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">If holding agriculture land state size location and weather near Barani</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="land_details">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">If defense or Ex-defence Personel,Commercial  Airline Flight Crew of plant Protection Pilot state latest medical category </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="monthly_income">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Medical Category (for Defense Personnel, Commercial Airline Flight Crew, Plant Protection Pilots)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="medical_category">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">What is your average monthly income from all sources?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="medical_discharge_details">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Have you ever been discharge on medical Ground from service / employment? if so give details.</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="medical_discharge_details">
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Policy / Proposal No.</th>
                    <th>Name of Company / Zone</th>
                    <th>Some Azured  life Accident </th>
                    <th>Accepted Rejected if accepted, State terms of acceptance </th>
                    <th>Year of Issue</th>
                    <th>Status Inforce/Lapsed/Paid-up Surrendered & other</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" class="form-control" name="policy_no"></td>
                    <td><input type="text" class="form-control" name="company_zone"></td>
                    <td><input type="text" class="form-control" name="sum_assured"></td>
                    <td><input type="text" class="form-control" name="life_accident"></td>
                    <td><input type="text" class="form-control" name="accepted_rejected"></td>
                    <td><input type="text" class="form-control" name="terms_acceptance"></td>
                </tr>
               
                <tr>
                    <td><input type="text" class="form-control" name="policy_no"></td>
                    <td><input type="text" class="form-control" name="company_zone"></td>
                    <td><input type="text" class="form-control" name="sum_assured"></td>
                    <td><input type="text" class="form-control" name="life_accident"></td>
                    <td><input type="text" class="form-control" name="accepted_rejected"></td>
                    <td><input type="text" class="form-control" name="terms_acceptance"></td>
                </tr>
               
                <tr>
                    <td><input type="text" class="form-control" name="policy_no"></td>
                    <td><input type="text" class="form-control" name="company_zone"></td>
                    <td><input type="text" class="form-control" name="sum_assured"></td>
                    <td><input type="text" class="form-control" name="life_accident"></td>
                    <td><input type="text" class="form-control" name="accepted_rejected"></td>
                    <td><input type="text" class="form-control" name="terms_acceptance"></td>
                </tr>
               
                <tr>
                    <td><input type="text" class="form-control" name="policy_no"></td>
                    <td><input type="text" class="form-control" name="company_zone"></td>
                    <td><input type="text" class="form-control" name="sum_assured"></td>
                    <td><input type="text" class="form-control" name="life_accident"></td>
                    <td><input type="text" class="form-control" name="accepted_rejected"></td>
                    <td><input type="text" class="form-control" name="terms_acceptance"></td>
                </tr>
               
            </tbody>
        </table>
    </div>
    
    

    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Plan</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="plan">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Table</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="table">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Term</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="term">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Sum Assured (Rs)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="sum_assured">
            </div>
        </div>
    </div>

    <p>Tick a desired Automatic Non-Forfeiture Option under Section 93(4) of insurance ordinance 2000 cross cut other</p>

    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">(a) Automatic Paid-up</label>
            <div class="col-sm-6">
                <input type="checkbox" class="form-check-input" name="automatic_paid_up">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">(b) Automatic Premium Loan</label>
            <div class="col-sm-6">
                <input type="checkbox" class="form-check-input" name="automatic_premium_loan">
            </div>
        </div>
    </div>
    

    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">Tick against desired supplementary contract(s) and cross out (X) others:</label>
        </div>
        <div class="form-group row">
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="accidental_death_indemnity_benefit">
                    <label class="form-check-label">Accidental death and indemnity benefit (AIB)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="accidental_death_benefit">
                    <label class="form-check-label">Accidental Death benefit (ADB)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="waiver_of_premium_benefit">
                    <label class="form-check-label">Waiver of premium benefit (WP)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="family_income_benefit">
                    <label class="form-check-label">Family income benefit (FIB)</label>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="term_of_insurance_rider">
                    <label class="form-check-label">Term of Insurance Rider (TIR) times for years</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="special_waiver_of_premium_benefit">
                    <label class="form-check-label">Special Waiver of Premium Benefit (SWP)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="guaranteed_insurability">
                    <label class="form-check-label">Guaranteed Insurability (GI)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="hospital_and_surgical_benefit">
                    <label class="form-check-label">Hospital & Surgical Benefit (H&S)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="refund_of_premium_rider">
                    <label class="form-check-label">Refund Of Premium Rider (RPR)</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="refund_of_premium_rider">
                    <label class="form-check-label">Other (Specify)</label>
                </div>
            </div>
        </div>
    </div>


    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">Tick a desired mode of premium payment and cross (X) other options:</label>
        </div>
        <div class="form-group row">
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="yly">
                    <label class="form-check-label">YLY</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="hly">
                    <label class="form-check-label">HLY</label>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="qly">
                    <label class="form-check-label">QLY</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="mly">
                    <label class="form-check-label">MLY</label>
                </div>
            </div>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="mly">
            <label class="form-check-label">Banker's order Ordinary</label>
        </div>
        
    </div>
    
    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">State particulars of First premium deposit:</label>
        </div>
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">(a) Receipt No</label>
            <div class="col-sm-4">
                <input type="text" class="form-control" name="receipt_no">
            </div>
            <label class="col-sm-2 col-form-label">(b) Dated</label>
            <div class="col-sm-4">
                <input type="date" class="form-control" name="dated">
            </div>
        </div>
        <div class="form-group row">
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="for_rs">
                    <label class="form-check-label">For Rs</label>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="cash">
                    <label class="form-check-label">Cash</label>
                </div>
            </div>
        </div>
        <div class="form-group row">
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="cheque">
                    <label class="form-check-label">Cheque</label>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="demand_draft">
                    <label class="form-check-label">Demand Draft</label>
                </div>
            </div>
        </div>
    </div>
    

    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name & Address of usual medical attendant or family doctor:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="medical_attendant_address">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name of nominee(s) (Under Section 72 of Insurance Ordinance 2000):</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="nominee_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">N.I.C no in case of adult or in case of minor, allotted B.form No.:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="nic_or_b_form_no">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Age:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="age">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Relationship with you:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="relationship_with_you">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Appointee's Name:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="appointee_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Appointee's Relationship with nominee:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="appointee_relationship">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Appointee's Signature as his consent:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="appointee_signature">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Appointee's C.N.I.C.No.:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="appointee_cnic_no">
            </div>
        </div>
    </div>

    

    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">LIFE PROPOSED'S PERSONAL STATEMENT OF HEALTH</label>
        </div>
        <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th rowspan="2">FAMILY HISTORY</th>
                    <th colspan="4">LIVING</th>
                    <th colspan="5">DEAD</th>
                </tr>
                <tr>
                    <th>Ages</th>
                    <th>State of Health</th>
                    <th>Year of Death</th>
                    <th>Age of Death</th>
                    <th>Cause of Death</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Father</td>
                    <td><input type="text" class="form-control" name="dead_father_year"></td>
                    <td><input type="text" class="form-control" name="dead_father_age"></td>
                    <td><input type="text" class="form-control" name="dead_father_cause"></td>
                    <td><input type="text" class="form-control" name="dead_father_cause"></td>
                    <td><input type="text" class="form-control" name="dead_father_cause"></td>
                </tr>
                <tr>
                    <td>Mother</td>
                    <td><input type="text" class="form-control" name="dead_mother_year"></td>
                    <td><input type="text" class="form-control" name="dead_mother_age"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                </tr>
                <tr>
                    <td>No. of Brothers</td>
                    <td><input type="text" class="form-control" name="dead_mother_year"></td>
                    <td><input type="text" class="form-control" name="dead_mother_age"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                </tr>
                <tr>
                    <td>No. of Sisters</td>
                    <td><input type="text" class="form-control" name="dead_mother_year"></td>
                    <td><input type="text" class="form-control" name="dead_mother_age"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                </tr>
                <tr>
                    <td>Wife/Husband</td>
                    <td><input type="text" class="form-control" name="dead_mother_year"></td>
                    <td><input type="text" class="form-control" name="dead_mother_age"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                </tr>
                <tr>
                    <td>No. of Sons</td>
                    <td><input type="text" class="form-control" name="dead_mother_year"></td>
                    <td><input type="text" class="form-control" name="dead_mother_age"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                </tr>
                <tr>
                    <td>No. of Daughters</td>
                    <td><input type="text" class="form-control" name="dead_mother_year"></td>
                    <td><input type="text" class="form-control" name="dead_mother_age"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                    <td><input type="text" class="form-control" name="dead_mother_cause"></td>
                </tr>
            </tbody>
        </table>
    </div>
    </div>
    

    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">State:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="state">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Height:</label>
            <div class="col-sm-3">
                <input type="text" class="form-control" name="height_meter" placeholder="meter">
            </div>
            <div class="col-sm-3">
                <input type="text" class="form-control" name="height_cm" placeholder="cm">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Weight:</label>
            <div class="col-sm-3">
                <input type="text" class="form-control" name="weight_kg" placeholder="Kg">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Chest Insp.:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="chest_insp">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Chest Exp.:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="chest_exp">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Abdomen:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="abdomen">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Change of weight in past 12 months:</label>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Loss:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="weight_loss_reasons">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Reasons : </label>
        </div>
        {{-- Acha --}}
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Gain:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="weight_gain_reasons">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Reasons </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="weight_gain_reasons">
            </div>
        </div>
    </div>
    
    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">State average daily consumption of:</label>
            <div class="col-sm-6">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="tobacco_cigarette">
                    <label class="form-check-label">Tobacco/Cigarette</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="pan_niswar">
                    <label class="form-check-label">Pan/Niswar</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="alcohol">
                    <label class="form-check-label">Alcohol</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="drugs">
                    <label class="form-check-label">Drugs</label>
                </div>
            </div>
        </div>
    </div>
    

    <div class="col-md-12 mt-4">
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">State physical impairments (if any) such as defective eyesight or hearing loss, etc.:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="physical_impairments">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">When did illness or injury last keep you away from work? State dates and describe illness or injury:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="last_illness_injury_date_description">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">State dates and results of medical investigations undergone, such as blood, urine, and other laboratory tests, X-rays, ECGs, and others. Also state who conducted the investigation:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="medical_investigations">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">Do you have or have you ever had diseases such as Diabetes, High Blood Pressure, Tuberculosis (TB), Jaundice or Liver, Stomach, Renal Disease, Asthma, Cancer, Epilepsy, Nervous disorders, or any other medical conditions? Please specify with dates if applicable:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="medical_conditions">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">Have you ever had any other disease, injury, or operation? State description, date, and duration. Also state who treated you:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="other_disease_injury_operation">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">Are you in good health? If not, describe the nature of ailment:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="health_condition">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-12 col-form-label">In your family, is there a history of insanity, suicide, or any other disease listed in question 7 above, or does any of them have an infection or hereditary disease? If so, specify:</label>
            <div class="col-sm-12">
                <input type="text" class="form-control" name="family_medical_history">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date of last delivery:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="last_delivery_date">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date(s) of any miscarriage(s):</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="miscarriage_dates">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Are you pregnant?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="pregnant">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date(s) of any caesarean (give reasons):</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="caesarean_dates_reasons">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date of L.M.P:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="lmp_date">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Any history of female disease?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="female_disease_history">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Approximate monthly income of (a) Yourself Rs:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="monthly_income_self">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Your husband's Rs:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="monthly_income_husband">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Qualification:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="qualification">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Do you pay Income Tax / Land Revenue?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="tax_land_revenue">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Husband's life Insurance particulars:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="husband_life_insurance">
            </div>
        </div>
    </div>
    
    
    <div class="col-md-12 mt-4">
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Policy No.</th>
                        <th>Zone/Company</th>
                        <th>Sum Assured</th>
                        <th>Policy No.</th>
                        <th>Zone/Company</th>
                        <th>Sum Assured</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" class="form-control" name="policy_no_1"></td>
                        <td><input type="text" class="form-control" name="zone_company_1"></td>
                        <td><input type="text" class="form-control" name="sum_assured_1"></td>
                        <td><input type="text" class="form-control" name="policy_no_2"></td>
                        <td><input type="text" class="form-control" name="zone_company_2"></td>
                        <td><input type="text" class="form-control" name="sum_assured_2"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    



    
  

</div>



{{-- row div end --}}



</form>
</div>
</div>

@endsection

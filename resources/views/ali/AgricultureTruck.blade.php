@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">  </h4>
             <p class="card-description">Business </p>


<div class="row">


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is the customer currently insured with Progressive Commercial Auto?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="current_insured_with_progressive" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">When should this Progressive Commercial Auto policy start?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="progressive_auto_policy_start_date" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Agent Code:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="agent_code" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Does the customer have a USDOT Number?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="has_usdot_number" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">USDOT Number associated with the customer's business:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="usdot_number" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How is the customer's business structured?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="business_structure" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Business Name (if applies):</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="business_name" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">DBA Name (if applies):</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="dba_name" />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Business </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="dba_name" />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Type of Business </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="dba_name" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Business Type:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="business_type" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Customer Email Address:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="customer_email" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is the customer currently insured?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="is_customer_currently_insured" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Has the customer had continuous coverage? (At least 1 year)</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="continuous_coverage" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Current Bodily Injury Liability Limit:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="current_bodily_injury_limit" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Current Policy Expiration Date:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="current_policy_expiration_date" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Do you have other coverage for the business?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="other_coverage_for_business" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Number of Named Additional Insureds:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="number_of_named_additional_insureds" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Number of Waiver of Subrogation Holders:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="number_of_waiver_of_subrogation_holders" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is a Blanket Additional Insured endorsement needed by contract?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="blanket_additional_insured_needed" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is a Blanket Waiver of Subrogation endorsement needed by contract?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="blanket_waiver_of_subrogation_needed" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Are state or federal filings required?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="filings_required" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Snapshot ProView: Fleet Management and Savings</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="snapshot_proview" required />
            </div>
        </div>
    </div>



    <p class="card-description">Business Owners </p>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">First Name:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Middle Initial:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="middle_initial" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Last Name:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="last_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Suffix:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="suffix" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="address" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="city" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="state" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="zip_code" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Birth:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="date_of_birth" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Primary Phone Number:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="primary_phone_number" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Social Security Number:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="social_security_number" required />
            </div>
        </div>
    </div>
    

    <p class="card-description">Agriculture Truck </p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">VIN:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Year:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="year" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Make:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="make" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Model:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="model" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code where vehicle is located:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vehicle_location_zip" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Farthest one-way distance this vehicle typically travels (90% or more of the time):</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="farthest_distance" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is there a loan/lease on this vehicle?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="loan_lease" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Does the customer need Comprehensive or Collision coverage to protect this vehicle in an accident or loss?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="coverage_needed" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">What is the value of the permanently attached equipment?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="attached_equipment_value" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle has no equipment:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vehicle_has_no_equipment" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">If this vehicle was sold today, how much would it be worth (excluding any permanently attached equipment)?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vehicle_worth" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="comprehensive" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collision:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="collision" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Medical Payments:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="medical_payments" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Rental Reimbursement:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="rental_reimbursement" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside Assistance:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="roadside_assistance" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fire & Theft w/ Combined Additional Coverage:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="fire_theft_combined_coverage" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive Only:</label>
            <div class="col-sm-9">
                <input type="checkbox" class="form-check-input" name="comprehensive_only" />
            </div>
        </div>
    </div>



    <p class="card-description">Coverages </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bodily Injury & Property Damage:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="bodily_injury_property_damage" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Motorist Bodily Injury:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="uninsured_underinsured_motorist_bodily_injury" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Property Damage:*</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="uninsured_underinsured_property_damage" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Personal Injury Protection:*</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="personal_injury_protection" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Any Auto Liability</label>
            <div class="col-sm-9">
                <input type="checkbox" class="form-check-input" name="any_auto_liability" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How much did the customer spend in renting, hiring or borrowing vehicles last year, including the cost to hire drivers not listed on the policy?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="renting_hiring_last_year" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is any auto requested because of a contractual requirement?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="auto_requested_contractual_requirement" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Are all vehicles owned by the customer and used in the business listed on this policy?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="all_vehicles_listed_on_policy" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How many people does the customer utilize to conduct their business? (Including employees, volunteers, members and independent contractors)</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="people_utilized_in_business" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Any Auto coverage limit</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="any_auto_coverage_limit" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hired Auto Liability</label>
            <div class="col-sm-9">
                <input type="checkbox" class="form-check-input" name="hired_auto_liability" />
            </div>
        </div>
    </div>
    
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How much did the customer spend in renting, hiring, or borrowing vehicles last year, including the cost to hire drivers not listed on the policy?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="spend_in_renting_last_year" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hired Auto coverage limit</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="hired_auto_coverage_limit" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Employer Non-Owned Auto Liability</label>
            <div class="col-sm-9">
                <input type="checkbox" class="form-check-input" name="employer_non_owned_auto_liability" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Are non-owned vehicles which are not listed on the policy used in the business?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="non_owned_vehicles_used_in_business" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">On average, how many times per week?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="average_times_per_week" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How many people does the customer utilize to conduct their business? (Including employees, volunteers, members and independent contractors)</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="people_utilized_in_business_2" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Employer Non-Owned Auto Liability coverage limit</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="employer_non_owned_auto_liability_coverage_limit" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Non-Owned Trailer Physical Damage</label>
            <div class="col-sm-9">
                <input type="checkbox" class="form-check-input" name="non_owned_trailer_physical_damage" />
            </div>
        </div>
    </div>
    
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Number of Non-Owned Trailers</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="number_of_non_owned_trailers" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Non-Owned Trailer Type (most used)</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="non_owned_trailer_type" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">What is the length of this trailer?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="trailer_length" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Non-Owned Trailer Physical Damage coverage limit</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="non_owned_trailer_physical_damage_coverage_limit" required />
            </div>
        </div>
    </div>
    
    

    <p class="card-description">Drivers </p>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">First Name</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_first_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Middle Initial</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_middle_initial" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Last Name</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_last_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of birth</label>
            <div class="col-sm-9">
                <input type="date" class="form-control" name="driver_date_of_birth" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver's License State</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_license_state" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Exclude this driver from the policy?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="exclude_driver_from_policy" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Has this driver had any accidents or violations in the past 5 years?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accidents_violations_past_5_years" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Incident</label>
            <div class="col-sm-9">
                <input type="date" class="form-control" name="driver_date_of_incident" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Accident/Violation</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>
    

    <p class="card-description">Another Incident </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Incident</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Accident/Violation</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>
    

    <p class="card-description">Another Incident </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Incident</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Accident/Violation</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>


    <p class="card-description">Another Incident </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Incident</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Accident/Violation</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>

    <p class="card-description">Another Incident </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Incident</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Accident/Violation</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>


    <p class="card-description">Need an SR22?</p>

    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Choose State</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="driver_accident_violation" />
            </div>
        </div>
    </div>


</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

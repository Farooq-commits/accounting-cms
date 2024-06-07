@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Limousine</h4>
             <p class="card-description">Business </p>


<div class="row">

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Is the customer currently insured with Progressive Commercial Auto?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="currently_insured_with_progressive" />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">When should this Progressive Commercial Auto policy start?</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="progressive_policy_start_date" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Agent Code</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="agent_code" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Does the customer have a USDOT Number?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="has_usdot_number" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">USDOT Number associated with the customer's business:</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="usdot_number" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">How is the customer's business structured?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_structure" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Business Name (if applies)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_name" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">DBA Name (if applies)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="dba_name" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Business</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_type" />
            </div>
        </div>
    </div>
     
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Type of Business</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_type" />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Business Type</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="business_type" />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Customer Email Address</label>
            <div class="col-sm-6">
                <input type="email" class="form-control" name="customer_email" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Is the customer currently insured?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="is_customer_currently_insured" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Has the customer had continuous coverage? (At least 1 year)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="continuous_coverage" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Current Bodily Injury Liability Limit</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="bodily_injury_limit" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Current Policy Expiration Date</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="current_policy_expiration_date" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Do you have other coverage for the business?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="has_other_coverage" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Number of Named Additional Insureds</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="named_additional_insureds" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Number of Waiver of Subrogation Holders</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="waiver_of_subrogation_holders" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Is a Blanket Additional Insured endorsement needed by contract?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="blanket_additional_insured_needed" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Is a Blanket Waiver of Subrogation endorsement needed by contract?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="blanket_waiver_of_subrogation_needed" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Are state or federal filings required?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="filings_required" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Snapshot ProView: Fleet Management and Savings</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="snapshot_proview" />
            </div>
        </div>
    </div>
    



    <p class="card-description">Business Owners </p>


    <!-- First Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">First Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="first_name" />
        </div>
    </div>
</div>

<!-- Middle Initial -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Middle Initial</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="middle_initial" />
        </div>
    </div>
</div>

<!-- Last Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Last Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="last_name" />
        </div>
    </div>
</div>

<!-- Suffix -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Suffix</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="suffix" />
        </div>
    </div>
</div>

<!-- Address -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address" />
        </div>
    </div>
</div>

<!-- City -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city" />
        </div>
    </div>
</div>

<!-- State -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">State</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="state" />
        </div>
    </div>
</div>

<!-- Zip Code -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Zip Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="zip_code" />
        </div>
    </div>
</div>

<!-- Date of Birth -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Date of Birth</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="date_of_birth" />
        </div>
    </div>
</div>

<!-- Primary Phone Number -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Primary Phone Number</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="primary_phone_number" />
        </div>
    </div>
</div>

<!-- Social Security Number -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Social Security Number</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="social_security_number" />
        </div>
    </div>
</div>


    <p class="card-description">Limousine</p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">VIN</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="vin" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Year</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="year" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Make</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="make" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Model</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="model" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Body Style</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="BodyStyle" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Zip Code where vehicle is located</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="vehicle_location_zip" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Farthest one-way distance this vehicle typically travels (90% or more of the time)</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="farthest_distance" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Is there a loan/lease on this vehicle?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="loan_or_lease" />
            </div>
        </div>
    </div>  
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Does the customer need Comprehensive or Collision coverage to protect this vehicle in an accident or loss?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="coverage_needed" />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">What is the value of the permanently attached equipment?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="attached_equipment_value" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Vehicle has no equipment</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="no_equipment" />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">If this vehicle was sold today, how much would it be worth (excluding any permanently attached equipment)?</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="vehicle_value" />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Comprehensive </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="comprehensive_only" />
            </div>
        </div>
    </div>
    
   



    <div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Collision</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="collision" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Medical Payments</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="medical_payments" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Rental Reimbursement</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="rental_reimbursement" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Roadside Assistance</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="roadside_assistance" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fire & Theft w/ Combined Additional Coverage</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fire_theft_combined_coverage" />
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Comprehensive Only</label>
        <div class="col-sm-6">
            <input type="checkbox" class="form-check-input" name="comprehensive_only" />
        </div>
    </div>
</div>
    

<p class="card-description">Limousine ONLY</p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Is this vehicle used for business, personal, or both?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="vehicle_usage" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">How many passengers does this vehicle seat?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="passenger_capacity" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Is this vehicle equipped to lift or carry a wheelchair?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="wheelchair_equipped" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Is this vehicle used to transport seasonal farm workers?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="seasonal_farm_workers_transport" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Is any revenue generated from using the vehicle to transport passengers for a fee, either provided directly by the customer or by a third party (ex. Medicare, government entity, etc.)?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="revenue_generated_transportation" />
        </div>
    </div>
</div>




    <p class="card-description">Coverages</p>
    
    <!-- Bodily Injury & Property Damage -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Bodily Injury & Property Damage</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="bodily_injury_property_damage" />
        </div>
    </div>
</div>

<!-- Uninsured/Underinsured Motorist Bodily Injury -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Uninsured/Underinsured Motorist Bodily Injury</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="uninsured_motorist_bodily_injury" />
        </div>
    </div>
</div>

<!-- Uninsured/Underinsured Property Damage -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Uninsured/Underinsured Property Damage:*</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="uninsured_property_damage" />
        </div>
    </div>
</div>

<!-- Personal Injury Protection -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Personal Injury Protection:*</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="personal_injury_protection" />
        </div>
    </div>
</div>

<!-- Any Auto Liability -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Any Auto Liability</label>
        <div class="col-sm-6">
            <input type="checkbox" class="form-check-input" name="any_auto_liability" />
        </div>
    </div>
</div>

<!-- How much did the customer spend in renting, hiring or borrowing vehicles last year? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">How much did the customer spend in renting, hiring or borrowing vehicles last year, including the cost to hire drivers not listed on the policy?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="spending_last_year" />
        </div>
    </div>
</div>

<!-- Is any auto requested because of a contractual requirement? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Is any auto requested because of a contractual requirement?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="auto_contractual_requirement" />
        </div>
    </div>
</div>

<!-- Are all vehicles owned by the customer and used in the business listed on this policy? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Are all vehicles owned by the customer and used in the business listed on this policy?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="all_vehicles_listed" />
        </div>
    </div>
</div>

<!-- How many people does the customer utilize to conduct their business? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">How many people does the customer utilize to conduct their business? (Including employees, volunteers, members and independent contractors)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="people_utilized" />
        </div>
    </div>
</div>

<!-- Any Auto coverage limit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Any Auto coverage limit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="any_auto_coverage_limit" />
        </div>
    </div>
</div>

<!-- Hired Auto Liability -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Hired Auto Liability</label>
        <div class="col-sm-6">
            <input type="checkbox" class="form-check-input" name="hired_auto_liability" />
        </div>
    </div>
</div>

<!-- How much did the customer spend in renting, hiring, or borrowing vehicles last year? (Hired Auto) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">How much did the customer spend in renting, hiring, or borrowing vehicles last year, including the cost to hire drivers not listed on the policy?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="spending_last_year_hired_auto" />
        </div>
    </div>
</div>

<!-- Hired Auto coverage limit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Hired Auto coverage limit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="hired_auto_coverage_limit" />
        </div>
    </div>
</div>
    
<!-- Employer Non-Owned Auto Liability -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Employer Non-Owned Auto Liability</label>
        <div class="col-sm-6">
            <input type="checkbox" class="form-check-input" name="employer_non_owned_auto_liability" />
        </div>
    </div>
</div>

<!-- Are non-owned vehicles which are not listed on the policy used in the business? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Are non-owned vehicles which are not listed on the policy used in the business?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="non_owned_vehicles_used" />
        </div>
    </div>
</div>

<!-- On average, how many times per week? (Non-Owned Vehicles) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">On average, how many times per week? </label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="average_per_week_non_owned_vehicles" />
        </div>
    </div>
</div>

<!-- How many people does the customer utilize to conduct their business? (Non-Owned Vehicles) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">How many people does the customer utilize to conduct their business? (Including employees, volunteers, members and independent contractors)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="people_utilized_non_owned_vehicles" />
        </div>
    </div>
</div>

<!-- Employer Non-Owned Auto Liability coverage limit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Employer Non-Owned Auto Liability coverage limit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="employer_non_owned_auto_coverage_limit" />
        </div>
    </div>
</div>

<!-- Non-Owned Trailer Physical Damage -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Non-Owned Trailer Physical Damage</label>
        <div class="col-sm-6">
            <input type="checkbox" class="form-check-input" name="non_owned_trailer_physical_damage" />
        </div>
    </div>
</div>

<!-- Number of Non-Owned Trailers -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Number of Non-Owned Trailers</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="number_of_non_owned_trailers" />
        </div>
    </div>
</div>

<!-- Non-Owned Trailer Type (most used) -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Non-Owned Trailer Type (most used)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="non_owned_trailer_type" />
        </div>
    </div>
</div>

<!-- What is the length of this trailer? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">What is the length of this trailer?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="trailer_length" />
        </div>
    </div>
</div>

<!-- Non-Owned Trailer Physical Damage coverage limit -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Non-Owned Trailer Physical Damage coverage limit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="non_owned_trailer_physical_damage_limit" />
        </div>
    </div>
</div>




    <p class="card-description">Drivers </p>

<!-- First Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">First Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="first_name" />
        </div>
    </div>
</div>

<!-- Middle Initial -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Middle Initial</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="middle_initial" />
        </div>
    </div>
</div>

<!-- Last Name -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Last Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="last_name" />
        </div>
    </div>
</div>

<!-- Date of birth -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Date of Birth</label>
        <div class="col-sm-6">
            <input type="date" class="form-control" name="date_of_birth" />
        </div>
    </div>
</div>

<!-- Driver's License State -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Driver's License State</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="license_state" />
        </div>
    </div>
</div>

<!-- Exclude this driver from the policy? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Exclude this driver from the policy?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="exclude_from_policy" />
        </div>
    </div>
</div>

<!-- Has this driver had any accidents or violations in the past 5 years? -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Has this driver had any accidents or violations in the past 5 years?</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="accidents_or_violations" />
        </div>
    </div>
</div>

<!-- Date of Incident -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Date of Incident</label>
        <div class="col-sm-6">
            <input type="date" class="form-control" name="date_of_incident" />
        </div>
    </div>
</div>

<!-- Accident/Violation -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Accident/Violation</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="accident_or_violation" />
        </div>
    </div>
</div>





    <p class="card-description">Another Incident </p>

    <!-- Date of Incident -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Date of Incident</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="date_of_incident" />
        </div>
    </div>
</div>

<!-- Accident/Violation -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Accident/Violation</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="accident_or_violation" />
        </div>
    </div>
</div>



<p class="card-description">Another Incident </p>

<!-- Date of Incident -->
<div class="col-md-6">
<div class="form-group row">
    <label class="col-sm-6 col-form-label">Date of Incident</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" name="date_of_incident" />
    </div>
</div>
</div>

<!-- Accident/Violation -->
<div class="col-md-6">
<div class="form-group row">
    <label class="col-sm-6 col-form-label">Accident/Violation</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" name="accident_or_violation" />
    </div>
</div>
</div>

<p class="card-description">Another Incident </p>

<!-- Date of Incident -->
<div class="col-md-6">
<div class="form-group row">
    <label class="col-sm-6 col-form-label">Date of Incident</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" name="date_of_incident" />
    </div>
</div>
</div>

<!-- Accident/Violation -->
<div class="col-md-6">
<div class="form-group row">
    <label class="col-sm-6 col-form-label">Accident/Violation</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" name="accident_or_violation" />
    </div>
</div>
</div>


<p class="card-description">Another Incident </p>

<!-- Date of Incident -->
<div class="col-md-6">
<div class="form-group row">
    <label class="col-sm-6 col-form-label">Date of Incident</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" name="date_of_incident" />
    </div>
</div>
</div>

<!-- Accident/Violation -->
<div class="col-md-6">
<div class="form-group row">
    <label class="col-sm-6 col-form-label">Accident/Violation</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" name="accident_or_violation" />
    </div>
</div>
</div>

    
<p class="card-description">Need an SR22?</p>

<div class="col-md-6">

    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Choose State</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="date_of_incident" />
        </div>
    </div>

    </div>


</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

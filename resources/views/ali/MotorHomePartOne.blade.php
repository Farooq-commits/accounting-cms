@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Motor Home </h4>
             <p class="card-description">Principal Name Insured</p>


<div class="row">


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">First Name </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Middle Intial </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Last Name</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Suffix</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Birth</label>
            <div class="col-sm-9">
                <input type="date" class="form-control" name="dob" required />
            </div>
        </div>
    </div>


    {{-- Contact Info --}}
    <br><br>
    <p class="card-description">Contact Information</p>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Customer Email
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Phone Number
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <br><br>
    <p class="card-description">Address</p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Sate 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is this your Primary residence?
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Do you have a different mailing address?
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">PO Box or Military Address:</label>
            <div class="col-sm-9">
                <input type="checkbox" name="po_box_or_military_address" />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Mailing Address 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Has the Insured moved in the last 2 months? 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Prior Address
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Prior City
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Prior State
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Prior ZIp Code
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Was the above disclosure read or provided to the consumer?
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Policy Effective Date
            </label>
            <div class="col-sm-9">
                <input type="date" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


    <br><br>
    <p class="card-description">Vehicle Details</p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">VIN
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Year
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Make
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Model
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Body Style
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Original Owner
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">RV value (estimated ACV)
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Garaging Zip Code
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is the trailer parked at a single location year round?
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is the trailer kept at a Campground/RV Park?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="trailer_location" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">RV permanently on blocks or a permanent foundation?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="rv_permanent_location" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Have the trailer wheels been removed?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="trailer_wheels_removed" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Permanently installed utility connection?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="permanently_installed_utility" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">RV rented out to others?</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="rv_rented_out" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Primary Vehicle Use:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="primary_vehicle_use" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Enter the number of days the vehicle is used per year:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="days_used_per_year" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Physical Damage:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="physical_damage" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive Deductible:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="comprehensive_deductible" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collision Deductibles:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="collision_deductibles" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Disappearing Deductible:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="disappearing_deductible" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Emergency Expenses:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="emergency_expenses" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vacation Liability:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vacation_liability" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Personal Effects (max of $99,000):</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="personal_effects" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="roadside" required />
            </div>
        </div>
    </div>
     

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Disappearing Deductibles</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="roadside" required />
            </div>
        </div>
    </div>

    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Pest Damage Protection:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="pest_damage_protection" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roof Protection Plus:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="roof_protection_plus" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Trailer:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="roof_protection_plus" required />
            </div>
        </div>
    </div>
    






    <br><br>
    <h4 class="card-title">Add Lien holder + </h4>
    <p class="card-description">Lienholders</p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company Name 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Name 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <br><br>
    <p class="card-description">Add Additional Interest+</p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company Name 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Name 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


    <br>
<div class="col-12 grid-margin">
   <button type="submit" class="btn btn-primary mr-2" >Add More Travel Trailers</button> 
</div>



<br><br>
<p class="card-description"> Motor Home Details</p>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">You have RV insurance in the last 12 months?        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="boat_liability_insurance_last_12_months" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Prior RV Insurance Carrier        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="prior_boat_insurance_carrier" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Prior Policy Term Expiration Date</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="prior_policy_term_expiration_date" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Association Name (optional)</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="association_name" />
        </div>
    </div>
</div>

<br><br>
<p class="card-description">Coverage</p>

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
            <input type="text" class="form-control" name="uninsured_underinsured_bodily_injury" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Uninsured/Underinsured Property Damage:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="uninsured_underinsured_property_damage" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Physical Damage:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="physical_damage" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Medical Payment:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="medical_payment" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Personal Injury Protection:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="personal_injury_protection" required />
        </div>
    </div>
</div>




<br><br>
<p class="card-description">Additional Drivers</p>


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
        <label class="col-sm-3 col-form-label">Marital Status:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="marital_status" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Relationship to Principal Insured:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="relationship_to_principal_insured" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Date of Birth:</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" name="date_of_birth" required />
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

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Gender:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="gender" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Highest Level of Education:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="highest_education_level" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Auto Driver Status</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="rated" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Driver's License State:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="drivers_license_state" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Driver License Type:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="driver_license_type" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Driver License Status:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="driver_license_status" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">License Number:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="license_number" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">State Filing:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="state_filing" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Has the driver had any accidents or violations in the past 5 years?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Years RV Operating Experience?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="years_boating_experience" required />
        </div>
    </div>
</div>



<br><br>
<p class="card-description"> Accident/Violations</p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Code #1</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Date #1</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>


<br><br>
<p class="card-description"> Another Incident </p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Code #1</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Date #1</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>

<br><br>
<p class="card-description"> Another Incident </p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Code #1</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Date #1</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>




<br><br>
<p class="card-description"> Another Incident </p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Code #1</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Date #1</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>



<br><br>
<p class="card-description"> Another Incident </p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Code #1</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Incident Date #1</label>
        <div class="col-sm-9">
            <input type="date" class="form-control" name="approved_safety_course_completion" required />
        </div>
    </div>
</div>


<br><br>
<p class="card-description"> Other Information</p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Apply Paperless and accept documents and bills delivered through email?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="paperless_accept_email" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Total number of residents living in the home including listed drivers, excluded drivers, children and roommates:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="total_residents_in_home" required />
        </div>
    </div>
</div>
    
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Primary Residence:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="primary_residence" required />
        </div>
    </div>
</div>


<br><br>
<p class="card-description"> Multi Policy Discount</p>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Auto:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="auto" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Renters:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="renters" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Motorcycle:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="motorcycle" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Boat:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="boat" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Motor Home:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="motor_home" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Travel Trailer:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="travel_trailer" />
        </div>
    </div>
</div>

<p class="card-description"> Choose any additional Progressive products that the Insured or Spouse currently has or will purchase in the next month</p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Commercial Lines:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="commercial_lines" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">No Other Risks Apply:</label>
        <div class="col-sm-9">
            <input type="checkbox" name="no_other_risks_apply" />
        </div>
    </div>
</div>







</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

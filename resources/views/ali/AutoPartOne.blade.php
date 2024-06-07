@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Auto </h4>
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
            <label class="col-sm-3 col-form-label">Home Apt. #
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
            <label class="col-sm-3 col-form-label">Vehicle Type
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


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
            <label class="col-sm-3 col-form-label">Garaging Zip Code

            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Primary Vehicle Use

            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How long has the customer had this vehicle?

            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle used for Rideshare/TNC (uber, Door Dash, Etc)

            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle used for delivery (Excluding ride share)
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="trailer_location" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Annual Miles
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="rv_permanent_location" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Value
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="trailer_wheels_removed" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">One Ton
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="permanently_installed_utility" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive Deductible:*
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="rv_rented_out" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collision Deductible:
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="primary_vehicle_use" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Rental:
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="days_used_per_year" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside/Trip Interruption:
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="physical_damage" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Custom Parts & Equipment:
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="comprehensive_deductible" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Payoff:
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="collision_deductibles" required />
            </div>
        </div>
    </div>
    
    


    <br><br>
    <p class="card-description">Lien holder</p>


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
    <p class="card-description">Additional Interest+</p>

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
   <button type="submit" class="btn btn-primary mr-2" >Add More Autos</button> 
</div>



<br><br>
<p class="card-description"> Auto Details</p>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Insured/Spouse has Vehicle liablity insurance for past 6 months with no more than 30 days lapse?
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="boat_liability_insurance_last_12_months" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Prior Auto Insurance carrier name
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="prior_boat_insurance_carrier" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">What were the Bodily Injury limits on your most recent policy?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="prior_policy_term_expiration_date" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Number of years with your most recent auto insurance carrier?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="association_name" />
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Have you included all drivers required to be listed within the driver section of the quote?*</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="association_name" />
        </div>
    </div>
</div>



<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">How many injury claims (PIP) were made within the last 5 years on insurance policies where any of the drivers listed on this quote were insured?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="association_name" />
        </div>
    </div>
</div>



<br><br>
<p class="card-description">Coverages</p>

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
        <label class="col-sm-3 col-form-label">Uninsured/Underinsured Property Damage:*</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="uninsured_underinsured_property_damage" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Medical Payment:*    </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="physical_damage" required />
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




<br><br>
<p class="card-description">Driver Information</p>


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
        <label class="col-sm-3 col-form-label">Auto Driver Status: 
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="highest_education_level" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Driver's License State
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="highest_education_level" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Driver License Type
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="drivers_license_state" required />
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
        <label class="col-sm-3 col-form-label">Years Licensed
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="state_filing" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Occupation
</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Distant Student
</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Good Student
</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Approved Safety Course Completion?
</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Has the driver had any accidents or violations in the past 5 years?
</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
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

{{-- 
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Do you have a motorcycle endorsement?
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="registered_for_on_road_use" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Years Riding experience?
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="registered_for_on_road_use" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">How often does the customer ride in season?
        </label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="registered_for_on_road_use" required />
        </div>
    </div>
</div>


<br><br>
<p class="card-description"> Driver Discounts</p>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">H.O.G. Member:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="hog_member" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Operator Safety Course:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="operator_safety_course" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">When was this course completed:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="course_completion_date" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Alcohol and Drug Awareness Program:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="alcohol_drug_awareness_program" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">When was this course completed:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="awareness_program_completion_date" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Motorcycle Rider Group:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="motorcycle_rider_group" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Home Ownership:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="home_ownership" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Multi-line Discounts:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="multi_line_discounts" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Motorcycle/Off-Road Vehicle Insurance History:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="insurance_history" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Enter the date applicant's current insurance ends:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="current_insurance_end_date" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Enter the date applicant's prior insurance ended:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="prior_insurance_end_date" required />
        </div>
    </div>
</div>

 --}}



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

<br><br>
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

@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Boat Part 1</h4>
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
            <label class="col-sm-3 col-form-label">Hull ID Number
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
            <label class="col-sm-3 col-form-label">Hull length
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hull Material
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Number of Motors
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Horsepower
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Propulsion Type
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Does the Boat/PWC have an exposed engine
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Engine outdoor modified to enhance performance
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Maximum Speed
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Would you like to insure your trailer
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
  

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">  Watercraft market value (including trailer if selected above)
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle Purchase Year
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
            <label class="col-sm-3 col-form-label">Storage Mooring Zip Code
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Boat/PWC kept at residence in season
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Select location at your place of residence?
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Where is Boat/PWC kept during boating season?
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Boat/PWC Use
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Multi Owner
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Watercraft market value (including trailer if selected above):*
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fuel and Oil Spill
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured Boater
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Physical Damage 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive Deductible 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collision Deductibles 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Disappearing Deductibles
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside/Trip Interruption:
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Propulsion Plus
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Sign and Glide
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Coastal Navigation 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hurricane Haul out 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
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
   <button type="submit" class="btn btn-primary mr-2" >Add More Boats</button> 
</div>



<br><br>
<p class="card-description"> Boat Details</p>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Has the Named Insured had Boat liability insurance in the last 12 months?*</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="boat_liability_insurance_last_12_months" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Prior Boat/PWC Insurance Carrier</label>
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

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Have you included all operators required to be listed within the Household Members section of the quote?</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="operators_included" />
        </div>
    </div>
</div>


<br><br>
<p class="card-description"> Coverage</p>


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
        <label class="col-sm-3 col-form-label">Fishing Equipment:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="fishing_equipment" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Personal Effects:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="personal_effects" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Bodily Injury & Personal Effects:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="bodily_injury_personal_effects" required />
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


<br><br>
<p class="card-description"> Drivers</p>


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
        <label class="col-sm-3 col-form-label">Rated:</label>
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
        <label class="col-sm-3 col-form-label">Accidents or Violations in the Past 5 Years:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="accidents_violations_past_5_years" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Years Boating Experience:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="years_boating_experience" required />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Approved Safety Course Completion:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" name="approved_safety_course_completion" required />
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

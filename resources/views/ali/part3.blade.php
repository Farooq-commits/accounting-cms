@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Auto Part 3</h4>
             <p class="card-description">Auto</p>


<div class="row">

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle Type:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="vehicle_type">
                    <option value="1981 or Newer">1981 or Newer</option>
                    <option value="Pre 1981">Pre 1981</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">VIN</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Year</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Make</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Model:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Body Style</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Garaging Zip Code</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="vin" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Primary Vehicle Use:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="primary_vehicle_use">
                    <option value="Pleasure/Personal">Pleasure/Personal</option>
                    <option value="Business">Business</option>
                    <option value="Commute">Commute</option>
                    <option value="Farm">Farm</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">How long has the customer had this vehicle?</label>
            <div class="col-sm-9">
                <select class="form-control" required name="vehicle_duration">
                    <option value="Less than 1 month">Less than 1 month</option>
                    <option value="At least 1 month but less than 6 months">At least 1 month but less than 6 months</option>
                    <option value="At least 6 months but less than 1 year">At least 6 months but less than 1 year</option>
                    <option value="At least 1 year but less than 3 years">At least 1 year but less than 3 years</option>
                    <option value="At least 3 years but less than 5 years">At least 3 years but less than 5 years</option>
                    <option value="More than 5 years">More than 5 years</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle used for Rideshare/TNC (Uber, DoorDash, etc):</label>
            <div class="col-sm-9">
                <select class="form-control" required name="rideshare_tnc">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle used for delivery (Excluding rideshare):</label>
            <div class="col-sm-9">
                <select class="form-control" required name="delivery_vehicle">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Annual Miles:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="annual_miles" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Value:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="value" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">One Ton:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="one_ton">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive Deductible:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="comprehensive_deductible">
                    <option value="None">None</option>
                    <option value="100">100</option>
                    <option value="250">250</option>
                    <option value="500">500</option>
                    <option value="750">750</option>
                    <option value="1000">1000</option>
                    <option value="1500">1500</option>
                    <option value="2000">2000</option>
                </select>
            </div>
        </div>
    </div>

    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collision Deductible:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="collision_deductible">
                    <option value="2000">2000</option>
                    <option value="1500">1500</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Rental:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="rental">
                    <option value="40 per day">40 per day</option>
                    <option value="50 per day">50 per day</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside/Trip Interruption:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="roadside_trip_interruption">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Rental:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="rental">
                    <option value="None">None</option>
                    <option value="40 per day">40 per day</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside/Trip Interruption:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="roadside_trip_interruption">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Custom Parts & Equipment:*</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="custom_parts_equipment" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Payoff:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="payoff">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <h4 class="card-title">Add Lien holder + Part 3</h4>
    <p class="card-description">Auto   Lienholders </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company Name:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Name:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">ZIP Code:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Copy Lienholder to Additional Interest:</label>
            <div class="col-sm-9">
                <input type="checkbox" name="copy_to_additional_interest" />
            </div>
        </div>
    </div>
    

    <h4 class="card-title">Add Additional Interest+ Part 3</h4>
    <p class="card-description">Auto Lienholders </p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company Name:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Name:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City :</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">ZIP Code:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    Add More Motorcycles

    <h4 class="card-title">Add More Motorcycles Part 3</h4>
    <p class="card-description">Motorcycles </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Has the Named Insured had Motorcycle liability insurance in the last 12 months?</label>
            <div class="col-sm-9">
                <select class="form-control" required name="motorcycle_liability_insurance">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Prior Motorcycle Insurance Carrier:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Prior Policy Term Expiration Date:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Association Name (optional)</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>


    <h4 class="card-title">Boat Part 3</h4>
    <p class="card-description">Boat </p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hull ID Number</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Year</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Make</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Model</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hull length</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hull Material</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Number of Motors:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="number_of_motors">
                    <option value="1">1</option>
                    <option value="2">2</option>
                </select>
            </div>
        </div>
    </div>
        
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Horsepower</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Propulsion Type:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="propulsion_type">
                    <option value="Outboard">Outboard</option>
                    <option value="Inboard/Outboard (Stern Drive)">Inboard/Outboard (Stern Drive)</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Does the Boat/PWC have an exposed engine?</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Engine outdoor modified to enhance performance</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Maximum Speed</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Would you like to insure your trailer</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Watercraft market value (including trailer if selected above)</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Vehicle Purchase Year</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Original Owner</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Storage Mooring Zip Code</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Boat/PWC kept at residence in season</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Select location at your place of residence?</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">parking lot</option>
                    <option value="No">lift</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Where is Boat/PWC kept during boating season?</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">parking lot</option>
                    <option value="No">lift</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Boat/PWC Use</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">Pleasure Use Exclusively</option>
                    <option value="No">Racing Speed Contests (Sail Only)</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Multi Owner</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">yes</option>
                    <option value="No">yes</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Watercraft market value (including trailer if selected above):*</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fuel and Oil Spill</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">yes</option>
                    <option value="No">yes</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured Boater</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">30/60</option>
                    <option value="No">50/100</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Physical Damage</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">None Liability Only</option>
                    <option value="No">Actual Cash Value</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Comprehensive Deductible </label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">100</option>
                    <option value="No">250</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collision Deductibles  </label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">100</option>
                    <option value="No">250</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Roadside/Trip Interruption:* </label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">yes</option>
                    <option value="No">no</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Propulsion Plus</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">yes</option>
                    <option value="No">no</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Sign and Glide</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">yes</option>
                    <option value="No">no</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Coastal Navigation </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Hurricane Haul out</label>
            <div class="col-sm-9">
                <select class="form-control" required name="exposed_engine">
                    <option value="Yes">yes</option>
                    <option value="No">no</option>
                </select>
            </div>
        </div>
    </div>


    <h4 class="card-title">Add Lien holder + Part 3</h4>
    <p class="card-description">Lienholders Boat </p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company Name </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Name </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">ZIP Code </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Copy Lienholder to Additional Interest:</label>
            <div class="col-sm-9">
                <input type="checkbox" name="copy_to_additional_interest" />
            </div>
        </div>
    </div>

    <h4 class="card-title">Add Additional Interest + Part 3</h4>
    <p class="card-description">Lienholders Boat </p>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company Name </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Name </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">State </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">ZIP Code </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="company_name" required />
            </div>
        </div>
    </div>

    <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Add More Boats</button>
    </div>


    <h1> Boat Details</h1>
    


</div>


</form>
</div>
</div>

@endsection

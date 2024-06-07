@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">PART 4</h4>
        <p class="card-description">Auto Details</p>

    <div class="row" id="AutoDetails">
        <div class="col-md-6">
            <!-- Insured/Spouse has vehicle liability insurance for past 6 months with no more than 31 days lapse Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Insured/Spouse has vehicle liability insurance for past 6 months with no more than 31 days lapse*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="vehicle_liability_insurance" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Prior Auto Insurance Carrier Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Prior Auto Insurance Carrier*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="prior_insurance_carrier" required>
                        <option value="" disabled selected>Select</option>
                        <!-- Add options for prior insurance carriers -->
                        <option value="geico">Geico</option>
                        <option value="progressive">Progressive</option>
                        <option value="state_farm">State Farm</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Bodily Injury Limits Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">What were the Bodily Injury Limits on your most recent policy?*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="bodily_injury_limits" required>
                        <option value="" disabled selected>Select</option>
                        <!-- Add options for bodily injury limits -->
                        <option value="25000/50000">$25,000/$50,000</option>
                        <option value="50000/100000">$50,000/$100,000</option>
                        <option value="100000/300000">$100,000/$300,000</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Number of Years with Most Recent Auto Insurance Carrier Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Number of years with your most recent auto insurance carrier?*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="years_with_insurance_carrier" required>
                        <option value="" disabled selected>Select</option>
                        <!-- Add options for number of years -->
                        <option value="1">1 Year</option>
                        <option value="2">2 Years</option>
                        <option value="3">3 Years</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Included All Drivers Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Have you included all drivers required to be listed within the driver section of the quote?*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="included_all_drivers" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Number of Injury Claims (PIP) Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">How many Injury Claims (PIP) were made within the last 5 years on insurance policies where any of the drivers listed on this quote were insured?*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="injury_claims_pip" required>
                        <option value="" disabled selected>Select</option>
                        <!-- Add options for number of claims -->
                        <option value="0">0</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
            </div>
        </div>
        


    </div>
    {{-- AutoDetails div end --}}

    <div class="row" id="OtherQuestions">
        <p class="card-description">Other Questions</p>

        <div class="col-md-6">
            <!-- Apply Properties and accept documents and bills delivered through email? Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Apply Properties and accept documents and bills delivered through email?*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="apply_properties" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Total number of residents living in the home Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Total number of residents living in the home including listed drivers, excluded drivers, children, and roommates.*</label>
                <div class="col-sm-6">
                    <input type="number" class="form-control" name="total_residents" required />
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Primary Residency Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Primary Residency*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="primary_residency" required>
                        <option value="" disabled selected>Select</option>
                        <option value="own_home">Own Home</option>
                        <option value="rent_home">Rent Home</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Renters liability limit on the Insured's most recent policy Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">What is the Renters liability limit on the Insured's most recent policy?*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="renters_liability_limit" required>
                        <option value="" disabled selected>Select</option>
                        <!-- Add options for liability limits -->
                        <option value="25000">25,000</option>
                        <option value="50000">50,000</option>
                        <option value="100000">100,000</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Multi Policy Discount Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Multi Policy Discount</label>
                <div class="col-sm-6">
                    <select class="form-control" name="multi_policy_discount">
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <!-- Multi Policy Discount Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">additional Progressive prodcts</label>
                <div class="col-sm-6">
                    <select class="form-control" name="additionalProgressiveprodcts">
                        <option value="" disabled selected>Select</option>
                        <option value="Renters">Renters</option>
                        <option value="Motorcycle">Motorcycle</option>
                        <option value="More">More</option>

                    </select>
                </div>
            </div>
        </div>
        
       
        

    </div>
    {{-- OtherQuestions div end --}}

    <div class="row" id="vehicleAdditional">
        <p class="card-description">Vehicles</p>

        <div class="col-md-6">
            <!-- Bodily Injury & Property Damage Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Bodily Injury & Property Damage*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="bodily_injury_property_damage" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Uninsured/Underinsured Motorist Bodily Injury Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Uninsured/Underinsured Motorist Bodily Injury*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="uninsured_motorist_bodily_injury" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Uninsured/Underinsured Property Damage Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Uninsured/Underinsured Property Damage*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="uninsured_property_damage" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Medical Payment Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Medical Payment*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="medical_payment" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Personal Injury Protection Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Personal Injury Protection*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="personal_injury_protection" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Comprehensive Deduction Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Comprehensive Deduction*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="comprehensive_deduction" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Collision Deductible Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Collision Deductible*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="collision_deductible" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Rental Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Rental*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="rental" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Roadside/Trip Interruption Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Roadside/Trip Interruption*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="roadside_interruption" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Custom Part & Equipment Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Custom Part & Equipment*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="custom_part_equipment" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Payoff Field -->
            <div class="form-group row">
                <label class="col-sm-6 col-form-label">Payoff*</label>
                <div class="col-sm-6">
                    <select class="form-control" name="payoff" required>
                        <option value="" disabled selected>Select</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
        </div>
        

    </div>
    {{-- vehicleAdditional div end --}}

<br>
<div class="col-12 grid-margin">
   <button type="submit" class="btn btn-primary mr-2" >Next Step </button> 

</div>

</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

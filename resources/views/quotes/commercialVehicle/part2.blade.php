<div class="formbold-main-wrapper">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="formbold-form-wrapper">
        <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">

      <form action="{{ url('Quote/Commercial/Vehicle/3') }}" method="GET">
        @csrf


        <br>
        <h2>Part 2 COMMERCIAL AUTO </h2>
        <br>
   

        {{-- vehicle info --}}
        <!-- Vehicle Information Section -->
        <div class="formbold-mb-3" id="vehicleInfoSection" style="display: block;">
            <h3>Vehicle Info</h3> <br>

            <div class="formbold-mb-3">
                <label for="chooseVehicleType" class="formbold-form-label">Choose Vehicle Type</label>
                <select class="formbold-form-input" name="chooseVehicleType" id="chooseVehicleType">
                    <option value="Agriculture Truck">Agriculture Truck</option>
                    <option value="Boom Truck">Boom Truck</option>
                    <option value="Box Truck">Box Truck</option>
                    <option value="Bucket Truck">Bucket Truck</option>
                    <option value="Bus">Bus</option>
                    <option value="Car-luxury">Car - Luxury</option>
                    <option value="Car Passenger">Car Passenger</option>
                    <option value="Car Sports">Car Sports</option>
                    <option value="Car Carrier Roll Back">Car Carrier Roll Back</option>
                    <option value="Cargo Van">Cargo Van</option>
                    <option value="Catering Lunch Van">Catering Lunch Van</option>
                    <option value="Cement Mixer">Cement Mixer</option>
                    <option value="Delivery/Stop Van">Delivery/Stop Van</option>
                    <option value="Dump Truck">Dump Truck</option>
                    <option value="Garbage Truck (Roll - on)">Garbage Truck (Roll - on)</option>
                    <option value="Hearse">Hearse</option>
                    <option value="Ice Cream Truck">Ice Cream Truck</option>
                    <option value="Limousine">Limousine</option>
                    <option value="Luxury SUV">Luxury SUV</option>
                    <option value="Military Vehicle">Military Vehicle</option>
                    <option value="Mini Van">Mini Van</option>
                    <option value="Motor Home">Motor Home</option>
                    <option value="Passenger Van">Passenger Van</option>
                    <option value="Pickup Truck">Pickup Truck</option>
                    <option value="Pump Truck Cement">Pump Truck Cement</option>
                    <option value="Sport Utility Vehicle">Sport Utility Vehicle</option>
                    <option value="Stake Body Truck">Stake Body Truck</option>
                    <option value="Street Sweeper">Street Sweeper</option>
                    <option value="Tank Truck">Tank Truck</option>
                    <option value="Tow Truck/ Wrecker">Tow Truck/ Wrecker</option>
                    <option value="Truck Tractor">Truck Tractor</option>
                </select>
            </div>

            <div class="formbold-mb-3">
                <div>
                    <label for="vinNumber" class="formbold-form-label">VIN Number</label>
                    <input
                        type="text"
                        name="vinNumber"
                        id="vinNumber"
                        placeholder="VIN Number"
                        class="formbold-form-input"
                    />
                </div>
                
            </div>

            <div class="formbold-input-flex">
                

                <div>
                    <label for="year" class="formbold-form-label">Year</label>
                    <input
                        type="text"
                        name="year"
                        id="year"
                        placeholder="Year"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="make" class="formbold-form-label">Make</label>
                    <input
                        type="text"
                        name="make"
                        id="make"
                        placeholder="Make"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="model" class="formbold-form-label">Model</label>
                    <input
                        type="text"
                        name="model"
                        id="model"
                        placeholder="Model"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="bodyStyle" class="formbold-form-label">Body Style</label>
                    <input
                        type="text"
                        name="bodyStyle"
                        id="bodyStyle"
                        placeholder="Body Style"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="garagingZipCode" class="formbold-form-label">Garaging Zip Code</label>
                    <input
                        type="text"
                        name="garagingZipCode"
                        id="garagingZipCode"
                        placeholder="Garaging Zip Code"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <label for="farthestDistance" class="formbold-form-label">Farthest one-way distance this vehicle typically travels (90% or more of the time)</label>
                <input
                    type="text"
                    name="farthestDistance"
                    id="farthestDistance"
                    placeholder="Farthest Distance"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="loanLease" class="formbold-form-label">Is there a loan/Lease on this Vehicle (Yes-Loan, Yes Lease, No)</label>
                <select class="formbold-form-input" name="loanLease" id="loanLease">
                    <option value="Yes-Loan">Yes-Loan</option>
                    <option value="Yes Lease">Yes Lease</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>

        {{-- vehicle end --}}

        {{-- company  --}}
        <div class="formbold-mb-3" id="LeanSection" style="display: block;">
            <h2>Company Information</h2>
        
            <div class="formbold-mb-3">
                <label for="companyName" class="formbold-form-label"> Company Name </label>
                <input
                    type="text"
                    name="companyName"
                    id="companyName"
                    placeholder="Company Name"
                    class="formbold-form-input"
                />
            </div>
        
            <div class="formbold-mb-3">
                <div>
                    <label for="addressLine1" class="formbold-form-label"> Address Line 1 </label>
                    <input
                        type="text"
                        name="addressLine1"
                        id="addressLine1"
                        placeholder="Address Line 1"
                        class="formbold-form-input"
                    />
                </div>
            </div>
        
            <div class="formbold-mb-3">
                <div>
                    <label for="addressLine2" class="formbold-form-label"> Address Line 2 </label>
                    <input
                        type="text"
                        name="addressLine2"
                        id="addressLine2"
                        placeholder="Address Line 2"
                        class="formbold-form-input"
                    />
                </div>
            </div>
        
            <div class="formbold-input-flex">
                <div>
                    <label for="name" class="formbold-form-label"> Name </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Name"
                        class="formbold-form-input"
                    />
                </div>
        
                <div>
                    <label for="city" class="formbold-form-label"> City </label>
                    <input
                        type="text"
                        name="city"
                        id="city"
                        placeholder="City"
                        class="formbold-form-input"
                    />
                </div>
            </div>
        
            <div class="formbold-input-flex">
                <div>
                    <label for="state" class="formbold-form-label"> State </label>
                    <input
                        type="text"
                        name="state"
                        id="state"
                        placeholder="State"
                        class="formbold-form-input"
                    />
                </div>
        
                <div>
                    <label for="zipCode" class="formbold-form-label"> Zip Code </label>
                    <input
                        type="text"
                        name="zipCode"
                        id="zipCode"
                        placeholder="Zip Code"
                        class="formbold-form-input"
                    />
                </div>
            </div>
        
            <div class="formbold-mb-3">
                <label for="copyToAdditionalInterest" class="formbold-form-label"> Copy lien holder to Additional Interest (Yes/No) </label>
                <select class="formbold-form-input" name="copyToAdditionalInterest" id="copyToAdditionalInterest">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div class="formbold-mb-3">
                <label for="companyName" class="formbold-form-label">Additional Interest </label>
                <input
                    type="number"
                    name="AdditionalInterest"
                    id="AdditionalInterest"
                    placeholder="Additional Interest "
                    class="formbold-form-input"
                />
            </div>
        
        </div>
        
        {{-- company end  --}}

        {{-- vehicle tonn --}}
        <!-- Vehicle Tonnage Section -->
        <div class="formbold-mb-3" id="vehicleTonnageSection" style="display: block;">
            <h2>Vehicle Tonnage Information</h2>

            {{-- row --}}
            <div class="row">
                <div class="form-group row formbold-mb-3">
                    <label for="vehicleTonnage" class="col-sm-3 col-form-label formbold-form-label">Vehicle Tonnage</label>
                    <div class="col-sm-9">
                        <input type="text" name="vehicleTonnage" id="vehicleTonnage" class="form-control formbold-form-input">
                    </div>
                </div>
                
                <div class="form-group row formbold-mb-3">
                    <label for="grossVehicleWeight" class="col-sm-3 col-form-label formbold-form-label">Gross Vehicle Weight</label>
                    <div class="col-sm-9">
                        <input type="text" name="grossVehicleWeight" id="grossVehicleWeight" class="form-control formbold-form-input">
                    </div>
                </div>
                
                <div class="form-group row formbold-mb-3">
                    <label for="drivingWheelsTonnage" class="col-sm-3 col-form-label formbold-form-label">Driving Wheels (Vehicle Tonnage)</label>
                    <div class="col-sm-9">
                        <input type="text" name="drivingWheelsTonnage" id="drivingWheelsTonnage" class="form-control formbold-form-input">
                    </div>
                </div>
                
                <div class="form-group row formbold-mb-3">
                    <label for="drivingWheels" class="col-sm-3 col-form-label formbold-form-label">Driving Wheels</label>
                    <div class="col-sm-9">
                        <input type="text" name="drivingWheels" id="drivingWheels" class="form-control formbold-form-input">
                    </div>
                </div>
                
            </div>
            {{-- row end --}}
            
            <div class="formbold-mb-3">
                <label for="trailerHitchType" class="formbold-form-label"> Trailer Hitch Type </label>
                <select class="formbold-form-input" name="trailerHitchType" id="trailerHitchType">
                    <option value="None">None</option>
                    <option value="Fifth Wheel">Fifth Wheel</option>
                    <option value="Tow Boom">Tow Boom</option>
                    <option value="Ball at Bumper">Ball at Bumper</option>
                    <option value="Ball in Bed">Ball in Bed</option>
                    <option value="Gooseneck">Gooseneck</option>
                </select>
            </div>

            <div class="formbold-mb-3">
                <label for="equipmentValue" class="formbold-form-label"> Value of Permanently Attached Equipment </label>
                <input
                    type="text"
                    name="equipmentValue"
                    id="equipmentValue"
                    placeholder="Equipment Value"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="vehicleWorthToday" class="formbold-form-label"> If Sold Today, Vehicle Worth (Excluding Equipment) </label>
                <input
                    type="text"
                    name="vehicleWorthToday"
                    id="vehicleWorthToday"
                    placeholder="Vehicle Worth Today"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="totalStatedAmount" class="formbold-form-label"> Total Stated Amount (Including Equipment) </label>
                <input
                    type="text"
                    name="totalStatedAmount"
                    id="totalStatedAmount"
                    placeholder="Total Stated Amount"
                    class="formbold-form-input"
                />
            </div>
        </div>

        {{-- vehicle tonn end --}}
        <br> <button type="button" id="AddMoreVehicle"> Add a new Vehicle </button>
        <p>not work</p>
 
  
        <button class="formbold-btn">Part 3</button>
      </form>
    </div>
  </div>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Inter', sans-serif;
    }
    .formbold-mb-3 {
      margin-bottom: 15px;
    }
  
    .formbold-main-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px;
    }
  
    .formbold-form-wrapper {
      margin: 0 auto;
      max-width: 570px;
      width: 100%;
      background: white;
      padding: 40px;
    }
  
    .formbold-img {
      display: block;
      margin: 0 auto 45px;
    }
  
    .formbold-input-wrapp > div {
      display: flex;
      gap: 20px;
    }
  
    .formbold-input-flex {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
    }
    .formbold-input-flex > div {
      width: 50%;
    }
    .formbold-form-input {
      width: 100%;
      padding: 13px 22px;
      border-radius: 5px;
      border: 1px solid #dde3ec;
      background: #ffffff;
      font-weight: 500;
      font-size: 16px;
      color: #536387;
      outline: none;
      resize: none;
    }
    .formbold-form-input::placeholder,
    select.formbold-form-input,
    .formbold-form-input[type='date']::-webkit-datetime-edit-text,
    .formbold-form-input[type='date']::-webkit-datetime-edit-month-field,
    .formbold-form-input[type='date']::-webkit-datetime-edit-day-field,
    .formbold-form-input[type='date']::-webkit-datetime-edit-year-field {
      color: rgba(83, 99, 135, 0.5);
    }
  
    .formbold-form-input:focus {
      border-color: #6a64f1;
      box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
    }
    .formbold-form-label {
      color: #07074D;
      font-weight: 500;
      font-size: 14px;
      line-height: 24px;
      display: block;
      margin-bottom: 10px;
    }
  
    .formbold-form-file-flex {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .formbold-form-file-flex .formbold-form-label {
      margin-bottom: 0;
    }
    .formbold-form-file {
      font-size: 14px;
      line-height: 24px;
      color: #536387;
    }
    .formbold-form-file::-webkit-file-upload-button {
      display: none;
    }
    .formbold-form-file:before {
      content: 'Upload file';
      display: inline-block;
      background: #EEEEEE;
      border: 0.5px solid #FBFBFB;
      box-shadow: inset 0px 0px 2px rgba(0, 0, 0, 0.25);
      border-radius: 3px;
      padding: 3px 12px;
      outline: none;
      white-space: nowrap;
      -webkit-user-select: none;
      cursor: pointer;
      color: #637381;
      font-weight: 500;
      font-size: 12px;
      line-height: 16px;
      margin-right: 10px;
    }
  
    .formbold-btn {
      text-align: center;
      width: 100%;
      font-size: 16px;
      border-radius: 5px;
      padding: 14px 25px;
      border: none;
      font-weight: 500;
      background-color: #6a64f1;
      color: white;
      cursor: pointer;
      margin-top: 25px;
    }
    .formbold-btn:hover {
      box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
    }
  
    .formbold-w-45 {
      width: 45%;
    }
  </style>
<div class="formbold-main-wrapper">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="formbold-form-wrapper">
        <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">

      <form action="{{ url('Quote/Boat/4') }}" method="GET">
        @csrf

        <br>
        <h2>Part 2 </h2>
        <br>
 
            <!-- Boat Information Section -->
        <div class="formbold-mb-3" id="boatInfoSection" style="display: block;">
            <h3>Boat Info</h3> <br>

            <div class="formbold-input-flex">
                <div>
                    <label for="vehicleTypeBoat" class="formbold-form-label"> Vehicle Type </label>
                    <input
                        type="text"
                        name="vehicleTypeBoat"
                        id="vehicleTypeBoat"
                        placeholder="Vehicle Type"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="hullIDNumber" class="formbold-form-label"> Hull ID Number </label>
                    <input
                        type="text"
                        name="hullIDNumber"
                        id="hullIDNumber"
                        placeholder="Hull ID Number"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="yearBoat" class="formbold-form-label"> Year </label>
                    <input
                        type="text"
                        name="yearBoat"
                        id="yearBoat"
                        placeholder="Year"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="makeBoat" class="formbold-form-label"> Make </label>
                    <input
                        type="text"
                        name="makeBoat"
                        id="makeBoat"
                        placeholder="Make"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="modelBoat" class="formbold-form-label"> Model </label>
                    <input
                        type="text"
                        name="modelBoat"
                        id="modelBoat"
                        placeholder="Model"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="bodyStyleBoat" class="formbold-form-label"> Body Style </label>
                    <input
                        type="text"
                        name="bodyStyleBoat"
                        id="bodyStyleBoat"
                        placeholder="Body Style"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <!-- Additional Boat Information -->
            <div class="formbold-mb-3">
                <label for="storageMooringZipCode" class="formbold-form-label"> Storage Mooring Zip Code </label>
                <input
                    type="text"
                    name="storageMooringZipCode"
                    id="storageMooringZipCode"
                    placeholder="Storage Mooring Zip Code"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="vehiclePurchaseYear" class="formbold-form-label"> Vehicle Purchase Year </label>
                    <input
                        type="text"
                        name="vehiclePurchaseYear"
                        id="vehiclePurchaseYear"
                        placeholder="Vehicle Purchase Year"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="hullLength" class="formbold-form-label"> Hull Length </label>
                    <input
                        type="text"
                        name="hullLength"
                        id="hullLength"
                        placeholder="Hull Length"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="hullMaterial" class="formbold-form-label"> Hull Material </label>
                    <input
                        type="text"
                        name="hullMaterial"
                        id="hullMaterial"
                        placeholder="Hull Material"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="numberOfMotors" class="formbold-form-label"> Number of Motors </label>
                    <input
                        type="text"
                        name="numberOfMotors"
                        id="numberOfMotors"
                        placeholder="Number of Motors"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="totalHorsepower" class="formbold-form-label"> Total Horsepower </label>
                    <input
                        type="text"
                        name="totalHorsepower"
                        id="totalHorsepower"
                        placeholder="Total Horsepower"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="propulsionType" class="formbold-form-label"> Propulsion Type </label>
                    <input
                        type="text"
                        name="propulsionType"
                        id="propulsionType"
                        placeholder="Propulsion Type"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="exposedEngine" class="formbold-form-label"> Does the Boat/PWC have an exposed engine? </label>
                    <select class="formbold-form-input" name="exposedEngine" id="exposedEngine">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div>
                    <label for="outdoorModified" class="formbold-form-label"> Engine outdoor modified to enhance performance? </label>
                    <select class="formbold-form-input" name="outdoorModified" id="outdoorModified">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

            <!-- Additional Boat Information (Continued) -->
            <div class="formbold-mb-3">
                <label for="maximumSpeed" class="formbold-form-label"> Maximum Speed </label>
                <input
                    type="text"
                    name="maximumSpeed"
                    id="maximumSpeed"
                    placeholder="Maximum Speed"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label class="formbold-form-label"> Would you like to insure your trailer? </label>
                <select class="formbold-form-input" name="insureTrailer" id="insureTrailer">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="watercraftMarketValue" class="formbold-form-label"> Watercraft Market Value (including trailer if selected above) </label>
                    <input
                        type="text"
                        name="watercraftMarketValue"
                        id="watercraftMarketValue"
                        placeholder="Watercraft Market Value"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="useType" class="formbold-form-label"> Boat/PWC Use </label>
                    <select class="formbold-form-input" name="useType" id="useType">
                        <option value="pleasure">Pleasure Use Exclusively</option>
                        <option value="racing">Racing/Speed Contress - Sail Only</option>
                        <option value="business">Business/Commercial Use (unacceptable)</option>
                        <option value="rented">Rented or Leased to Other (unacceptable)</option>
                        <option value="liveAboard">Live-Aboard/Primary Residence (unacceptable)</option>
                    </select>
                </div>
            </div>

            <div class="formbold-mb-3">
                <label for="originalOwner" class="formbold-form-label"> Original Owner </label>
                <select class="formbold-form-input" name="originalOwner" id="originalOwner">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div class="formbold-mb-3">
                <label for="residenceInSeason" class="formbold-form-label"> Boat/PWC kept at residence in season </label>
                <select class="formbold-form-input" name="residenceInSeason" id="residenceInSeason">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div class="formbold-mb-3">
                <label for="residenceLocation" class="formbold-form-label"> Select location at your place of residence? </label>
                <input
                    type="text"
                    name="residenceLocation"
                    id="residenceLocation"
                    placeholder="Residence Location"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="seasonLocation" class="formbold-form-label"> Where is Boat/PWC kept during boating season? </label>
                <input
                    type="text"
                    name="seasonLocation"
                    id="seasonLocation"
                    placeholder="Season Location"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="boatPWCUse" class="formbold-form-label"> Boat/PWC Use </label>
                <select class="formbold-form-input" name="boatPWCUse" id="boatPWCUse">
                    <option value="singleOwner">Single Owner</option>
                    <option value="multiOwner">Multi Owner</option>
                </select>
            </div>



        </div>
        <!-- Boat Information Section end -->

  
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
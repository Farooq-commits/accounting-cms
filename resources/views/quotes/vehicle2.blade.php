<div class="formbold-main-wrapper">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="formbold-form-wrapper">
       <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">
       <br>
       <h1>Vehicle Quote Form    </h1>
        <br>
        <h3>PART 1 - INSURED INFORMATION        </h3> <br>

      <form action="{{ url('Quote') }}" method="POST">
        @csrf

    

 

            {{-- New Section --}}
            <h4>Principal Named Insured            </h4> <br>
            <div class="formbold-input-flex">
                <div>
                    <label for="firstname" class="formbold-form-label"> First Name </label>
                    <input
                        type="text"
                        name="firstname"
                        id="firstname"
                        placeholder="Your first name"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="middleInitial" class="formbold-form-label"> Middle Initial </label>
                    <input
                        type="text"
                        name="middleInitial"
                        id="middleInitial"
                        placeholder="Your middle initial"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="lastname" class="formbold-form-label"> Last Name </label>
                    <input
                        type="text"
                        name="lastname"
                        id="lastname"
                        placeholder="Your last name"
                        class="formbold-form-input"
                    />
                </div>

             

            </div>

            <div class="formbold-input-flex">

                <div>
                    <label for="suffix" class="formbold-form-label"> Suffix </label>
                    <input
                        type="text"
                        name="suffix"
                        id="suffix"
                        placeholder="Your suffix"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label class="formbold-form-label"> Marital Status </label>
                    <select class="formbold-form-input" name="maritalStatus" id="maritalStatus">
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="divorced">Divorced</option>
                        <option value="widowed">Widowed</option>
                    </select>
                </div>

            </div>


            <div class="formbold-input-flex">
                <div>
                    <label for="dateOfBirth" class="formbold-form-label"> Date of Birth </label>
                    <input
                        type="date"
                        name="dateOfBirth"
                        id="dateOfBirth"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label class="formbold-form-label"> Gender </label>
                    <select class="formbold-form-input" name="gender" id="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="others">Others</option>
                    </select>
                </div>

              
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="email" class="formbold-form-label"> Email </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="example@email.com"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="phone" class="formbold-form-label"> Phone </label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        placeholder="Your phone number"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <label for="homeAddress" class="formbold-form-label"> Home Address </label>
                <input
                    type="text"
                    name="homeAddress"
                    id="homeAddress"
                    placeholder="Your home address"
                    class="formbold-form-input formbold-mb-3"
                />
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="city" class="formbold-form-label"> City </label>
                    <input
                        type="text"
                        name="city"
                        id="city"
                        placeholder="Your city"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="state" class="formbold-form-label"> State </label>
                    <input
                        type="text"
                        name="state"
                        id="state"
                        placeholder="Your state"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="zipCode" class="formbold-form-label"> Zip Code </label>
                    <input
                        type="text"
                        name="zipCode"
                        id="zipCode"
                        placeholder="Your zip code"
                        class="formbold-form-input"
                    />
                </div>
            </div>
            {{-- End Section --}}


        {{-- mailing section --}}

        <!-- Add a question about mailing address -->
            <div class="formbold-mb-3">
                <label class="formbold-form-label">Is Mailing Address the same as Home Address?</label>
                <select class="formbold-form-input" name="mailingSameAsHome" id="mailingSameAsHome">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <!-- If mailing address is not the same, include fields for Mailing Address, City, State, and Zip Code -->
            <div id="mailingAddressFields" style="display: none;">
                <h4>Mailing Address</h4> <br>

                <div class="formbold-mb-3">
                    <label for="mailingAddress" class="formbold-form-label"> Mailing Address </label>
                    <input
                        type="text"
                        name="mailingAddress"
                        id="mailingAddress"
                        placeholder="Your mailing address"
                        class="formbold-form-input formbold-mb-3"
                    />
                </div>

                <div class="formbold-input-flex">
                    <div>
                        <label for="mailingCity" class="formbold-form-label"> City </label>
                        <input
                            type="text"
                            name="mailingCity"
                            id="mailingCity"
                            placeholder="Your mailing city"
                            class="formbold-form-input"
                        />
                    </div>

                    <div>
                        <label for="mailingState" class="formbold-form-label"> State </label>
                        <input
                            type="text"
                            name="mailingState"
                            id="mailingState"
                            placeholder="Your mailing state"
                            class="formbold-form-input"
                        />
                    </div>

                    <div>
                        <label for="mailingZipCode" class="formbold-form-label"> Zip Code </label>
                        <input
                            type="text"
                            name="mailingZipCode"
                            id="mailingZipCode"
                            placeholder="Your mailing zip code"
                            class="formbold-form-input"
                        />
                    </div>
                </div>
            </div>

        {{-- mailing end --}}

        {{-- has insured --}}

        <!-- Add a question about the insured's recent move -->
        <div class="formbold-mb-3">
            <label class="formbold-form-label">Has the Insured moved in the last 2 months?</label>
            <select class="formbold-form-input" name="recentMove" id="recentMove">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>

        <!-- If the insured has not moved, include fields for Prior Mailing Address, Prior City, Prior State, and Prior Zip Code -->
        <div id="priorMailingAddressFields" style="display: none;">
            <h4>Insured </h4> <br>

            <div class="formbold-mb-3">
                <label for="priorMailingAddress" class="formbold-form-label"> Prior Mailing Address </label>
                <input
                    type="text"
                    name="priorMailingAddress"
                    id="priorMailingAddress"
                    placeholder="Your prior mailing address"
                    class="formbold-form-input formbold-mb-3"
                />
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="priorCity" class="formbold-form-label"> Prior City </label>
                    <input
                        type="text"
                        name="priorCity"
                        id="priorCity"
                        placeholder="Your prior city"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="priorState" class="formbold-form-label"> Prior State </label>
                    <input
                        type="text"
                        name="priorState"
                        id="priorState"
                        placeholder="Your prior state"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="priorZipCode" class="formbold-form-label"> Prior Zip Code </label>
                    <input
                        type="text"
                        name="priorZipCode"
                        id="priorZipCode"
                        placeholder="Your prior zip code"
                        class="formbold-form-input"
                    />
                </div>
            </div>
        </div>


        {{-- has insured end --}}


        {{-- commercial  --}}



        <!-- If the user selects Commercial, display additional questions -->
        <div id="commercialQuestions" style="display: none;">
            <!-- Additional questions for Commercial -->
            <div class="formbold-input-flex">
               

                <div>
                    <label for="dba" class="formbold-form-label"> DBA (if applies) </label>
                    <input
                        type="text"
                        name="dba"
                        id="dba"
                        placeholder="DBA"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="businessName" class="formbold-form-label"> Business Name (if applies) </label>
                    <input
                        type="text"
                        name="businessName"
                        id="businessName"
                        placeholder="Business name"
                        class="formbold-form-input"
                    />
                </div>


               
            </div>

            <div class="formbold-mb-3">

                <div>
                    <label for="businessStructure" class="formbold-form-label"> How is the Customer's business structured </label>
                    <select class="formbold-form-input" name="businessStructure" id="businessStructure">
                        <option value="Individual/Sole Proprietor">Individual/Sole Proprietor</option>
                        <option value="Partnership">Partnership</option>
                        <option value="Corporation">Corporation</option>
                        <option value="LLC/ Non-Profit">LLC/ Non-Profit</option>
                    </select>
                </div>

            </div>

            <div class="formbold-mb-3">
                <label for="usdotNumber" class="formbold-form-label"> Does the customer have a USDOT Number? </label>
                <select class="formbold-form-input" name="usdotNumber" id="usdotNumber">
                    <option value="yes">Yes, the customer has a USDOT Number (please enter below)</option>
                    <option selected value="no">No, the customer will not have a USDOT Number</option>
                    <option value="no"> No, but the customer will have a USDOT Number within 60 days</option>
                </select>
            </div>

            <!-- Additional questions for USDOT Number if selected -->
            <div id="usdotNumberFields" style="display: none;">
                <div class="formbold-mb-3">
                    <label for="usdot" class="formbold-form-label"> USDOT (if applies) </label>
                    <input
                        type="text"
                        name="usdot"
                        id="usdot"
                        placeholder="USDOT"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <label for="businessStreetAddress" class="formbold-form-label"> Business Street Address </label>
                <input
                    type="text"
                    name="businessStreetAddress"
                    id="businessStreetAddress"
                    placeholder="Business street address"
                    class="formbold-form-input formbold-mb-3"
                />
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="businessCity" class="formbold-form-label"> Business City </label>
                    <input
                        type="text"
                        name="businessCity"
                        id="businessCity"
                        placeholder="Business city"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="businessState" class="formbold-form-label"> Business State </label>
                    <input
                        type="text"
                        name="businessState"
                        id="businessState"
                        placeholder="Business state"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="businessZipCode" class="formbold-form-label"> Business Zip Code </label>
                    <input
                        type="text"
                        name="businessZipCode"
                        id="businessZipCode"
                        placeholder="Business zip code"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <label for="businessEmailAddress" class="formbold-form-label"> Business Email Address </label>
                <input
                    type="email"
                    name="businessEmailAddress"
                    id="businessEmailAddress"
                    placeholder="example@business.com"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="businessPhone" class="formbold-form-label"> Business Phone </label>
                <input
                    type="text"
                    name="businessPhone"
                    id="businessPhone"
                    placeholder="Business phone"
                    class="formbold-form-input"
                />
            </div>
        </div>

        {{-- commercial end --}}


  
  
        <button type="submit" class="formbold-btn">Part 2</button>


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

<script>
    // Add JavaScript to show/hide mailing address fields based on user selection
    document.getElementById('mailingSameAsHome').addEventListener('change', function() {
        var mailingAddressFields = document.getElementById('mailingAddressFields');
        mailingAddressFields.style.display = this.value === 'yes' ? 'none' : 'block';
    });
      // Add JavaScript to show/hide prior mailing address fields based on user selection
      document.getElementById('recentMove').addEventListener('change', function() {
        var priorMailingAddressFields = document.getElementById('priorMailingAddressFields');
        priorMailingAddressFields.style.display = this.value === 'yes' ? 'none' : 'block';
    });


        // Add JavaScript to show/hide commercial questions based on user selection
        document.getElementById('individualOrCommercial').addEventListener('change', function() {
        var commercialQuestions = document.getElementById('commercialQuestions');
        commercialQuestions.style.display = this.value === 'commercial' ? 'block' : 'none';
    });

    // Add JavaScript to show/hide USDOT Number fields based on selection
    document.getElementById('usdotNumber').addEventListener('change', function() {
        var usdotNumberFields = document.getElementById('usdotNumberFields');
        usdotNumberFields.style.display = this.value === 'yes' ? 'block' : 'none';
    });


</script>
  
<div class="formbold-main-wrapper">

    <div class="formbold-form-wrapper">
        <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">

      <form action="{{ url('Quote/Vehicle/4') }}" method="GET">
        @csrf

        <br>
        <h2>Part 3 </h2>
        <br>

        <!-- Additional Insured Information -->
        <h3>Additional Insured</h3> <br>


        <div class="formbold-mb-3">
            <label for="aiFirstName" class="formbold-form-label"> First Name </label>
            <input
                type="text"
                name="aiFirstName"
                id="aiFirstName"
                placeholder="First Name"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiMiddleInitial" class="formbold-form-label"> Middle Initial </label>
            <input
                type="text"
                name="aiMiddleInitial"
                id="aiMiddleInitial"
                placeholder="Middle Initial"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiLastName" class="formbold-form-label"> Last Name </label>
            <input
                type="text"
                name="aiLastName"
                id="aiLastName"
                placeholder="Last Name"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiSuffix" class="formbold-form-label"> Suffix </label>
            <input
                type="text"
                name="aiSuffix"
                id="aiSuffix"
                placeholder="Suffix"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiMaritalStatus" class="formbold-form-label"> Marital Status </label>
            <select class="formbold-form-input" name="aiMaritalStatus" id="aiMaritalStatus">
                <option value="single">Single</option>
                <option value="married">Married</option>
                <option value="divorced">Divorced</option>
                <option value="widowed">Widowed</option>
            </select>
        </div>

        <div class="formbold-mb-3">
            <label for="aiRelationship" class="formbold-form-label"> Relationship to Principal Insured </label>
            <input
                type="text"
                name="aiRelationship"
                id="aiRelationship"
                placeholder="Relationship to Principal Insured"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiDateOfBirth" class="formbold-form-label"> Date of Birth </label>
            <input
                type="date"
                name="aiDateOfBirth"
                id="aiDateOfBirth"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiSSN" class="formbold-form-label"> Social Security Number </label>
            <input
                type="text"
                name="aiSSN"
                id="aiSSN"
                placeholder="Social Security Number"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="aiGender" class="formbold-form-label"> Gender </label>
            <select class="formbold-form-input" name="aiGender" id="aiGender">
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="formbold-mb-3">
            <label for="aiRated" class="formbold-form-label"> Rated (Yes/No) </label>
            <select class="formbold-form-input" name="aiRated" id="aiRated">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiLicenseState" class="formbold-form-label"> Driver's License State </label>
            <input
                type="text"
                name="aiLicenseState"
                id="aiLicenseState"
                placeholder="Driver's License State"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiLicenseType" class="formbold-form-label"> Driver License Type </label>
            <input
                type="text"
                name="aiLicenseType"
                id="aiLicenseType"
                placeholder="Driver License Type"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiLicenseStatus" class="formbold-form-label"> Driver License Status </label>
            <input
                type="text"
                name="aiLicenseStatus"
                id="aiLicenseStatus"
                placeholder="Driver License Status"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiLicenseNumber" class="formbold-form-label"> License Number </label>
            <input
                type="text"
                name="aiLicenseNumber"
                id="aiLicenseNumber"
                placeholder="License Number"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiSR22" class="formbold-form-label"> SR22 </label>
            <input
                type="text"
                name="aiSR22"
                id="aiSR22"
                placeholder="SR22"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiYearsLicensed" class="formbold-form-label"> Years Licensed </label>
            <input
                type="text"
                name="aiYearsLicensed"
                id="aiYearsLicensed"
                placeholder="Years Licensed"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiOccupation" class="formbold-form-label"> Occupation </label>
            <input
                type="text"
                name="aiOccupation"
                id="aiOccupation"
                placeholder="Occupation"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiDistantStudent" class="formbold-form-label"> Distant Student </label>
            <select class="formbold-form-input" name="aiDistantStudent" id="aiDistantStudent">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="formbold-mb-3">
            <label for="aiGoodStudent" class="formbold-form-label"> Good Student </label>
            <select class="formbold-form-input" name="aiGoodStudent" id="aiGoodStudent">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        

  
        <button class="formbold-btn">Part 4</button>
        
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
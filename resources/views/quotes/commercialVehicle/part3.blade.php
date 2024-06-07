<div class="formbold-main-wrapper">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="formbold-form-wrapper">
        <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">

      <form action="{{ url('Quote/Vehicle/4') }}" method="GET">
        @csrf

        {{-- part 3 --}}

        <br>
        <h2>Part 3 </h2>
        <br>
 
       <!-- Additional Driver Information Section -->
        <div class="formbold-mb-3" id="additionalDriverSection" style="display: block;">
            <h2>Additional Driver Information</h2>

            <div class="formbold-input-flex">
                <div>
                    <label for="additionalFirstName" class="formbold-form-label"> First Name </label>
                    <input
                        type="text"
                        name="additionalFirstName"
                        id="additionalFirstName"
                        placeholder="First Name"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="additionalMiddleInitial" class="formbold-form-label"> Middle Initial </label>
                    <input
                        type="text"
                        name="additionalMiddleInitial"
                        id="additionalMiddleInitial"
                        placeholder="Middle Initial"
                        class="formbold-form-input"
                    />
                </div>

              

                
            </div>

            <div class="formbold-input-flex">

                <div>
                    <label for="additionalLastName" class="formbold-form-label"> Last Name </label>
                    <input
                        type="text"
                        name="additionalLastName"
                        id="additionalLastName"
                        placeholder="Last Name"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="additionalSuffix" class="formbold-form-label"> Suffix </label>
                    <input
                        type="text"
                        name="additionalSuffix"
                        id="additionalSuffix"
                        placeholder="Suffix"
                        class="formbold-form-input"
                    />
                </div>

            </div>

            <!-- Additional Driver Information Section (contd.) -->

            <div class="formbold-mb-3">
                <label for="additionalDateOfBirth" class="formbold-form-label"> Date of Birth </label>
                <input
                    type="text"
                    name="additionalDateOfBirth"
                    id="additionalDateOfBirth"
                    placeholder="Date of Birth"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="additionalSSN" class="formbold-form-label"> Social Security Number </label>
                <input
                    type="text"
                    name="additionalSSN"
                    id="additionalSSN"
                    placeholder="Social Security Number"
                    class="formbold-form-input"
                />
            </div>

            {{-- <div class="formbold-mb-3">
                <label for="additionalGender" class="formbold-form-label"> Gender </label>
                <input
                    type="text"
                    name="additionalGender"
                    id="additionalGender"
                    placeholder="Gender"
                    class="formbold-form-input"
                />
            </div> --}}

            <div class="formbold-mb-3">
                <label for="additionalEducation" class="formbold-form-label"> Highest Level of Education </label>
                <input
                    type="text"
                    name="additionalEducation"
                    id="additionalEducation"
                    placeholder="Highest Level of Education"
                    class="formbold-form-input"
                />
            </div>

            {{-- <div class="formbold-mb-3">
                <label for="additionalRated" class="formbold-form-label"> Rated (Yes/No) </label>
                <select class="formbold-form-input" name="additionalRated" id="additionalRated">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div> --}}


            <div class="formbold-input-flex">
                <!-- Add Date of Birth, Gender, Marital Status, Email, Phone fields here -->
            </div>

            <div class="formbold-mb-3">
                <label for="additionalLicenseState" class="formbold-form-label"> Driver's License State </label>
                <input
                    type="text"
                    name="additionalLicenseState"
                    id="additionalLicenseState"
                    placeholder="License State"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="additionalLicenseType" class="formbold-form-label"> Driver License Type </label>
                <input
                    type="text"
                    name="additionalLicenseType"
                    id="additionalLicenseType"
                    placeholder="License Type"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="additionalLicenseStatus" class="formbold-form-label"> Driver License Status </label>
                <input
                    type="text"
                    name="additionalLicenseStatus"
                    id="additionalLicenseStatus"
                    placeholder="License Status"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="additionalLicenseNumber" class="formbold-form-label"> License Number </label>
                <input
                    type="text"
                    name="additionalLicenseNumber"
                    id="additionalLicenseNumber"
                    placeholder="License Number"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="additionalYearsLicensed" class="formbold-form-label"> Years Licensed </label>
                <input
                    type="text"
                    name="additionalYearsLicensed"
                    id="additionalYearsLicensed"
                    placeholder="Years Licensed"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="additionalOccupation" class="formbold-form-label"> Occupation </label>
                <input
                    type="text"
                    name="additionalOccupation"
                    id="additionalOccupation"
                    placeholder="Occupation"
                    class="formbold-form-input"
                />
            </div>


            {{-- div end --}}
        </div> 

        <div class="formbold-mb-3">
            <label for="additionalAccidentsViolations" class="formbold-form-label"> Has the driver had any accidents or violations in the past 5 years? </label>
            <select class="formbold-form-input" name="additionalAccidentsViolations" id="additionalAccidentsViolations">
                <option value="no">No</option>
                <option value="yes">Yes</option>
            </select>
        </div>
        
        <!-- Additional Driver Accident/Violation Details Section -->
        <div id="additionalAccidentViolationDetails" style="display: none;">
            <div class="formbold-mb-3">
                <label for="incidentCode1" class="formbold-form-label"> Incident Code #1 </label>
                <input
                    type="text"
                    name="incidentCode1"
                    id="incidentCode1"
                    placeholder="Incident Code #1"
                    class="formbold-form-input"
                />
            </div>
        
            <div class="formbold-mb-3">
                <label for="incidentDate1" class="formbold-form-label"> Incident Date #1 </label>
                <input
                    type="date"
                    name="incidentDate1"
                    id="incidentDate1"
                    class="formbold-form-input"
                />
            </div>

            <br> <button type="button" id="AddMoreIncident"> Add another Incident +</button>
        </div>

  
        <button class="formbold-btn">Submit</button>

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


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


<script>
    // Show/Hide Additional Driver Accident/Violation Details based on the selection
    document.getElementById('additionalAccidentsViolations').addEventListener('change', function () {
        const detailsSection = document.getElementById('additionalAccidentViolationDetails');
        if (this.value === 'yes') {
            detailsSection.style.display = 'block';
        } else {
            detailsSection.style.display = 'none';
        }
    });
    // Clone and add more incidents on button click
    document.getElementById('AddMoreIncident').addEventListener('click', function () {
        const clonedSection = document.getElementById('additionalAccidentViolationDetails').cloneNode(true);
        
        // Update names and IDs to make them dynamic
        const incidentCodeInput = clonedSection.querySelector('[name="incidentCode1"]');
        const incidentDateInput = clonedSection.querySelector('[name="incidentDate1"]');
        
        const incidentCodeNumber = document.querySelectorAll('[name^="incidentCode"]').length + 1;
        const newIncidentCodeName = `incidentCode${incidentCodeNumber}`;
        const newIncidentDateName = `incidentDate${incidentCodeNumber}`;

        incidentCodeInput.setAttribute('name', newIncidentCodeName);
        incidentCodeInput.setAttribute('id', newIncidentCodeName);
        incidentDateInput.setAttribute('name', newIncidentDateName);
        incidentDateInput.setAttribute('id', newIncidentDateName);

        document.getElementById('additionalAccidentViolationDetails').appendChild(clonedSection);
    });
</script>
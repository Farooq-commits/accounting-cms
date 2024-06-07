<div class="formbold-main-wrapper">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="formbold-form-wrapper">
        <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">

      <form action="{{ url('Quote/Motor/3') }}" method="GET">
        @csrf

        {{-- part 3 --}}

        <br>
        <h2>Part 3 </h2>
        <br>

        <div id="vehicleInfoSection">

 
        <!-- Vehicle Information Section -->
        <div class="formbold-mb-3">
            <label for="vehicleType" class="formbold-form-label"> Vehicle Type </label>
            <input
                type="text"
                name="vehicleType"
                id="vehicleType"
                placeholder="Vehicle Type"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="vin" class="formbold-form-label"> VIN </label>
            <input
                type="text"
                name="vin"
                id="vin"
                placeholder="VIN"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="year" class="formbold-form-label"> Year </label>
            <input
                type="text"
                name="year"
                id="year"
                placeholder="Year"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="make" class="formbold-form-label"> Make </label>
            <input
                type="text"
                name="make"
                id="make"
                placeholder="Make"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="model" class="formbold-form-label"> Model </label>
            <input
                type="text"
                name="model"
                id="model"
                placeholder="Model"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="garagingZipCode" class="formbold-form-label"> Garaging Zip Code </label>
            <input
                type="text"
                name="garagingZipCode"
                id="garagingZipCode"
                placeholder="Garaging Zip Code"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="vehiclePurchaseYear" class="formbold-form-label"> Vehicle Purchase Year </label>
            <input
                type="text"
                name="vehiclePurchaseYear"
                id="vehiclePurchaseYear"
                placeholder="Vehicle Purchase Year"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="primaryVehicleUse" class="formbold-form-label"> Primary Vehicle Use </label>
            <input
                type="text"
                name="primaryVehicleUse"
                id="primaryVehicleUse"
                placeholder="Primary Vehicle Use"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="registeredForOnRoadUse" class="formbold-form-label"> Is this vehicle registered for on-road use? </label>
            <select class="formbold-form-input" name="registeredForOnRoadUse" id="registeredForOnRoadUse">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>

        <div class="formbold-mb-3">
            <label for="ccSize" class="formbold-form-label"> CC Size </label>
            <input
                type="text"
                name="ccSize"
                id="ccSize"
                placeholder="CC Size"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="offRoadUse" class="formbold-form-label"> Off Road Use </label>
            <select class="formbold-form-input" name="offRoadUse" id="offRoadUse">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="formbold-mb-3">
            <label for="annualMilesRidden" class="formbold-form-label"> Annual Miles Ridden </label>
            <input
                type="text"
                name="annualMilesRidden"
                id="annualMilesRidden"
                placeholder="Annual Miles Ridden"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="modifiedFrame" class="formbold-form-label"> Modified frame turbo or nitrous kit snorkel lift kit </label>
            <input
                type="text"
                name="modifiedFrame"
                id="modifiedFrame"
                placeholder="Modified Frame"
                class="formbold-form-input"
            />
        </div>
        
        <div class="formbold-mb-3">
            <label for="originalOwner" class="formbold-form-label"> Original Owner </label>
            <select class="formbold-form-input" name="originalOwner" id="originalOwner">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="formbold-mb-3">
            <label for="antiLockBrakes" class="formbold-form-label"> Anti-lock Brakes </label>
            <select class="formbold-form-input" name="antiLockBrakes" id="antiLockBrakes">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <div class="formbold-mb-3">
            <label for="isTrike" class="formbold-form-label"> Is this vehicle a trike? </label>
            <select class="formbold-form-input" name="isTrike" id="isTrike">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <br> <button type="button" id="showLean" class="">Show Lien</button> <br> <br>

          <!-- lien -->
          <div class="formbold-mb-3" id="LeanSection" style="display: none;">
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

            <br> <button type="button" id="AddMoreLean"> Add More Lien</button>

        </div>


        {{-- lean end --}}
        </div>
        {{-- vechile div end --}}



        <br> <button type="button" id="addmoreVehicle" class="">Add More Vehicle</button> <br>

      
  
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

{{-- to show lean --}}
<script>
    $(document).ready(function () {
        // Initialize a variable to store original values
        var originalValues = {};

        // Show/hide Lean section
        $("#showLean").click(function () {
            // Toggle the visibility of the Lean section
            $("#LeanSection").toggle();

            // Clear values when hiding the Lean section
            if (!$("#LeanSection").is(":visible")) {
                // Clear values and store original values when hiding
                $("#LeanSection input").each(function () {
                    originalValues[this.id] = $(this).val();
                    $(this).val("");
                });
            } else {
                // Restore original values when showing
                $("#LeanSection input").each(function () {
                    $(this).val(originalValues[this.id]);
                });
            }
        });
    });
</script>

{{-- add more lean --}}

<script>
    $(document).ready(function () {
        var leanSectionCount = 1; // Initialize a counter for unique IDs

        $("#AddMoreLean").click(function () {
            // Clone the LeanSection
            var clonedSection = $("#LeanSection").clone();

            // Update the IDs and names of cloned inputs
            clonedSection.find("input, select").each(function () {
                var currentId = $(this).attr("id");
                var currentName = $(this).attr("name");

                // Append a unique identifier to the IDs and names
                var newId = currentId + leanSectionCount;
                var newName = currentName + leanSectionCount;

                // Set the updated IDs and names
                $(this).attr("id", newId);
                $(this).attr("name", newName);
            });

            // Increment the counter for the next clone
            leanSectionCount++;

            // Clear input values in the cloned section
            clonedSection.find("input, select").val('');
            // Remove the button with id 'leanbtn'
            clonedSection.find("#AddMoreLean").remove();

            // Append the cloned section to the form
            $("#LeanSection").after(clonedSection);

            // clonedSection.appendTo("#LeanSection"); // Replace "formID" with the actual ID of your form
        });
    });
</script>

{{-- add more vehicles  --}}

<script>
    $(document).ready(function () {
        // Counter to keep track of the cloned sections
        var counter = 1;

        // Add more vehicle section
        $("#addmoreVehicle").click(function () {
            // Display a confirmation message
            if (confirm("Do you want to add an additional vehicle?")) {
                // Clone the entire vehicleInfoSection
                var clonedSection = $("#vehicleInfoSection").clone();

                // Update IDs and Names for each input field in the cloned section
                clonedSection.find('input').each(function () {
                    var originalName = $(this).attr('name');
                    var newName = originalName + counter;
                    $(this).attr('name', newName).attr('id', newName);
                });

                // Append the cloned section after the last one
                $("#vehicleInfoSection").after(clonedSection);

                // Increment the counter for the next clone
                counter++;
            }
        });
    });
</script>
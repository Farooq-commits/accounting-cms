<div class="formbold-main-wrapper">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="formbold-form-wrapper">
        <img style="max-width: 100%; height: auto;" src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjIxMWJhdGNoMTEtYXVtLTI5Ni1jYXJfMi5qcGc.jpg">

      <form action="{{ url('Quote/Commercial/Trailer/3') }}" method="GET">
        @csrf

        {{-- part 2 --}}

        <br>
        <h2>Part 2 </h2>
        <br>
        <!-- Choose Trailer Type Section -->
        <div class="formbold-mb-3">
            <label for="trailerType" class="formbold-form-label"> Choose Trailer Type </label>
            <select class="formbold-form-input" name="trailerType" id="trailerType">
                <option value="Auto Hauler">Auto Hauler</option>
                <option value="Bottom Dump">Bottom Dump</option>
                <option value="Bulk Commodity">Bulk Commodity</option>
                <option value="Concession Trailer">Concession Trailer</option>
                <option value="Dry Freight Trailer">Dry Freight Trailer</option>
                <option value="Dump Body Trailer">Dump Body Trailer</option>
                <option value="Flatbed Trailer">Flatbed Trailer</option>
                <option value="Gooseneck Trailer">Gooseneck Trailer</option>
                <option value="Horse Trailer">Horse Trailer</option>
                <option value="Live Stock Trailer">Live Stock Trailer</option>
                <option value="Logging Trailer">Logging Trailer</option>
                <option value="Low-Boy Trailer">Low-Boy Trailer</option>
                <option value="Pole Trailer">Pole Trailer</option>
                <option value="Refrigerated Dry Freight">Refrigerated Dry Freight</option>
                <option value="Tank Trailer">Tank Trailer</option>
                <option value="Tilt Trailer">Tilt Trailer</option>
                <option value="Travel Trailer">Travel Trailer</option>
                <option value="Wedge Trailer">Wedge Trailer</option>
            </select>
        </div>

                <!-- Trailer Information Section -->
        <div class="formbold-mb-3" id="trailerInfoSection" style="display: block;">
            <h3>Trailer Info</h3> <br>

            <div class="formbold-mb-3">
                <label for="trailerLength" class="formbold-form-label"> Length of this trailer </label>
                <input
                    type="text"
                    name="trailerLength"
                    id="trailerLength"
                    placeholder="Trailer Length"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-input-flex">
                <div>
                    <label for="trailerVIN" class="formbold-form-label"> VIN </label>
                    <input
                        type="text"
                        name="trailerVIN"
                        id="trailerVIN"
                        placeholder="Trailer VIN"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="trailerYear" class="formbold-form-label"> Year </label>
                    <input
                        type="text"
                        name="trailerYear"
                        id="trailerYear"
                        placeholder="Trailer Year"
                        class="formbold-form-input"
                    />
                </div>

                <div>
                    <label for="trailerMake" class="formbold-form-label"> Make </label>
                    <input
                        type="text"
                        name="trailerMake"
                        id="trailerMake"
                        placeholder="Trailer Make"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <div>
                    <label for="trailerGaragingZipCode" class="formbold-form-label"> Garaging Zip Code </label>
                    <input
                        type="text"
                        name="trailerGaragingZipCode"
                        id="trailerGaragingZipCode"
                        placeholder="Trailer Garaging Zip Code"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <div>
                    <label for="trailerFarthestDistance" class="formbold-form-label"> Farthest one-way distance this trailer travels for work </label>
                    <input
                        type="text"
                        name="trailerFarthestDistance"
                        id="trailerFarthestDistance"
                        placeholder="Trailer Farthest Distance"
                        class="formbold-form-input"
                    />
                </div>
            </div>

            <div class="formbold-mb-3">
                <label for="trailerLoanLease" class="formbold-form-label"> Is there a loan/Lease on this Vehicle (Yes-Loan, Yes Lease, No) </label>
                <select class="formbold-form-input" name="trailerLoanLease" id="trailerLoanLease">
                    <option value="yesLoan">Yes-Loan</option>
                    <option value="yesLease">Yes Lease</option>
                    <option value="no">No</option>
                </select>
            </div>

        </div>

        <!-- Company Information Section -->
        <div class="formbold-mb-3" id="companyInfoSection" style="display: block;">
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
                <label for="addressLine1" class="formbold-form-label"> Address Line 1 </label>
                <input
                    type="text"
                    name="addressLine1"
                    id="addressLine1"
                    placeholder="Address Line 1"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-mb-3">
                <label for="addressLine2" class="formbold-form-label"> Address Line 2 </label>
                <input
                    type="text"
                    name="addressLine2"
                    id="addressLine2"
                    placeholder="Address Line 2"
                    class="formbold-form-input"
                />
            </div>

            <div class="formbold-input-flex">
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
            </div>

            <div class="formbold-input-flex">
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

        </div>

        <div class="formbold-mb-3">
            <label for="copyToAdditionalInterest" class="formbold-form-label"> Copy lien holder to Additional Interest (Yes/No) </label>
            <select class="formbold-form-input" name="copyToAdditionalInterest" id="copyToAdditionalInterest">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>

        <div class="formbold-mb-3">
          <div>
            <label for="zipCode" class="formbold-form-label"> Additional Interest </label>
            <input
                type="number"
                name="AdditionalInterest"
                id="AdditionalInterest"
                placeholder="Additional Interest"
                class="formbold-form-input"
            />
        </div>
      </div>
        
        <br> <button type="button" id="AddMoreVehicle">Add a new Vehicle</button>
        <br>
      {{-- address 2 --}}

      {{-- address 2 end --}}

      <br> <button type="button" id="ShowLien"> Lien holder+</button>

      <!-- Lienholders Section -->
      <div class="formbold-mb-3" id="LeanHolderShow" style="display: none;">
        <h2>Lienholders</h2>

        <div class="formbold-mb-3">
            <label for="lienCompanyName" class="formbold-form-label"> Company Name </label>
            <input
                type="text"
                name="lienCompanyName"
                id="lienCompanyName"
                placeholder="Company Name"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="lienName" class="formbold-form-label"> Name </label>
            <input
                type="text"
                name="lienName"
                id="lienName"
                placeholder="Name"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="lienAddressLine1" class="formbold-form-label"> Address Line 1 </label>
            <input
                type="text"
                name="lienAddressLine1"
                id="lienAddressLine1"
                placeholder="Address Line 1"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-mb-3">
            <label for="lienAddressLine2" class="formbold-form-label"> Address Line 2 </label>
            <input
                type="text"
                name="lienAddressLine2"
                id="lienAddressLine2"
                placeholder="Address Line 2"
                class="formbold-form-input"
            />
        </div>

        <div class="formbold-input-flex">
            <div>
                <label for="lienCity" class="formbold-form-label"> City </label>
                <input
                    type="text"
                    name="lienCity"
                    id="lienCity"
                    placeholder="City"
                    class="formbold-form-input"
                />
            </div>

            <div>
                <label for="lienState" class="formbold-form-label"> State </label>
                <input
                    type="text"
                    name="lienState"
                    id="lienState"
                    placeholder="State"
                    class="formbold-form-input"
                />
            </div>

            <div>
                <label for="lienZipCode" class="formbold-form-label"> Zip Code </label>
                <input
                    type="text"
                    name="lienZipCode"
                    id="lienZipCode"
                    placeholder="Zip Code"
                    class="formbold-form-input"
                />
            </div>
        </div>

        <div class="formbold-mb-3">
            <label for="copyToAdditionalInterest" class="formbold-form-label"> Copy lien holder to Additional Interest (Yes/No) </label>
            <select class="formbold-form-input" name="copyToAdditionalInterest" id="copyToAdditionalInterestLien">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>

        <div class="formbold-mb-3">
          <div>
            <label for="zipCode" class="formbold-form-label"> Additional Interest </label>
            <input
                type="number"
                name="AdditionalInterest"
                id="AdditionalInterest"
                placeholder="Additional Interest"
                class="formbold-form-input"
            />
        </div>
        </div>

        <br> <button type="button" id="leanbtn" class="MoreLienholderbtn"> Add More Lienholder</button>
        <br>
      </div>

      <div id="formoreLean"></div>



  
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

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

{{-- show lean --}}
<script>
  $(document).ready(function() {
      $("#ShowLien").on("click", function() {
          $("#LeanHolderShow").toggle();
      });

      // Add your logic to handle "AddMoreLien" button click here
  });
</script>

{{-- add more lean --}}
<script>
    $(document).ready(function () {
        var lienholderCount = 1;

        $(".MoreLienholderbtn").on("click", function () {
            // Clone the div
            var clonedDiv = $("#LeanHolderShow").clone();

            // Update dynamic attributes
            clonedDiv.attr("id", "LeanHolderShow" + lienholderCount);

            // Update input names and IDs
            clonedDiv.find('input, select').each(function () {
                var originalId = $(this).attr('id');
                var originalName = $(this).attr('name');

                var newId = originalId + lienholderCount;
                var newName = originalName + lienholderCount;

                $(this).attr('id', newId);
                $(this).attr('name', newName);
            });

            // Remove the button with id 'leanbtn'
            clonedDiv.find("#leanbtn").remove();

            // Append the cloned div to the form
            $("#formoreLean").after(clonedDiv);


            lienholderCount++;
        });
    });
</script>
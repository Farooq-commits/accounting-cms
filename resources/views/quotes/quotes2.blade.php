@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form id="myForm" action="{{ url('Quotes/individual/3')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">PRODUCTS INFORMATION</h4>
         <p class="card-description">PART 2</p>

    <div id="vehiclediv">

        <div class="row">
            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label class="col-sm-3 col-form-label formbold-form-label">Individual or Commercial?</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="individualOrCommercial" id="individualOrCommercial">
                            <option selected value="Select Type">Select Type</option>
                            <option selected value="individual">Individual</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>
                </div>
            </div>
        
            <div class="col-md-6" id="product1">
                <div class="form-group row formbold-mb-3">
                    <label class="col-sm-3 col-form-label formbold-form-label">Which products do you need quotes for?</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="product1" id="product">
                            <option selected  value="Select">Select</option>
                            <option value="Vehicle">Vehicle</option>
                            {{-- <option value="Renters">Renters</option> --}}
                            <option value="Boat">Boat</option>
                            <option value="Personal Auto">Personal Auto</option>
                            <option value="Motorcycle">Motorcycle</option>
                            <option value="Travel Trailer">Travel Trailer</option>
                        </select>
                    </div>
                </div>
            </div>
        
            <div class="col-md-6" id="product2" style="display: none;">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Which products do you need quotes for?</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="product2" id="product4">
                            <option selected  value="Select">Select</option>
                            <option value="Commercial Vehicle">Commercial Vehicle</option>
                            <option value="Commercial Trailer">Commercial Trailer</option>
                        </select>
                    </div>
                </div>
            </div>


        </div>
        

        <div class="row">
            

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">VIN/Year</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="vin_year" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Make/Model</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="make_model" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Body Style</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="body_style" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Garaging/Mooring Zip Code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="garaging_mooring_Zip" />
                    </div>
                </div>
            </div>
            
            {{-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Zip Code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="zip_code" />
                    </div>
                </div>
            </div> --}}
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Estimated Value</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="estimated_value" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">How long has the customer had this Vehicle</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="ownership_duration" />
                    </div>
                </div>
            </div>
            
            {{-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Primary Vehicle Use</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="primary_vehicle_use">
                            <option value="">Select Use</option>
                            </select>
                    </div>
                </div>
            </div> --}}
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Annual Miles/Usage</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="annual_miles_usage" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Original Owner</label>
                    <div class="col-sm-9">
                        <input type="checkbox" name="original_owner" value="1" />
                    </div>
                </div>
            </div>
            
        

         {{-- row end --}}
        </div>

          {{-- additional ques --}}
          <div id="dynamicContent">
           
            <!-- Content will be loaded here based on the selected product -->
         </div>
          {{-- @include('quotes/Motor.motor') --}}

          {{-- additional end --}}

        {{-- lien start --}}
        <div class="col-12 grid-margin">
            <button type="button" id="showLean" class="btn btn-info mr-2">Show Lien</button>
        </div> <br><br>
 
            
            <div class="col-md-12" id="LeanSection" style="display: none;">
                <h2 class="formbold-mb-3">Company Information</h2>
            
            <div class="row">

        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="companyName" class="col-sm-3 col-form-label">Company Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="companyName" id="companyName" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="addressLine1" class="col-sm-3 col-form-label">Address Line 1</label>
                        <div class="col-sm-9">
                            <input type="text" name="addressLine1" id="addressLine1" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="addressLine2" class="col-sm-3 col-form-label">Address Line 2</label>
                        <div class="col-sm-9">
                            <input type="text" name="addressLine2" id="addressLine2" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" id="name" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="city" class="col-sm-3 col-form-label">City</label>
                        <div class="col-sm-9">
                            <input type="text" name="city" id="city" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="state" class="col-sm-3 col-form-label">State</label>
                        <div class="col-sm-9">
                            <input type="text" name="state" id="state" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="zipCode" class="col-sm-3 col-form-label">Zip Code</label>
                        <div class="col-sm-9">
                            <input type="text" name="zipCode" id="zipCode" class="form-control">
                        </div>
                    </div>
                </div>
        
                <div class="col-md-6">
                    <div class="form-group row">
                        <label for="copyToAdditionalInterest" class="col-sm-3 col-form-label">Copy lien holder to Additional Interest (Yes/No)</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="copyToAdditionalInterest" id="copyToAdditionalInterest">
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                </div>
        
                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="AddMoreLean" class="btn btn-info mr-2">Add More Lien</button>
                </div>

            </div>


        </div>

    </div>
    {{-- vehicle div --}}
        
        <br>
        <div class="col-12 grid-margin">
            <button type="button" id="AddMoreVehicle" class="btn btn-info mr-2">Add More Vehicle</button>
        </div>

        {{-- lien end --}}



<br>
<div class="col-12 grid-margin">
   <button id="submitbtn" type="submit" class="btn btn-primary mr-2" >Next Step </button> 

</div>

</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function(){
    $("#navlist").hide();
    $("#logoutid").hide();
});

</script>

{{-- vehicle type --}}
<script>
    $(document).ready(function() {
    // Initially hide both product select elements
    $("#product1, #product2").hide();
  
    // Listen for change on the individualOrCommercial select
    $("#individualOrCommercial").change(function() {
      const selectedType = $(this).val();
  
      if (selectedType === "individual") {
        // Show product1 and hide product2 for Individual
        $("#product1").show();
        $("#product2").hide();
      } else if (selectedType === "commercial") {
        // Show product2 and hide product1 for Commercial
        $("#product2").show();
        $("#product1").hide();
      }
    });
  });
</script>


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
  
            clonedSection.find("#AddMoreLean").remove();
  
            // Append the cloned section to the form
            $("#LeanSection").after(clonedSection);
  
            // clonedSection.appendTo("#LeanSection"); // Replace "formID" with the actual ID of your form
        });
    });
  </script>

{{-- load file --}}
<script>
    $(document).ready(function () {
        $("#product").on("change", function () {
            var selectedProduct = $(this).val();
            loadDynamicContent(selectedProduct);
        });

        $("#product4").on("change", function () {
            var productCommercial = $(this).val();
            loadDynamicContent2(productCommercial);
        });
  
        function loadDynamicContent(selectedProduct) {
            $("#dynamicContent").empty(); // Clear previous content
  
            if (selectedProduct === "Motorcycle") {
                $.ajax({
                    url: '{{ url('Quote/Motor/3') }}',
                    method: 'GET',
                    success: function(response) {
                        $("#dynamicContent").html(response);
                    },
                    error: function() {
                        console.log('Error loading content');
                    }
                });
            }
            else if(selectedProduct === "Boat") {
              $.ajax({
                    url: '{{ url('Quote/Boat/3') }}',
                    method: 'GET',
                    success: function(response) {
                        $("#dynamicContent").html(response);
                    },
                    error: function() {
                        console.log('Error loading content');
                    }
                });
            }
          else if(selectedProduct === "Personal Auto"){
            $.ajax({
                    url: '{{ url('Quote/Auto/3') }}',
                    method: 'GET',
                    success: function(response) {
                        $("#dynamicContent").html(response);
                    },
                    error: function() {
                        console.log('Error loading content');
                    }
                });
          }
          else if(selectedProduct === "Travel Trailer"){
            $.ajax({
                    url: '{{ url('Quote/Travel/3') }}',
                    method: 'GET',
                    success: function(response) {
                        $("#dynamicContent").html(response);
                    },
                    error: function() {
                        console.log('Error loading content');
                    }
                });
          }

        }

        // for commercial 
        function loadDynamicContent2(productCommercial) {
            $("#dynamicContent").empty(); // Clear previous content
  
            if (productCommercial === "Commercial Vehicle") {
                $.ajax({
                    url: '{{ url('Quotes/Commercial/Vehicle/3') }}',
                    method: 'GET',
                    success: function(response) {
                        $("#dynamicContent").html(response);
                    },
                    error: function() {
                        console.log('Error loading content');
                    }
                });
            }
            else if(productCommercial === "Commercial Trailer") {
              $.ajax({
                    url: '{{ url('Quotes/Commercial/Trailer/3') }}',
                    method: 'GET',
                    success: function(response) {
                        $("#dynamicContent").html(response);
                    },
                    error: function() {
                        console.log('Error loading content');
                    }
                });
            }   
          
        }


    });
  </script>

{{-- submit condition --}}
<script>
    $(document).ready(function () {
        // Add change event listener to the dropdown
        $("#individualOrCommercial").change(function () {
            // Get the selected value
            var selectedValue = $(this).val();

            // Set the form action based on the selected value
            if (selectedValue === "individual") {
                $("#myForm").attr("action", "{{ url('Quotes/individual/3') }}");
            } else if (selectedValue === "commercial") {
                $("#myForm").attr("action", "{{ url('Quotes/commercial/3') }}");
            }
        });

        // Trigger the change event on page load if you want to set the initial form action
        $("#individualOrCommercial").change();
    });
</script>

{{-- add more vehicle --}}
<script>
    $(document).ready(function(){
        var vehicleCounter = 1;

        $("#AddMoreVehicle").on("click", function(){
            var clonedDiv = $("#vehiclediv").clone();
            
            // Update IDs and Names for input fields in the cloned div
            clonedDiv.find(':input').each(function() {
                var currentId = $(this).attr('id');
                var currentName = $(this).attr('name');

                if (currentId) {
                    $(this).attr('id', currentId + vehicleCounter);
                }

                if (currentName) {
                    $(this).attr('name', currentName + vehicleCounter);
                }
            });

            clonedDiv.find("#showLean1").remove();
            // Append the cloned div to the container
            $("#vehiclediv").after(clonedDiv);

            // Increment the counter for the next clone
            vehicleCounter++;
        });
    });
</script>

@endsection

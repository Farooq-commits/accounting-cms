@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">PART 4 </h4>
         <p class="card-description">Driver Information</p>


    <div id="insured">
         <div class="row">

            <!-- Add First Name, Middle Initial, Last Name, Suffix -->
            <div class="col-md-6" style="display: block;">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">First Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="first_name" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6" style="display: block;">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Middle Initial</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="middle_initial" />
                    </div>
                </div>
            </div>

            <div class="col-md-6" style="display: block;">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Last Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="last_name" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Suffix</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="suffix" />
                    </div>
                </div>
            </div>

            <!-- Add Date of Birth, Gender, Marital Status, SSN -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Date of Birth</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" name="dob" required />
                    </div>
                </div>
            </div>


            {{-- try --}}
            <div class="col-md-6">
                <!-- Marital Status Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Marital Status</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="marital_status" required>
                            <option value="single">Single</option>
                            <option value="married">Married</option>
                            <option value="divorced">Divorced</option>
                            <option value="widowed">Widowed</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Gender Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Gender</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="gender" >
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            
            {{-- try end --}}

           

          

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">SSN</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="ssn" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Relationship to principal insured</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="relationship" required />
                    </div>
                </div>
            </div>


        {{-- row end --}}
        </div>

        {{-- driver --}}
        <div class="row">
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Highest Level of Education</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="education_level" required>
                            <option value="High School">High School</option>
                            <option value="Bachelor's Degree">Bachelor's Degree</option>
                            <option value="Master's Degree">Master's Degree</option>
                            <!-- Add more options as needed -->
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Driver's License State</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="license_state" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Driver License Type</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="license_type" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Driver License Status</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="license_status" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">License Number</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="license_number" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Years Licensed</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="years_licensed" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Occupation</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="occupation" required />
                    </div>
                </div>
            </div>


        </div>

        <div class="row">
            <div class="col-md-6">
                <!-- Rated (Yes/No) Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Rated (Yes/No)</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="rated" required>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- SR22 Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">SR22</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="sr22" required>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Distant Student Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Distant Student</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="distant_student" required>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Good Student Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Good Student</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="good_student" required>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Good Student Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Approved Safety Course Completion?</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="SafetyCourse" >
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6" id="incidentid">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Has the driver had any accidents or violations in the past 5 years?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="additionalAccidentsViolations" id="additionalAccidentsViolations">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                </div>
            </div>
            
        </div>

      
        {{-- incident --}}
         <!-- Additional Driver Accident/Violation Details Section -->
         <div id="additionalAccidentViolationDetails" style="display: none;">
               
            <div class="row">

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Incident Code</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" name="incidentCode1" placeholder="Incident Code" required />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-6 col-form-label">Incident Date</label>
                        <div class="col-sm-6">
                            <input type="date" class="form-control" name="incidentDate1" required />
                        </div>
                    </div>
                </div>
                

                <div class="col-12 grid-margin">
                    <button type="button" id="AddMoreIncident" class="btn btn-primary mr-2" >Add another Incident + </button> 
                 
                 </div>
            {{-- <br> <button class="incidentbtn" type="button" id="AddMoreIncident"> Add another Incident +</button> --}}
        </div>                {{-- <br> <button class="incidentbtn" type="button" id="AddMoreIncident"> Add another Incident +</button> --}}
    </div>

        {{-- incident end --}}



        <div class="row" id="Motorcycle">

            <p class="card-description">Motorcycle Drivers conditional (soon)</p>


            <div class="col-md-6">
                <!-- Motorcycle Endorsement Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Do you have a motorcycle endorsement?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="motorcycle_endorsement" required>
                            <option value="" disabled selected>Select</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Years Riding Experience Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Years Riding experience?</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="riding_experience" required />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- Riding Frequency in Season Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">How often do you ride in the season?</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="riding_frequency" required />
                    </div>
                </div>
            </div>
            
        </div>
        {{-- Motorcycle end --}}

        <div class="row" id="Boat">
            <p class="card-description">Boat Riders conditional (soon)</p>


            <div class="col-md-6">
                <!-- Years Boating Experience Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Years Boating Experience?</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="boating_experience" required />
                    </div>
                </div>
            </div>

        </div>
        {{-- Boat Riders end --}}

        <div class="row" id="Motor/Travel">
            <p class="card-description">Motor Home/Travel Trailer Drivers conditional (soon)</p>

            <div class="col-md-6">
                <!-- Years RV Operating Experience Field -->
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Years RV Operating Experience?</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="rv_experience" required />
                    </div>
                </div>
            </div>
            

        </div>
        {{-- Motor/Travel end --}}





    </div> 
    {{-- driver div end --}}

{{-- add more insure --}}
<div class="col-12 grid-margin">
    <button type="button" id="AddMoreInsure" class="btn btn-primary mr-2" >Add Additional Drivers </button> 
 </div>
{{-- add more insure --}}

<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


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
        // clonedSection.find(".incidentbtn").remove();
        const elementToRemove = clonedSection.querySelector('#AddMoreIncident');
        if (elementToRemove) {
            elementToRemove.remove();
        }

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


<script>
    $(document).ready(function(){
        var insuredCounter = 1;

        $("#AddMoreInsure").on("click", function(){
            var clonedDiv = $("#insured").clone();
            
            // Update IDs and Names for input fields in the cloned div
            clonedDiv.find(':input').each(function() {
                var currentId = $(this).attr('id');
                var currentName = $(this).attr('name');

                if (currentId) {
                    $(this).attr('id', currentId + insuredCounter);
                }

                if (currentName) {
                    $(this).attr('name', currentName + insuredCounter);
                }
            });

            clonedDiv.find("#incidentid").remove();
            
            // Append the cloned div to the container
            $("#insured").after(clonedDiv);

            // Increment the counter for the next clone
            insuredCounter++;
        });
    });
</script>

@endsection

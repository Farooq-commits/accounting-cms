@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">PART 3  </h4>
         <p class="card-description">Household Members</p>


         <div class="row">

            <!-- Add First Name, Middle Initial, Last Name, Suffix -->
            <div class="col-md-6" >
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">First Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="first_name" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Middle Initial</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="middle_initial" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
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

            
            <p class="card-description">Additional Information</p>
            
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
                        <select class="form-control" name="license_type" >
                            <option value="Not Licensed/State ID">Not Licensed/State ID</option>
                            <option value="Permit">Permit</option>
                            <option value="Commercial Vehicle/ Busuiness(Non Chauffeur)">Commercial Vehicle/ Busuiness(Non Chauffeur)</option>
                            <option value="Personal Auto ">Personal Auto </option>
                            <!-- Add more options as needed -->
                        </select>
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
                    <label class="col-sm-6 col-form-label">Filing Status*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="FilingStatus" id="FilingStatus">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                </div>
            </div>

           

            {{-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Has the driver had any accidents or violations in the past 5 years?</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="additionalAccidentsViolations" id="additionalAccidentsViolations">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                </div>
            </div> --}}
            

        </div>



         

        <div class="row" id="autodriverdiv">

            <p class="card-description">Auto Drivers</p>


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
                    <label class="col-sm-6 col-form-label">Employement*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="Employement" id="Employement">
                            <option value="3">3</option>
                            <option value="2">2</option>
                        </select>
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

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Distant Student*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="DistantStudent" id="DistantStudent">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Good Student*</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="GoodStudent" id="GoodStudent">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>
        {{-- auto driver end --}}

        <div class="row" id="incidentdiv">
            <p class="card-description">Accidents / Violations</p>

               <!-- Additional Driver Accident/Violation Details Section -->
               <div id="incidentCopy" style="display: block;">
               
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

                    
                    

                    {{-- <div class="col-12 grid-margin">
                        <button type="button" id="AddMoreIncident" class="btn btn-primary mr-2" >Add another Incident + </button> 
                     
                     </div> --}}

                {{-- <br> <button class="incidentbtn" type="button" id="AddMoreIncident"> Add another Incident +</button> --}}
            </div>  
                          {{-- <br> <button class="incidentbtn" type="button" id="AddMoreIncident"> Add another Incident +</button> --}}
        </div>

        </div>
        {{-- incident end --}}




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
        const clonedSection = document.getElementById('incidentCopy').cloneNode(true);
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



        document.getElementById('incidentCopy').appendChild(clonedSection);
    });
</script>

@endsection

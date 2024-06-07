@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">In the past 10 years, have you: </h4>
         <p class="card-description"></p>

        

          <div class="row">
            <!-- Question 3a -->
            <div class="form-group">
                <label>(a) used alcohol to a degree that required treatment, or been advised to limit, or discontinue its use by a member of the medical profession?</label>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="alcohol_use_treatment" name="alcohol_use_treatment">
                    <label class="form-check-label" for="alcohol_use_treatment">Yes</label>
                </div>
            </div>

            <!-- Details for Question 3a -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="question_3a_details">Question 3a Details:</label>
                        <input type="text" class="form-control" id="question_3a_details" name="question_3a_details">
                    </div>
                    <div class="form-group">
                        <label for="add">ADD +:</label>
                        <input type="text" class="form-control" id="add" name="add">
                    </div>
                    <div class="form-group">
                        <label for="diagnosis_3a">Diagnosis:</label>
                        <input type="text" class="form-control" id="diagnosis_3a" name="diagnosis_3a">
                    </div>
                    <div class="form-group">
                        <label for="date_of_condition_3a">Date of Condition:</label>
                        <input type="date" class="form-control" id="date_of_condition_3a" name="date_of_condition_3a">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="duration_of_condition_3a">Duration of Condition:</label>
                        <input type="text" class="form-control" id="duration_of_condition_3a" name="duration_of_condition_3a">
                    </div>
                    <div class="form-group">
                        <label for="prescription_3a">Prescription:</label>
                        <input type="text" class="form-control" id="prescription_3a" name="prescription_3a">
                    </div>
                    <div class="form-group">
                        <label for="dosage_frequency_3a">Dosage/Frequency:</label>
                        <input type="text" class="form-control" id="dosage_frequency_3a" name="dosage_frequency_3a">
                    </div>
                </div>
            </div>

        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Prescribing Physician/Medical Facility</p>

         <div class="row">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="first_name">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="facility_name">Health Care Facility's Name:</label>
                        <input type="text" class="form-control" id="facility_name" name="facility_name">
                    </div>
                    <div class="form-group">
                        <label for="street_address">Street Address:</label>
                        <input type="text" class="form-control" id="street_address" name="street_address">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="city">City:</label>
                        <input type="text" class="form-control" id="city" name="city">
                    </div>
                    <div class="form-group">
                        <label for="state">State:</label>
                        <input type="text" class="form-control" id="state" name="state">
                    </div>
                    <div class="form-group">
                        <label for="zip">Zip:</label>
                        <input type="text" class="form-control" id="zip" name="zip">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" class="form-control" id="phone" name="phone">
                    </div>
                </div>
            </div>
            
       </div>
       {{-- div end --}}

       <p style="color: rgb(251, 255, 0)">loop till d</p>

       <p class="card-description">4. In the past 12 months, have you:</p>


       <div class="form-group">
        <label>(a) required the assistance of another person, or a device of any kind for bathing, dressing, eating, toileting, getting in and out of a chair or bed, or the management of bowel, or bladder problems?</label>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="alcohol_use_treatment" name="alcohol_use_treatment">
            <label class="form-check-label" for="alcohol_use_treatment">Yes</label>
        </div>
    </div>

    <p>repeat same div till e</p>


    <br><br>
    <p class="card-description">5. In the past two years, have you (a) been prescribed medication, or (b) taken any medication prescribed by a physician, or (c) regularly used over-the-counter medication?</p>

   

     <div class="row">
                <!-- Question 5 Details -->
        <div class="form-group">
            <label for="question_5_details">Question 5 Details:</label>
            <input type="text" class="form-control" id="question_5_details" name="question_5_details">
        </div>

        <!-- Medication Information -->
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="medication_name">Medication Name:</label>
                    <input type="text" class="form-control" id="medication_name" name="medication_name">
                </div>
                <div class="form-group">
                    <label for="date_last_taken">Date Last Taken:</label>
                    <input type="date" class="form-control" id="date_last_taken" name="date_last_taken">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="prescribing_physician">Prescribing Physician:</label>
                    <input type="text" class="form-control" id="prescribing_physician" name="prescribing_physician">
                </div>
                <div class="form-group">
                    <label for="reason">Reason:</label>
                    <input type="text" class="form-control" id="reason" name="reason">
                </div>
                <div class="form-group">
                    <label for="dosage_frequency">Dosage/Frequency:</label>
                    <input type="text" class="form-control" id="dosage_frequency" name="dosage_frequency">
                </div>
            </div>
        </div>

   </div>
   {{-- div end --}}
   
        <br>
        <p class="card-description">Question 6 Details</p>

            <div class="row">
                <div class="form-group">
                    <label>6. In the past five years, have you consulted with a doctor or been hospitalized or treated by a health care provider for any other health condition?</label>
                    <select class="form-control" id="health_condition" name="health_condition">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="medical_impairment">Medical Impairment, Injury, Illness, or Results of Testing or Examinations:</label>
                            <input type="text" class="form-control" id="medical_impairment" name="medical_impairment">
                        </div>
                        <div class="form-group">
                            <label for="month_year">Month and Year:</label>
                            <input type="text" class="form-control" id="month_year" name="month_year">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="duration">Duration:</label>
                            <input type="text" class="form-control" id="duration" name="duration">
                        </div>
                        <div class="form-group">
                            <label for="recovery">Degree of Recovery:</label>
                            <input type="text" class="form-control" id="recovery" name="recovery">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="prescribing_physician">Prescribing Physician/Medical Facility:</label>
                            <input type="text" class="form-control" id="prescribing_physician" name="prescribing_physician">
                        </div>
                        <div class="form-group">
                            <label for="first_name">First Name:</label>
                            <input type="text" class="form-control" id="first_name" name="first_name">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name:</label>
                            <input type="text" class="form-control" id="last_name" name="last_name">
                        </div>
                        <div class="form-group">
                            <label for="hospital">Hospital or Attending Physician:</label>
                            <input type="text" class="form-control" id="hospital" name="hospital">
                        </div>
                        <div class="form-group">
                            <label for="street_address">Street Address:</label>
                            <input type="text" class="form-control" id="street_address" name="street_address">
                        </div>
                        <div class="form-group">
                            <label for="city">City:</label>
                            <input type="text" class="form-control" id="city" name="city">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="state">State:</label>
                            <input type="text" class="form-control" id="state" name="state">
                        </div>
                        <div class="form-group">
                            <label for="zip">Zip:</label>
                            <input type="text" class="form-control" id="zip" name="zip">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone:</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                    </div>
                </div>
                
        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Medical History (Life One)</p>

         <div class="row">

       </div>
       {{-- div end --}} 
       <p style="color: rgb(251, 255, 0)">same div till 2.  than loop a to g </p>



       <br>
       <p class="card-description">3. In the past 10 years, have you:</p>

        <div class="row">
            <p style="color: rgb(251, 255, 0)">loop same div till a to c</p>
      </div>
      {{-- div end --}}

      <br>
      <p class="card-description">4. In the past 12 months, have you:</p>

       <div class="row">
           <p style="color: rgb(251, 255, 0)">loop same div till a to e</p>
     </div>
     {{-- div end --}}

     <br>
     <p class="card-description">Question 5 Details</p>

      <div class="row">
        <div class="form-group">
            <label>5. In the past two years, have you (a) been prescribed medication, or (b) taken any medication prescribed by a physician, or (c) regularly used over-the-counter medication?</label>
            <select class="form-control" id="medication_usage" name="medication_usage">
                <option value="a">a) Yes, prescribed medication</option>
                <option value="b">b) Yes, taken prescribed medication</option>
                <option value="c">c) Yes, regularly used over-the-counter medication</option>
                <option value="no">No</option>
            </select>
        </div>
        
        <!-- Medication Information -->
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="medication_name">Medication Name:</label>
                    <input type="text" class="form-control" id="medication_name" name="medication_name">
                </div>
                <div class="form-group">
                    <label for="date_last_taken">Date Last Taken:</label>
                    <input type="date" class="form-control" id="date_last_taken" name="date_last_taken">
                </div>
                <div class="form-group">
                    <label for="prescribing_physician">Prescribing Physician:</label>
                    <input type="text" class="form-control" id="prescribing_physician" name="prescribing_physician">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="reason">Reason:</label>
                    <input type="text" class="form-control" id="reason" name="reason">
                </div>
                <div class="form-group">
                    <label for="dosage_frequency">Dosage/Frequency:</label>
                    <input type="text" class="form-control" id="dosage_frequency" name="dosage_frequency">
                </div>
            </div>
        </div>
        
    </div>
    {{-- div end --}}

    <br>
    <p class="card-description">Question 6 Details</p>

     <div class="row">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="medical_impairment">Medical Impairment, Injury, Illness, or Results of Testing or Examinations:</label>
                    <input type="text" class="form-control" id="medical_impairment" name="medical_impairment">
                </div>
                <div class="form-group">
                    <label for="month_year">Month and Year:</label>
                    <input type="text" class="form-control" id="month_year" name="month_year">
                </div>
                <div class="form-group">
                    <label for="duration">Duration:</label>
                    <input type="text" class="form-control" id="duration" name="duration">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="recovery">Degree of Recovery:</label>
                    <input type="text" class="form-control" id="recovery" name="recovery">
                </div>
                <div class="form-group">
                    <label for="prescribing_physician">Prescribing Physician/Medical Facility:</label>
                    <input type="text" class="form-control" id="prescribing_physician" name="prescribing_physician">
                </div>
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="hospital">Hospital or Attending Physician:</label>
                    <input type="text" class="form-control" id="hospital" name="hospital">
                </div>
                <div class="form-group">
                    <label for="street_address">Street Address:</label>
                    <input type="text" class="form-control" id="street_address" name="street_address">
                </div>
                <div class="form-group">
                    <label for="city">City:</label>
                    <input type="text" class="form-control" id="city" name="city">
                </div>
                <div class="form-group">
                    <label for="state">State:</label>
                    <input type="text" class="form-control" id="state" name="state">
                </div>
                <div class="form-group">
                    <label for="zip">Zip:</label>
                    <input type="text" class="form-control" id="zip" name="zip">
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
                </div>
            </div>
        </div>
        
   </div>
   {{-- div end --}}



<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

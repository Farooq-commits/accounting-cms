@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Add Team Member </h4>
         <p class="card-description">Team Member Details</p>


         <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <!-- Options for status -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="attach_resume">Attach Resume</label>
                    <input type="file" class="form-control" id="attach_resume" name="attach_resume">
                </div>
                <div class="form-group">
                    <label for="attach_contract">Attach Contract</label>
                    <input type="file" class="form-control" id="attach_contract" name="attach_contract">
                </div>
                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="notices_warnings">Notices/Warnings</label>
                    <textarea class="form-control" id="notices_warnings" name="notices_warnings" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <select class="form-control" id="phone" name="phone">
                        <!-- Options for phone -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name">
                </div>
                <div class="form-group">
                    <label for="middle_name">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name">
                </div>
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob">
                </div>
                <div class="form-group">
                    <label for="ssn">SSN</label>
                    <select class="form-control" id="ssn" name="ssn">
                        <!-- Options for SSN -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="tax_id">Tax ID #</label>
                    <input type="text" class="form-control" id="tax_id" name="tax_id">
                </div>
                <div class="form-group">
                    <label for="dl_id">DL / ID #</label>
                    <input type="text" class="form-control" id="dl_id" name="dl_id">
                </div>
          
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" class="form-control" id="address" name="address">
                </div>
                <div class="form-group">
                    <label for="dept">Dept</label>
                    <input type="text" class="form-control" id="dept" name="dept">
                </div>
                <div class="form-group">
                    <label for="job_title">Job Title</label>
                    <input type="text" class="form-control" id="job_title" name="job_title">
                </div>
                <div class="form-group">
                    <label for="answer_to">Answer to</label>
                    <input type="text" class="form-control" id="answer_to" name="answer_to">
                </div>
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date">
                </div>
                <div class="form-group">
                    <label for="annual_salary">Annual Salary</label>
                    <input type="text" class="form-control" id="annual_salary" name="annual_salary">
                </div>
                <div class="form-group">
                    <label for="monthly_salary">Monthly Salary</label>
                    <input type="text" class="form-control" id="monthly_salary" name="monthly_salary">
                </div>
                <div class="form-group">
                    <label for="hourly_salary">Hourly Salary</label>
                    <input type="text" class="form-control" id="hourly_salary" name="hourly_salary">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="overtime_hr">Over Time / hr</label>
                    <input type="text" class="form-control" id="overtime_hr" name="overtime_hr">
                </div>
                <div class="form-group">
                    <label for="project_rate">Project Rate</label>
                    <input type="text" class="form-control" id="project_rate" name="project_rate">
                </div>
                <div class="form-group">
                    <label for="commission">Commission</label>
                    <input type="text" class="form-control" id="commission" name="commission">
                </div>
                <div class="form-group">
                    <label for="sales_quota">Sales Quota</label>
                    <input type="text" class="form-control" id="sales_quota" name="sales_quota">
                </div>
                <div class="form-group">
                    <label for="bonus_commission">Bonus Commission</label>
                    <input type="text" class="form-control" id="bonus_commission" name="bonus_commission">
                </div>
                <div class="form-group">
                    <label for="currency_format">Currency Format</label>
                    <input type="text" class="form-control" id="currency_format" name="currency_format">
                </div>
                <div class="form-group">
                    <label for="pay_amount">Pay Amount</label>
                    <input type="text" class="form-control" id="pay_amount" name="pay_amount">
                </div>
                <div class="form-group">
                    <label for="time_from_timesheet_hrs">Time from Time Sheet Hrs</label>
                    <input type="text" class="form-control" id="time_from_timesheet_hrs" name="time_from_timesheet_hrs">
                </div>
            </div>
        </div>
        
        
        {{-- div end --}}

        <br>
        <p class="card-description">Pay Mode</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="pay_reminder">Pay Reminder</label>
                    <input type="text" class="form-control" id="pay_reminder" name="pay_reminder">
                </div>
                <div class="form-group">
                    <label for="pay_history">Pay History</label>
                    <input type="text" class="form-control" id="pay_history" name="pay_history">
                </div>
                <div class="form-group">
                    <label for="benefits">Benefits</label>
                    <input type="text" class="form-control" id="benefits" name="benefits">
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

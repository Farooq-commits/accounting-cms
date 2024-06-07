@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->

      <!-- header -->

      {{-- check if user is Admin or not --}}
      @php
        $isAdmin = auth()->check() && auth()->user()->type === 'Admin';
        @endphp

        @if ($isAdmin)
            <div class="page-header">
                <h3 class="page-title"></h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <button type="button" class="btn btn-info btn-icon-text"
                                onclick="window.location.href='{{ URL::to('Employee/Freelancer/ContractorInfo/View') }}';">
                            <i class="mdi mdi-plus-circle-outline"></i>
                            View Employee/Freelancer/Contractor Info
                        </button>
                    </ol>
                </nav>
            </div>
        @else
            <!-- You can optionally display a disabled button or any other message here -->
        @endif


      <!-- header end -->

     
      

<!-- form start -->
<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Employee/Freelancer/ Contractor Info</h4>
                    <p class="card-description"> Details </p>

                    
                    <form action="{{ url('Employee/Freelancer/ContractorInfo')}}" method="POST">
                        @csrf

                        @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
                    @endif

                       
                        <div class="row" style="margin-left: 10px;">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Corporate_Law" id="defaultCheck2">
                                    <label class="form-check-label" for="defaultCheck2">Corporate Law</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Tax_Accountant" id="defaultCheck3">
                                    <label class="form-check-label" for="defaultCheck3">Tax-Accountant</label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Life_Insurance" id="defaultCheck5">
                                    <label class="form-check-label" for="defaultCheck5">Life Insurance</label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Non_Life_Insurance" id="defaultCheck6">
                                    <label class="form-check-label" for="defaultCheck6">Non-Life Insurance</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="WordPress" id="defaultCheck7">
                                    <label class="form-check-label" for="defaultCheck7">WordPress</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="PHP_Laravel" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">PHP/Laravel</label>
                                </div>

                                 <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="MySQL" id="defaultCheck5">
                                    <label class="form-check-label" for="defaultCheck5">MySQL</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Python_Django" id="defaultCheck6">
                                    <label class="form-check-label" for="defaultCheck6">Python/Django</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="MERN" id="defaultCheck7">
                                    <label class="form-check-label" for="defaultCheck7">MERN</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="MEAN" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">MEAN</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="OnpageSEO" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Onpage SEO</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="OffPageSEO" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">OffPage SEO</label>
                                </div>
                            </div>


                            <div class="col-md-6">

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="TechnicalSEO" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Technical SEO</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="ContentWriter" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Content Writer</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="SocialMedia" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Social Media</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="GraphicDesigner" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Graphic Designer</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="VirtualAssitant" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Virtual Assitant</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="CustomerSupport" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Customer Support</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Sales" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Sales</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Telemarketing" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Telemarketing</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Model" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Model</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Actress" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Actor/Actress</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="Videographer" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Videographer</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"  name="VideoAnimation" id="defaultCheck8">
                                    <label class="form-check-label" for="defaultCheck8">Video Animation</label>
                                </div>
                                
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name" >Full Name:</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="cnic_number">CNIC Number/NTN:</label>
                                    <input class="form-control" id="cnic_number" type="number" name="cnic_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="business_name">Business Name (if any):</label>
                                    <input type="text" class="form-control" id="business_name" name="business_name" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ntn">Fiverr ID if any:</label>
                                    <input type="text" class="form-control" id="FiverrID" name="FiverrID" required>
                                </div>
                                <div class="form-group">
                                    <label for="cnic_number">Website if any:</label>
                                    <input type="text" class="form-control" id="Website" name="Website">
                                </div>
                                <div class="form-group">
                                    <label for="full_name">Linkedin ID:</label>
                                    <input type="text" class="form-control" id="LinkedinID" name="LinkedinID">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name">Phone Number:</label>
                                    <input type="number" class="form-control" id="full_name" name="PhoneNumber" required>
                                </div>

                                <div class="form-group">
                                    <label for="business_name">Email:</label>
                                    <input type="text" class="form-control" id="Email" name="Email" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                
                                
                                <div class="form-group">
                                    <label for="cnic_number">Facebook ID:</label>
                                    <input type="text" class="form-control" id="FacebookID" name="FacebookID">
                                </div>
                            </div>
                        </div>
                        
                        <p>Type Of Work.</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="project_type">Please choose an option</label>
                                    <select class="form-control" id="project_type" name="project_type" onchange="toggleOptions()">
                                        <option value="Commission">Commission</option>
                                        <option value="Freelancer">Freelancer</option>
                                        <option value="PartTime">Part Time</option>
                                        <option value="FullTime">Full Time</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="cnic_number">Minimum Hourly Rate:</label>
                                    <input type="number" class="form-control" id="MinimumHourlyRate" name="MinimumHourlyRate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="business_name">Minimum Daily Rate:</label>
                                    <input type="number" class="form-control" id="MinimumDailyRate" name="MinimumDailyRate" required>
                                </div>
                                <div class="form-group">
                                    <label for="ntn">Minimum Monthly Salary:</label>
                                    <input type="number" class="form-control" id="MinimumMonthlySalary" name="MinimumMonthlySalary" required>
                                </div>
                            </div>
                        </div>
                        
                        <br>

                        <p>Not for Freelancers</p>
                        <p>Employment history in Details</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cnic_number">Company Name:</label>
                                    <input type="text" class="form-control" id="CompanyName" name="CompanyName" >
                                </div>
                                <div class="form-group">
                                    <label for="ntn">Salary:</label>
                                    <input type="number" class="form-control" id="Salary" name="Salary" >
                                </div>
                                <div class="form-group">
                                    <label for="ntn">Ending Date:</label>
                                    <input type="date" class="form-control" id="EndingDate" name="EndingDate" >
                                </div>
                                <div class="form-group">
                                    <label for="ntn">Manager Phone Number:</label>
                                    <input type="number" class="form-control" id="ManagerPhoneNumber" name="ManagerPhoneNumber" >
                                </div>
                                <div class="form-group">
                                    <label for="about-yourself">You want to say anything about yourself?</label>
                                    <textarea class="form-control" id="about-yourself" name="about_yourself" rows="4"></textarea>
                                </div>
                                
                                
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="business_name">Job Title:</label>
                                    <input type="text" class="form-control" id="business_name" name="JobTitle">
                                </div>
                                <div class="form-group">
                                    <label for="ntn">Starting Date:</label>
                                    <input type="date" class="form-control" id="ntn" name="StartingDate">
                                </div>
                                <div class="form-group">
                                    <label for="ntn">Reason for leaving:</label>
                                    <input type="text" class="form-control" id="ntn" name="Reasonforleaving">
                                </div>

                                <div class="form-group">
                                    <label for="other-job-experience-1">Do you have any other job experience?</label>
                                    <div>
                                        <input type="radio" id="no-experience-1" name="other_job_experience" value="No">
                                        <label for="no-experience-1">No</label>
                                        
                                        <input style="margin-left: 10px;" type="radio" id="yes-experience-1" name="other_job_experience" value="Yes">
                                        <label for="yes-experience-1">Yes</label>
                                    </div>
                                </div>
                                    
                                
                                <div id="additional-job-experience-fields-1" style="display: none;">
                                    <div class="form-group">
                                        <label for="company-name-1">Company Name:</label>
                                        <input type="text" class="form-control" id="CompanyName1" name="CompanyName" >
                                    </div>
                                    <div class="form-group">
                                        <label for="jobtitle-1">Job Title:</label>
                                        <input type="text" class="form-control" id="JobTitle" name="JobTitle1" >
                                    </div>
                                    <div class="form-group">
                                        <label for="salary-1">Salary:</label>
                                        <input type="number" class="form-control" id="Salary1" name="Salary1" >
                                    </div>
                                    <div class="form-group">
                                        <label for="start-date-1">Starting Date:</label>
                                        <input type="date" class="form-control" id="StartingDate" name="StartingDate1" >
                                    </div>
                                    <div class="form-group">
                                        <label for="ending-date-1">Ending Date:</label>
                                        <input type="date" class="form-control" id="EndingDate1" name="EndingDate1" >
                                    </div>
                                    <div class="form-group">
                                        <label for="reason-for-leaving">Reason For Leaving:</label>
                                        <input type="text" class="form-control" id="ReasonForLeaving" name="ReasonForLeaving1" >
                                    </div>
                                    <div class="form-group">
                                        <label for="manager-phone-number-1">Manager Phone Number:</label>
                                        <input type="number" class="form-control" id="ManagerPhoneNumber1" name="ManagerPhoneNumber1">
                                    </div>
                                    {{--Dummy for push  --}}
                                    <div class="form-group">
                                        <label for="other-job-experience-1">Do you have any other job experience?</label>
                                        <div>
                                            <input type="radio" id="no-experience-2" name="other_job_experience_01" value="No">
                                            <label for="no-experience-2">No</label>
                                            <input style="margin-left: 10px;" type="radio" id="yes-experience-2" name="other_job_experience_01" value="Yes">
                                            <label for="yes-experience-2">Yes</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div id="additional-job-experience-fields-2" style="display: none;">
                                    <div class="form-group">
                                        <label for="company-name-2">Company Name:</label>
                                        <input type="text" class="form-control" id="CompanyName2" name="CompanyName2">
                                    </div>
                                    <div class="form-group">
                                        <label for="jobtitle-2">Job Title:</label>
                                        <input type="text" class="form-control" id="JobTitle2" name="JobTitle2">
                                    </div>
                                    <div class="form-group">
                                        <label for="salary-2">Salary:</label>
                                        <input type="number" class="form-control" id="Salary2" name="Salary2">
                                    </div>
                                    <div class="form-group">
                                        <label for="start-date-2">Starting Date:</label>
                                        <input type="date" class="form-control" id="StartingDate2" name="StartingDate2">
                                    </div>
                                    <div class="form-group">
                                        <label for="ending-date-2">Ending Date:</label>
                                        <input type="date" class="form-control" id="EndingDate2" name="EndingDate2">
                                    </div>
                                    <div class="form-group">
                                        <label for="reason-for-leaving-2">Reason For Leaving:</label>
                                        <input type="text" class="form-control" id="ReasonForLeaving2" name="ReasonForLeaving2">
                                    </div>
                                    <div class="form-group">
                                        <label for="manager-phone-number-2">Manager Phone Number:</label>
                                        <input type="number" class="form-control" id="ManagerPhoneNumber2" name="ManagerPhoneNumber2">
                                    </div>
                                </div>
                                    

                                <div class="form-group">
                                    <label for="about-yourself">Referred By</label>
                                    <textarea class="form-control" id="about-yourself" name="ReferredBy" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-sm mr-2">Apply Now</button>
                        </div>

                    
                    </form>
                    
                    {{-- div rate end --}}
                    
                </div>
            </div>
        </div>


<script>
    $(document).ready(function(){
        var isFirstTimeYesClicked = true;

        // Experience 1 Yes
        $('#yes-experience-1').click(function(){
            if (isFirstTimeYesClicked) {
                $('#additional-job-experience-fields-1').show();
                isFirstTimeYesClicked = true;
            } else {
                $('#additional-job-experience-fields-1').show();
                $('#additional-job-experience-fields-2').hide();
                $('#yes-experience-2').parent().show();
                $('#no-experience-2').parent().show();
            }
        });

        // Experience 2 Yes
        $('#yes-experience-2').click(function(){
            if (isFirstTimeYesClicked) {
                $('#additional-job-experience-fields-2').show();
                isFirstTimeYesClicked = true;
            } else {
                $('#additional-job-experience-fields-1').show();
                $('#additional-job-experience-fields-2').show();
                $('#yes-experience-1').parent().show();
                $('#no-experience-1').parent().show();
            }
        });
        
        // Experience 1 No
        $('#no-experience-1').click(function(){
            if (isFirstTimeYesClicked) {
                $('#additional-job-experience-fields-2').hide();
                $('#additional-job-experience-fields-1').hide();
                isFirstTimeYesClicked = false;
            } else {
                $('#additional-job-experience-fields-1').hide();
                $('#additional-job-experience-fields-2').hide();
                // $('#yes-experience-1').parent().show();
                // $('#no-experience-1').parent().show();
            }
        });

        // Experience 1 No
        $('#no-experience-2').click(function(){
                $('#additional-job-experience-fields-2').hide();
                // isFirstTimeYesClicked = false;
                $('#yes-experience-2').parent().show();
                $('#no-experience-2').parent().show();
        });
    });
</script>


<!-- Add jQuery library (if not already added) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    // Function to validate email format
    function isValidEmail(email) {
        var emailRegex = /^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/;
        return emailRegex.test(email);
    }

    // Event listener for input field
    $('#Email').on('input', function() {
        var email = $(this).val();
        if (!isValidEmail(email)) {
            // If email is not valid, show error message
            $(this).addClass('is-invalid');
            $(this).removeClass('is-valid');
            $(this).siblings('.invalid-feedback').text('Please enter a valid email address.');
        } else {
            // If email is valid, remove error message
            $(this).removeClass('is-invalid');
            $(this).addClass('is-valid');
            $(this).siblings('.invalid-feedback').text('');
        }
    });
});
</script>

            
@endsection



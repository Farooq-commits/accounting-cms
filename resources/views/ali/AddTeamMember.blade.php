@extends('admin_frontend.master')
@section('content')

<style>
    /* Style the dropdown button */
.btn-secondary {
    background-color: #007bff;
    border-color: #007bff;
}

/* Style the dropdown menu items */
.dropdown-menu a {
    color: #ffffff;
}

/* Add hover effect to dropdown links */
.dropdown-menu a:hover {
    background-color: #007bff;
    color: #fff;
}

/* Set width of the dropdown menu */
.dropdown-menu {
    min-width: 150px;
}
.custom-dropdown {
    /* Add your custom styles here */
    /* For example: */
    width: 200px;
    margin-bottom: 10px;
}

.custom-select {
    /* Customize the appearance of the select element */
    /* For example: */
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 8px;
    color: #333;
}



</style>
<div class="content-wrapper">
    <form action="{{ url('AddTeamMember')}}" method="POST" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-info btn-icon-text" onclick="window.location.href='view';">
                    <i class="mdi mdi-plus-circle-outline"></i> View Team Members
                </button>
            </div>
            
    
            <h4 class="card-title">Team Member Sheet </h4>

            @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
                @endif
          
             @if($errors->has('image'))
            <div class="alert alert-danger">
                {{ $errors->first('image') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif


<div class="row">

    {{-- <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr>
                   
                    <td><button type="button" class="btn btn-primary">Task Sheet</button></td>
                    <td><button type="button" class="btn btn-primary">Activity History</button></td>
                    <td><button type="button" class="btn btn-primary">Payment History</button></td>
                    <td><button type="button" class="btn btn-primary">Task History</button></td>
                    <td><button type="button" class="btn btn-primary">Reminder</button></td>
                </tr>
            </tbody>
        </table>
    </div> --}}

    <div class="form-group col">
        <label for="user_id">Link User *</label>
        <select class="form-control" id="user_id" name="user_id">
            @foreach ($user as $User)
            <option value="{{ $User->id }}" >{{ $User->name}}</option>
            @endforeach
        </select>
    </div>

    <input type="file" name="image" class="form-control" >
<br><br>
    

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    
                    <th>Member Type</th>
                    <th>Salary</th>
                    <th>Skills</th>
                </tr>
            </thead>
            <tbody>
                <tr>

                   <td>
                    <div class="form-group">
                        <label for="status">Status:</label>
                        <select class="form-control" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    </td>
                    
                    
                    <td>
                        <div class="form-group">
                            <label for="salary_type">Salary Type:</label>
                            <select required class="form-control" name="salary_type">
                                <option value="Salary">Salary</option>
                                <option value="Intern">Intern</option>
                                <option value="Trainee">Trainee</option>
                                <option value="Salary plus Commission">Salary plus Commission</option>
                                <option value="Commission Only">Commission Only</option>
                                <option value="Flat Rate by Project">Flat Rate by Project</option>
                                <option value="Freelancer">Freelancer</option>
                            </select>
                        </div>
                        
                    </td>
                    <td><input type="checkbox" value="1" name="Extra3" class="form-controll"> <span style="margin-left: 10px;">Corporate Law</span> </td>


                </tr>
                <tr>
                    <td>Start Date *</td>
                    <td><input type="date" required name="start_date" class="form-control">
                    </td>
                    <td><input type="checkbox" value="1" name="Tax_Accountant" class="form-controll"> <span style="margin-left: 10px;">Tax-Accountant</span> </td>
                </tr>
                <tr>
                    <td>First Name *</td>
                    <td> <input type="text" required  name="First_Name" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Extra2" class="form-controll"> <span style="margin-left: 10px;">Employee Benefits</span></td>


                </tr>
                <tr>
                    <td>Middle Name</td>
                    <td> <input type="text"  name="Middle_Name" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Life_Insurance" class="form-controll"> <span style="margin-left: 10px;">Life Insurance</span> </td>
                </tr>
                <tr>
                    <td>Surname *</td>
                    <td> <input type="text" required name="Surname" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Non_Life_Insurance" class="form-controll"> <span style="margin-left: 10px;"> Non_LifeInsurance </span></td>

                </tr>

                <tr>
                    <td>Company Name (if any)</td>
                    <td> <input type="text"  name="Company_Name" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="PHP_Laravel" class="form-controll"> <span style="margin-left: 10px;">PHP Laravel</span></td>
                </tr>

                <tr>
                    <td>CNIC / NTN</td>
                    <td><input type="number"  name="CNIC_NTN" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="MySQL" class="form-controll"> <span style="margin-left: 10px;">MySQL</span></td>
                </tr>
                <tr>
                    <td>Cell</td>
                    <td><input type="number"  name="Cell" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="On_Page_SEO" class="form-controll"> <span style="margin-left: 10px;">On Page SEO</span></td>
                </tr>
                <tr>
                    <td>Email *</td>
                    <td> <input type="text" required name="Email" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Off_Page_SEO" class="form-controll"> <span style="margin-left: 10px;">Off Page SEO</span></td>
                </tr>
                <tr>
                    <td>Address Line 1</td>
                    <td> <input type="text"  name="Address_Line_1" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Technical_SEO" class="form-controll"> <span style="margin-left: 10px;">Technical SEO</span></td>
                </tr>
                <tr>
                    <td>Address Line 2</td>
                    <td> <input type="text"  name="Address_Line_2" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="PPC" class="form-controll"> <span style="margin-left: 10px;">PPC</span></td>
                </tr>
                <tr>
                    <td>City</td>
                    <td> <input type="text"  name="City" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Wordpress" class="form-controll"> <span style="margin-left: 10px;">Wordpress</span></td>

                    {{-- <td></td> --}}
                </tr>
                <tr>
                    <td>Province</td>
                    <td> <input type="text"  name="Province" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Content_Writer" class="form-controll"> <span style="margin-left: 10px;">Content Writer</span></td>
                </tr>
                <tr>
                    <td>Notes</td>
                    <td colspan="1">
                        <textarea class="form-control" name="Notes" rows="3"></textarea>
                    </td>
                    <td>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="Social_Media" id="defaultCheck14">
                            <label class="form-check-label" for="defaultCheck14">Social Media</label>
                        </div>
                    
                    </td>
                </tr>
                <tr>
                    <td>Employee ID</td>
                    <td> <input type="number"  name="EmployeeID" class="form-control"></td>
                    {{-- <td><p>r</p></td> --}}
                    <td> <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="Graphic_Designer" id="defaultCheck15">
                            <label class="form-check-label" for="defaultCheck15">Graphic Designer</label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Employee Job Dept</td>
                    <td> <input type="text"  name="EmployeeJobDept" class="form-control"></td>
                    <td><p></p></td>
                </tr>
                <tr>
                    <td>Employee Bank Name</td>
                    <td> <input type="text"  name="EmployeeBankName" class="form-control"></td>
                    <td><p></p></td>
                </tr>
                <tr>
                    <td>Employee Bank Account Number</td>
                    <td> <input type="number"  name="EmployeeAccount" class="form-control"></td>
                    <td><p></p></td>
                </tr>
                <tr>
                    <td>Employee IBAN</td>
                    <td> <input type="number"  name="EmployeeIBAN" class="form-control"></td>
                    <td><p></p></td>
                </tr>
            </tbody>
        </table>
    </div>

    
        <div class="card">

          {{-- <div class="card-header">
            Additional Employe Benefits
          </div> --}}
          
          <div class="card-body">
            <div style="overflow-x: auto;">
            

            {{-- <table style="min-width: 600px;" class="table table-bordered">
              <thead class="thead-light">
                <tr>
                  <th scope="col">Type of Benefit</th>
                  <th scope="col"></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Bonus</td>
                  <td>
                      <input type="number" name="Bonus" class="form-control bonus" placeholder="Enter calculation method for Bonus">
                    </td>
=                </tr>
                <tr>
                    <td>Commission</td>
                    <td>
                        <input type="number" name="Commission" class="form-control commission" placeholder="Enter calculation method for Commission">
                    </td>
=                </tr>
                <tr>
                    <td>Allowance</td>
                    <td>
                        <input type="number" name="Allowance" class="form-control allowance" placeholder="Enter calculation method for Allowance">
                    </td>
=                </tr>
                <tr>
                    <td>Gift</td>
                    <td>
                        <input type="number" name="Gift" class="form-control gift" placeholder="Enter calculation method for Gift">
                    </td>
=                </tr>
                <tr>
                    <td>Flat-Rate With Commision</td>
                    <td>
                        <input type="number" name="flatRateWithCommision" class="form-control gift" placeholder="Enter calculation method for Flat-Rate With Commision">
                    </td>
                </tr>
                </tbody>
            </table> --}}
            
            </div>
    </div>
        </div>



        <div class="card">
          {{-- <div class="card-header">
            Additional Employe Benefits
          </div> --}}
          <div class="card-body">
            <div style="overflow-x: auto;">
                

            {{-- <table style="min-width: 600px;" class="table table-bordered">
              <thead class="thead-light">
                <tr>
                  <th scope="col">Type of Deduction</th>
                  <th scope="col"></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Insurance</td>
                  <td>
                      <input type="number" name="Insurance" class="form-control insurance" placeholder="Enter calculation method for Bonus">
                    </td>
=                </tr>
                <tr>
                    <td colspan="3">Other Deductions</td>
                </tr>
                <tr>
                    <td>Employer PF</td>
                    <td>
                        <input type="number" name="EmployerPF" class="form-control employer-pf" placeholder="Enter calculation method for Allowance">
                    </td>
                </tr>
                <tr>
                    <td>Gratuity</td>
                    <td>
                        <input type="text" name="Gratuity" class="form-control gratuity" placeholder="Enter calculation method for Gift">
                    </td>
=                </tr>
                <tr>
                    <td>Income Tax</td>
                    <td>
                        <input type="number" name="IncomeTax" class="form-control gratuity" placeholder="Enter calculation method for Income Tax">
                    </td>
                </tr>
                <tr>
                    <td>Add Pension</td>
                    <td>
                        <input type="number" name="addPension" class="form-control gratuity" placeholder="Enter calculation method for Add Pension">
                    </td>
                </tr>
                 </tbody>
            </table> --}}


            </div>
    </div>
        </div>

    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Monthly Rate *</th>
                    <th> Weekly Hours *</th>
                    <th> Monthly Hours</th>
                    <th>Hourly Rate</th>
                    <th>Overtime Rate</th>
                    <th>Weekly Rate</th>
                    <th>Annual Rate</th>




                    {{-- <th>Overtime Payment</th> --}}
                    {{-- <th>Weekly Salary</th> --}}
                    {{-- <th>Extra Hours</th> --}}
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" required name="Monthly_Rate" class="form-control monthly-rate"></td>
                    <td><input type="text" required name="Total_Weekly_Hours" class="form-control total-weekly-hours"></td>
                    <td><input type="text" required name="Minimum_Monthly_Hours" class="form-control total-monthly-hours"></td>
                    <td><input type="text" required name="Hourly_Rate" class="form-control hourly-rate"></td>
                    <td><input type="text" required name="Hourly_Over_Time_Rate" class="form-control hourly-overtime-rate"></td>
                    <td><input type="text" required name="Weekly_Salary" class="form-control weekly-salary"></td>
                    <td><input type="text" required name="Annual_Rate" class="form-control annual-rate"></td>

                    {{-- <td></td> --}}
                    {{-- <td></td> --}}
                        <input hidden type="text" value="Nan" name="Minimum_Weekly_Hours" class="form-control weekly-salary">
                        {{-- <input type="text" required name="Overtime Payment" class="form-control overtime-payment"> --}}
                        {{-- <input type="text" required name="Extra_Hours" class="form-control extra-hours"> --}}
                    
                    {{-- <td></td> --}}
                </tr>
            </tbody>
        </table>
    </div>
    
</div>
{{-- row div end --}}
</div>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary btn-sm mr-2">Submit Form</button>
</div>
</form>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.form-control').on('input', function() {
        var totalWeeklyHours = parseFloat($('.total-weekly-hours').val());
        var totalMonthlyHours = parseFloat($('.total-monthly-hours').val());
        var extraHours = parseFloat($('.extra-hours').val());

        // Check if either Total Weekly Hours or Total Monthly Hours are empty
        if (isNaN(totalWeeklyHours) && isNaN(totalMonthlyHours)) {
            // Reset other fields if both Total Weekly Hours and Total Monthly Hours are empty
            $('.hourly-rate, .weekly-salary, .annual-rate, .hourly-overtime-rate, .total-monthly-hours').val('');
            
            // Show alert message
            $('.alert').show();
        } else {
            // Hide alert message
            $('.alert').hide();

            // Get the hours per week from the input field
            var hoursPerWeek = parseFloat($('.total-weekly-hours').val());

            // Perform calculations only if at least one of the fields is filled
            var monthlyRate = parseFloat($('.monthly-rate').val());
            var hourlyRate = monthlyRate / (4.33 * hoursPerWeek); // Get hours per week dynamically
            var weeklySalary = monthlyRate / 4.33;
            var annualRate = monthlyRate * 12;
            var hourlyOvertimeRate = hourlyRate * 1.5;
            var totalHoursAMonth = totalWeeklyHours * 4.33;
            var overtimeHours = extraHours; // Calculate overtime hours (if any)

            // Calculate pay for extra hours with overtime rate
            var extraHoursRate = extraHours * hourlyRate * 1.5;

            // If extra hours are not specified, calculate overtime payment based on total overtime hours
            // if(extraHours === "") {
                overtimePayment = overtimeHours * hourlyRate * 1.5;
            // }

            // Calculate total monthly payment including extra hours
            var totalMonthlyPayment = monthlyRate + extraHoursRate;


            // overtime-payment
            $('.overtime-payment').val(overtimePayment.toFixed(2));
            

            $('.hourly-rate').val(hourlyRate.toFixed(2));
            $('.weekly-salary').val(weeklySalary.toFixed(2));
            $('.annual-rate').val(annualRate.toFixed(2));
            $('.hourly-overtime-rate').val(hourlyOvertimeRate.toFixed(2));
            $('.total-monthly-hours').val(totalHoursAMonth.toFixed(2));

            // Display total monthly payment including extra hours and overtime payment
            $('.total-monthly-payment').text(totalMonthlyPayment.toFixed(2));
            $('.overtime-payment').text(overtimePayment.toFixed(2));
        }
    });
});
</script>


<div class="alert alert-danger" style="display: none;">
    Please enter a value for either Total Weekly Hours or Total Monthly Hours.
</div>
{{-- <div>Total Monthly Payment (including extra hours): <span class="total-monthly-payment"></span></div>
<div>Over Time Payment: <span class="overtime-payment"></span></div> --}}
    


<script>
    $(document).ready(function() {
        function calculateAndDisplayResult() {
            var monthlyRate = parseFloat($('.monthly-rate').val());

            var bonus = parseFloat($('.bonus').val());
            if (!isNaN(monthlyRate) && !isNaN(bonus)) {
                $('#Bonus').text(monthlyRate * bonus);
            } else {
                $('#Bonus').text('');
            }

            var commission = parseFloat($('.commission').val());
            if (!isNaN(monthlyRate) && !isNaN(commission)) {
                $('#Commission').text(monthlyRate * commission);
            } else {
                $('#Commission').text('');
            }

            var allowance = parseFloat($('.allowance').val());
            if (!isNaN(monthlyRate) && !isNaN(allowance)) {
                $('#Allowance').text(monthlyRate * allowance);
            } else {
                $('#Allowance').text('');
            }

            var gift = parseFloat($('.gift').val());
            if (!isNaN(monthlyRate) && !isNaN(gift)) {
                $('#Gift').text(monthlyRate * gift);
            } else {
                $('#Gift').text('');
            }

            var insurance = parseFloat($('.insurance').val());
            if (!isNaN(monthlyRate) && !isNaN(insurance)) {
                $('#Insurance').text(monthlyRate * insurance);
            } else {
                $('#Insurance').text('');
            }

            var employerPF = parseFloat($('.employer-pf').val());
            if (!isNaN(monthlyRate) && !isNaN(employerPF)) {
                $('#EmployerPF').text(monthlyRate * employerPF);
            } else {
                $('#EmployerPF').text('');
            }

        }

        $('.monthly-rate, .bonus, .commission, .allowance, .gift, .insurance, .employer-pf').on('input', function() {
            calculateAndDisplayResult();
        });
    });
</script>
    
    

@endsection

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
    <form action="{{ url('UpdateTeamMember/' . $teamMember->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title">Edit Team Member Sheet</h4>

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


<div class="row">

    {{-- <div class="form-group col">
        <label for="user_id">Link User</label>
        <select class="form-control" id="user_id" name="user_id">
            @foreach ($user as $User)
            <option value="{{ $User->id }}" >{{ $User->name}}</option>
            @endforeach
        </select>
    </div> --}}


    <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                {{-- <tr>
                    <input type="file" name="image" class="form-control">
                    <td><button type="button" class="btn btn-primary">Task Sheet</button></td>
                    <td><button type="button" class="btn btn-primary">Activity History</button></td>
                    <td><button type="button" class="btn btn-primary">Payment History</button></td>
                    <td><button type="button" class="btn btn-primary">Task History</button></td>
                    <td><button type="button" class="btn btn-primary">Reminder</button></td>
                </tr> --}}
            </tbody>
        </table>
    </div>
    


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
                                <option value="1" {{ $teamMember->status === 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $teamMember->status === 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="form-group">
                            <label for="salary_type">Salary Type:</label>
                            <select class="form-control" name="salary_type">
                                <option value="Salary" {{ $teamMember->salary_type === "Salary" ? 'selected' : '' }}>Salary</option>
                                <option value="Intern" {{ $teamMember->salary_type === "Intern" ? 'selected' : '' }}>Intern</option>
                                <option value="Trainee" {{ $teamMember->salary_type === "Trainee" ? 'selected' : '' }}>Trainee</option>
                                <option value="Salary plus Commission" {{ $teamMember->salary_type === "Salary plus Commission" ? 'selected' : '' }}>Salary plus Commission</option>
                                <option value="Commission Only" {{ $teamMember->salary_type === "Commission Only" ? 'selected' : '' }}>Commission Only</option>
                                <option value="Flat Rate by Project" {{ $teamMember->salary_type === "Flat Rate by Project" ? 'selected' : '' }}>Flat Rate by Project</option>
                                <option value="Freelancer" {{ $teamMember->salary_type === "Freelancer" ? 'selected' : '' }}>Freelancer</option>
                            </select>
                        </div>
                    </td>
                    {{-- <td>Skills</td> --}}
                    <td><input type="checkbox" value="1" name="Extra3" {{ $teamMember->Extra3 == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Corporate Law</span> <br>
                    <input type="checkbox" value="1" name="Tax_Accountant" {{ $teamMember->Tax_Accountant == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Tax-Accountant</span> 
                    </td>


                </tr>
                <tr>
                    <td>Start Date</td>
                    <td><input  name="start_date" class="form-control" value="{{ $teamMember->start_date }}"></td>
                    <td><input type="checkbox" value="1" name="Extra2" {{ $teamMember->Extra2 == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Employee Benefits</span></td>

                </tr>
                <tr>
                    <td>First Name</td>
                    <td> <input type="text" name="First_Name" value="{{ $teamMember->First_Name }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Life_Insurance" {{ $teamMember->Life_Insurance == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Life Insurance</span> </td>
                </tr>
                <tr>
                    <td>Middle Name</td>
                    <td> <input type="text" name="Middle_Name" value="{{ $teamMember->Middle_Name }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Non_Life_Insurance" {{ $teamMember->Non_Life_Insurance == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Non-Life Insurance</span></td>
                </tr>
                <tr>
                    <td>Surname</td>
                    <td> <input type="text" name="Surname" value="{{ $teamMember->Surname }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Wordpress" {{ $teamMember->Wordpress == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Wordpress</span></td>
                </tr>
                <tr>
                    <td>Company Name (if any)</td>
                    <td> <input type="text" name="Company_Name" value="{{ $teamMember->Company_Name }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="PHP_Laravel" {{ $teamMember->PHP_Laravel == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">PHP Laravel</span></td>
                </tr>
                <tr>
                    <td>CNIC / NTN</td>
                    <td><input type="number" name="CNIC_NTN" value="{{ $teamMember->CNIC_NTN }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="MySQL" {{ $teamMember->MySQL == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">MySQL</span></td>
                </tr>
                <tr>
                    <td>Cell</td>
                    <td><input type="number" name="Cell" value="{{ $teamMember->Cell }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="On_Page_SEO" {{ $teamMember->On_Page_SEO == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">On Page SEO</span></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td> <input type="text" name="Email" value="{{ $teamMember->Email }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Off_Page_SEO" {{ $teamMember->Off_Page_SEO == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Off Page SEO</span></td>
                </tr>
                <tr>
                    <td>Address Line 1</td>
                    <td> <input type="text" name="Address_Line_1" value="{{ $teamMember->Address_Line_1 }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Technical_SEO" {{ $teamMember->Technical_SEO == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Technical SEO</span></td>
                </tr>
                <tr>
                    <td>Address Line 2</td>
                    <td> <input type="text" name="Address_Line_2" value="{{ $teamMember->Address_Line_2 }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="PPC" {{ $teamMember->PPC == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">PPC</span></td>
                </tr>
                <tr>
                    <td>City</td>
                    <td> <input type="text" name="City" value="{{ $teamMember->City }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Non_Life_Insurance" {{ $teamMember->Non_Life_Insurance == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Non-Life Insurance</span></td>


                </tr>
                <tr>
                    <td>Province</td>
                    <td> <input type="text" name="Province" value="{{ $teamMember->Province }}" class="form-control"></td>
                    <td><input type="checkbox" value="1" name="Content_Writer" {{ $teamMember->Content_Writer == 1 ? 'checked' : '' }} class="form-controll"> <span style="margin-left: 10px;">Content Writer</span></td>
                </tr>
                <tr>
                    <td>Notes</td>
                    <td colspan="1">
                        <textarea class="form-control" name="Notes" rows="3">{{ $teamMember->Notes }}</textarea>
                    </td>
                    <td>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" {{ $teamMember->Social_Media == 1 ? 'checked' : '' }} name="Social_Media"  id="defaultCheck14">
                            <label class="form-check-label" for="defaultCheck14">Social Media</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" {{ $teamMember->Graphic_Designer == 1 ? 'checked' : '' }} value="1" name="Graphic_Designer" id="defaultCheck15">
                            <label class="form-check-label" for="defaultCheck15">Graphic Designer</label>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
    
    
    

    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    {{-- <th>Hourly Rate</th>
                    <th>Monthly Rate</th>
                    <th>Annual Rate</th>
                    <th>Hourly Over Time Rate</th>
                    <th>Minimum Weekly Hours</th>
                    <th>Minimum Monthly Hours</th> --}}

                    <th>Monthly Rate</th>
                    <th> Weekly Hours</th>
                    <th> Monthly Hours</th>
                    <th>Hourly Rate</th>
                    <th>Overtime Rate</th>
                    <th>Weekly Rate</th>
                    <th>Annual Rate</th>


                </tr>
            </thead>
            <tbody>
                <tr>
                    {{-- <td><input type="number" name="Hourly_Rate" value="{{ $Rate->Hourly_Rate ?? '' }}" class="form-control"></td>
                    <td><input type="number" name="Monthly_Rate" value="{{ $Rate->Monthly_Rate ?? ''}}" class="form-control"></td>
                    <td><input type="number" name="Annual_Rate" value="{{ $Rate->Annual_Rate ?? '' }}" class="form-control"></td>
                    <td><input type="number" name="Hourly_Over_Time_Rate" value="{{ $Rate->Hourly_Over_Time_Rate ?? ''}}" class="form-control"></td>
                    <td><input type="number" name="Minimum_Weekly_Hours" value="{{ $Rate->Minimum_Weekly_Hours ?? '' }}" class="form-control"></td>
                    <td><input type="number" name="Minimum_Monthly_Hours" value="{{ $Rate->Minimum_Monthly_Hours ?? '' }}" class="form-control"></td> --}}


                    <td><input type="text" value="{{ $Rate->Monthly_Rate ?? '' }}"  name="Monthly_Rate" class="form-control monthly-rate"></td>
                    <td><input type="text" value="{{ $Rate->Total_Weekly_Hours ?? '' }}"  name="Total_Weekly_Hours" class="form-control total-weekly-hours"></td>
                    <td><input type="text" value="{{ $Rate->Minimum_Monthly_Hours ?? '' }}"  name="Minimum_Monthly_Hours" class="form-control total-monthly-hours"></td>
                    <td><input type="text" value="{{ $Rate->Hourly_Rate ?? '' }}"  name="Hourly_Rate" class="form-control hourly-rate"></td>
                    <td><input type="text" value="{{ $Rate->Hourly_Over_Time_Rate ?? '' }}"  name="Hourly_Over_Time_Rate" class="form-control hourly-overtime-rate"></td>
                    <td><input type="text" value="{{ $Rate->Weekly_Salary ?? '' }}"  name="Weekly_Salary" class="form-control weekly-salary"></td>
                    <td><input type="text" value="{{ $Rate->Annual_Rate ?? '' }}"  name="Annual_Rate" class="form-control annual-rate"></td>

                    <input hidden type="text" value="Nan" name="Minimum_Weekly_Hours" class="form-control weekly-salary">

                </tr>
            </tbody>
        </table>
    </div>
    
    
    
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    {{-- <th>Pay Period</th>
                    <th>From Calendar</th>
                    <th>To Calendar</th>
                    <th>Date</th>
                    <th>Login</th>
                    <th>Logout</th>
                    <th>Total Today</th>
                    <th>Total Pay Period</th> --}}
                </tr>
            </thead>
            <tbody>
                {{-- <tr>
                    <td>
                        <div class="custom-dropdown">
                            <select class="custom-select" name="selectPeriod" id="selectPeriod">
                                <option value="default" {{ $PayPeriod->selectPeriod === "default" ? 'selected' : '' }}>Select an option</option>
                                <option value="annual" {{ $PayPeriod->selectPeriod === "annual" ? 'selected' : '' }}>Annual</option>
                                <option value="by_annually" {{ $PayPeriod->selectPeriod === "by_annually" ? 'selected' : '' }}>By Annually</option>
                                <option value="monthly" {{ $PayPeriod->selectPeriod === "monthly" ? 'selected' : '' }}>Monthly</option>
                                <option value="by_monthly" {{ $PayPeriod->selectPeriod === "by_monthly" ? 'selected' : '' }}>By Monthly</option>
                                <option value="weekly" {{ $PayPeriod->selectPeriod === "weekly" ? 'selected' : '' }}>Weekly</option>
                                <option value="pay_period" {{ $PayPeriod->selectPeriod === "pay_period" ? 'selected' : '' }}>Pay Period</option>
                            </select>
                        </div>
                    </td>
                    <td><input type="date" name="From_Calendar" class="form-control" value="{{ $PayPeriod->From_Calendar }}"></td>
                    <td><input type="date" name="To_Calendar" class="form-control" value="{{ $PayPeriod->To_Calendar }}"></td>
                    <td><input type="date" name="Date" class="form-control" value="{{ $PayPeriod->Date }}"></td>
                    <td><input type="time" name="Login" class="form-control" value="{{ $PayPeriod->Login }}"></td>
                    <td><input type="time" name="Logout" class="form-control" value="{{ $PayPeriod->Logout }}"></td>
                    <td><input type="number" name="Total_Today" class="form-control" value="{{ $PayPeriod->Total_Today }}"></td>
                    <td><input type="number" name="Total_Pay_Period" class="form-control" value="{{ $PayPeriod->Total_Pay_Period }}"></td>
                </tr> --}}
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

<script>
    // Update selected option in the button when a dropdown item is clicked
    $('#selectPeriod').on('change', function () {
        var selectedOption = $(this).find(':selected').text();
        $('#selectedOption').text(selectedOption);
    });
</script>

@endsection

@extends('admin_frontend.master')
@section('content')




<div class="content-wrapper">
    <form action="{{ url('HR/Employee')}}" method="POST" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
            @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

            <h4 class="card-title">Employee</h4>

<div class="row">

    <p>Employee Personal Information</p>


    <div class="form-group row">
        <div class="col-md-6">
            <label for="employee_number">Employee Number*</label>
            <input type="text" class="form-control" id="employee_number" name="employee_number" required>
        </div>
        <div class="col-md-6">
            <label for="name">Name*</label>
            <input type="text" class="form-control" id="name" name="employee_name" required>
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="hired_date">Hired Date*</label>
            <input type="date" class="form-control" id="hired_date" name="hired_date" required>
        </div>
        <div class="col-md-6">
            <label for="birthdate">Birthdate</label>
            <input type="date" class="form-control" id="birthdate" name="birthdate">
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="religion">Religion</label>
            <input type="text" class="form-control" id="religion" name="religion">
        </div>
        <div class="col-md-6">
            <label>Gender</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                <label class="form-check-label" for="female">Female</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                <label class="form-check-label" for="male">Male</label>
            </div>
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="cnic">CNIC</label>
            <input type="text" class="form-control" id="cnic" name="cnic">
        </div>
        <div class="col-md-6">
            <label for="father_husband">Father / Husband</label>
            <input type="text" class="form-control" id="father_husband" name="father_husband">
        </div>
    </div>
    
   

    <p>Email/Phone/Address</p>


    <div class="form-group row">
        <div class="col-md-6">
            <label for="nationality">Nationality</label>
            <input type="text" class="form-control" id="nationality" name="nationality">
        </div>
        <div class="col-md-6">
            <label for="city">City</label>
            <input type="text" class="form-control" id="city" name="city">
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="state">State</label>
            <input type="text" class="form-control" id="state" name="state">
        </div>
        <div class="col-md-6">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="phone">Phone</label>
            <input type="tel" class="form-control" id="phone" name="phone">
        </div>
        <div class="col-md-6">
            <label for="zipcode">Zipcode</label>
            <input type="text" class="form-control" id="zipcode" name="zipcode">
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="address">Address</label>
            <input type="text" class="form-control" id="address" name="address">
        </div>
        <div class="col-md-6">
            <label for="image">Choose Image</label>
            <input type="file" class="form-control-file" id="image" name="image">
        </div>
    </div>
    


    <p>POS Details</p>

    <div class="form-group row">
        <div class="col-md-6">
            <label for="phone">POS Customer</label>
            <input type="tel" class="form-control" id="phone" name="POSCustomer">
        </div>
        <div class="col-md-6">
            <label for="zipcode">POS Bank Account</label>
            <input type="text" class="form-control" id="zipcode" name="zipcode">
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="phone">POS Cash Account</label>
            <input type="tel" class="form-control" id="phone" name="POSCashAccount">
        </div>
    </div>
    

    <p>Job Detail</p>



    <div class="form-group row">
        <div class="col-md-6">
            <label for="designation">Designation</label>
            <input type="text" class="form-control" id="designation" name="designation">
        </div>
        <div class="col-md-6">
            <label for="department_name">Department Name*</label>
            <input type="text" class="form-control" id="department_name" name="department_name" required>
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="employee_type">Employee Type*</label>
            <input type="text" class="form-control" id="employee_type" name="employee_type" required>
        </div>
        <div class="col-md-6">
            <label for="subsidiary">Subsidiary*</label>
            <input type="text" class="form-control" id="subsidiary" name="subsidiary" required>
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="location_name">Location Name*</label>
            <input type="text" class="form-control" id="location_name" name="location_name" required>
        </div>
        <div class="col-md-6">
            <label for="work_calendar">Work Calendar*</label>
            <input type="text" class="form-control" id="work_calendar" name="work_calendar" required>
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="employee_machine_number">Employee Machine Number</label>
            <input type="text" class="form-control" id="employee_machine_number" name="employee_machine_number">
        </div>
        <div class="col-md-6">
            <label for="define_payroll">Define Payroll*</label>
            <input type="text" class="form-control" id="define_payroll" name="define_payroll" required>
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="working_status">Working Status*</label>
            <input type="text" class="form-control" id="working_status" name="working_status" required>
        </div>
        <div class="col-md-6">
            <label for="employee_grade">Employee Grade</label>
            <input type="text" class="form-control" id="employee_grade" name="employee_grade">
        </div>
    </div>
    
    <div class="form-group row">
        <div class="col-md-6">
            <label for="employee_job">Employee Job</label>
            <input type="text" class="form-control" id="employee_job" name="employee_job">
        </div>
        <div class="col-md-6">
            <label>Job Types</label><br>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_sales_representative" name="is_sales_representative">
                <label class="form-check-label" for="is_sales_representative">Is Sales Representative</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_delivery_man" name="is_delivery_man">
                <label class="form-check-label" for="is_delivery_man">Is Delivery Man</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_support_representative" name="is_support_representative">
                <label class="form-check-label" for="is_support_representative">Is Support Representative</label>
            </div>
        </div>


    </div>
    

  <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2">Submit</button>
</div>







</div>



{{-- row div end --}}



</form>
</div>
</div>

@endsection

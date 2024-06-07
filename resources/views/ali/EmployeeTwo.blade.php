@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <div class="page-header">
    <h3 class="page-title"></h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb"> 
        <button type="button" class="btn btn-info btn-icon-text" onclick="window.location.href='{{ URL::to('HR/Employee') }}'">
          <i class="mdi mdi-plus-circle-outline"></i>
          Add New Employee 
        </button>
      </ol>
    </nav>
  </div>

  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Employee List</h4>
        <p class="card-description">All Employee Details <code></code></p>
        @if(session()->has('message'))
          <div class="alert alert-success">
            {{ session()->get('message') }}
          </div>
        @endif
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th><h6 class="card-title">Image</h6></th>
                <th><h6 class="card-title">Employee Number</h6></th>
                <th><h6 class="card-title">Employee Name</h6></th>
                <th><h6 class="card-title">Hired Date</h6></th>
                <th><h6 class="card-title">Birthdate</h6></th>
                <th><h6 class="card-title">Religion</h6></th>
                <th><h6 class="card-title">Gender</h6></th>
                <th><h6 class="card-title">CNIC</h6></th>
                <th><h6 class="card-title">Father / Husband</h6></th>
                <th><h6 class="card-title">Nationality</h6></th>
                <th><h6 class="card-title">City</h6></th>
                <th><h6 class="card-title">State</h6></th>
                <th><h6 class="card-title">Email</h6></th>
                <th><h6 class="card-title">Phone</h6></th>
                <th><h6 class="card-title">Zipcode</h6></th>
                <th><h6 class="card-title">Address</h6></th>
                <th><h6 class="card-title">POS Customer</h6></th>
                <th><h6 class="card-title">POS Bank Account</h6></th>
                <th><h6 class="card-title">POS Cash Account</h6></th>
                <th><h6 class="card-title">Designation</h6></th>
                <th><h6 class="card-title">Department Name</h6></th>
                <th><h6 class="card-title">Employee Type</h6></th>
                <th><h6 class="card-title">Subsidiary</h6></th>
                <th><h6 class="card-title">Location Name</h6></th>
                <th><h6 class="card-title">Work Calendar</h6></th>
                <th><h6 class="card-title">Employee Machine Number</h6></th>
                <th><h6 class="card-title">Define Payroll</h6></th>
                <th><h6 class="card-title">Working Status</h6></th>
                <th><h6 class="card-title">Employee Grade</h6></th>
                <th><h6 class="card-title">Employee Job</h6></th>
              </tr>
            </thead>
            <tbody>
              @foreach($Employee_two as $data)
                <tr>
                    <td>
                        <img src="{{ asset('storage/images/' . $data->image) }}" alt="Employee Image" style="height: 50px; width: 50px;">
                    </td>
                  <td class="py-1">{{$data->employee_number}}</td>
                  <td>{{$data->employee_name}}</td>
                  <td>{{$data->hired_date}}</td>
                  <td>{{$data->birthdate}}</td>
                  <td>{{$data->religion}}</td>
                  <td>{{$data->gender}}</td>
                  <td>{{$data->cnic}}</td>
                  <td>{{$data->father_husband}}</td>
                  <td>{{$data->nationality}}</td>
                  <td>{{$data->city}}</td>
                  <td>{{$data->state}}</td>
                  <td>{{$data->email}}</td>
                  <td>{{$data->phone}}</td>
                  <td>{{$data->zipcode}}</td>
                  <td>{{$data->address}}</td>
                  <td>{{$data->POSCustomer}}</td>
                  <td>{{$data->POSCashAccount}}</td>
                  <td>{{$data->designation}}</td>
                  <td>{{$data->department_name}}</td>
                  <td>{{$data->employee_type}}</td>
                  <td>{{$data->subsidiary}}</td>
                  <td>{{$data->location_name}}</td>
                  <td>{{$data->work_calendar}}</td>
                  <td>{{$data->employee_machine_number}}</td>
                  <td>{{$data->define_payroll}}</td>
                  <td>{{$data->working_status}}</td>
                  <td>{{$data->employee_grade}}</td>
                  <td>{{$data->employee_job}}</td>
                  <td>
                    {{-- <a href="{{ route('employee_two.edit', $data->id) }}">
                      <label class="badge badge-info">Edit</label>
                    </a>  --}}
                    <form method="post" action="{{ route('employee_two.destroy', $data->id) }}">
                      @method('delete')
                      @csrf
                      <button type="submit" class="badge badge-danger">Delete</button>
                    </form>
                  </td>
                  <td>
                    {{-- <a href="{{route('employee.show', $data->id)}}">
                      <button class="badge badge-info">View details</button>
                    </a> --}}
                  </td>
                  
                
                
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

@endsection

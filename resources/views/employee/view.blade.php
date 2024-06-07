@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

    <!-- form start  -->
    
        <div class="col-12 grid-margin">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Employee</h4>
    
                <p class="card-description"> View Employee Detials </p>
    
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Name</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->name}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">DOB</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->dob}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    
    <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Tax Id #</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->tax_id}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">DL / ID #</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->dl_id}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    
    <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Phone </label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->phone}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Email </label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->email}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    
    <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Address </label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->address}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Notes</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->notes}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    
    <div class="row">
                  {{-- <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Upload File(s)</label>
                      <div class="col-sm-9">
                      <img  src="{{ asset('storage/'.$data->file) }}" height="100px" width="100px" alt="job image" title="job image">
                      </div>
                    </div>
                  </div> --}}
    
                  <div class="col-md-6">
                    <div class="form-group row">
                     </div>
                     </div>
                     </div>
    <!-- new row -->
    </div></div></div>

<!-- card -->
<div class="col-12 grid-margin">
<div class="card">
<div class="card-body">
    <p class="card-description"> Status </p>
    
    <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Job Title</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->job_title}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Start Date</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->start_date}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    
    <div class="row">
    <!-- <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Type of Employee</label>
                      <p class="col-form-label text-muted">url</p>

                    </div>
                  </div> -->
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Pay Type</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->pay_type}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Pay Amount</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->pay_amount}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Pay Frequency</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->pay_frequency}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    
    <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Payment Method </label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->payment_method}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Payment Reminder</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->payment_reminder}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
        <!-- new row -->
    
        <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Reporting To</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->reporting_to}}</p>
                      </div>
                    </div>
                  </div>
    
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="col-sm-3 col-form-label">Department</label>
                      <div class="col-sm-9">
                        <p class="col-form-label text-muted">{{$data->jobDetail->department}}</p>
                      </div>
                    </div>
                  </div>
                </div>
    <!-- new row -->
    </div></div></div>


<!-- new  -->

<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Work Details</h4>
        <p class="card-description">  <code></code>
        </p>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6>Date</h6></th>
                    <th><h6>Day</h6></th>
                    <th><h6>Clock in</h6></th>
                    <th><h6>Clock out</h6></th>
                    <th><h6> Total Hours</h6></th>
                    <th><h6>Daily Report</h6></th>
                    <th><h6>Weekly Report</h6></th>
                    <th><h6>Action</h6></th>
                </tr>
            </thead>
            <tbody>
            @if ($EmployeeWork)
                  @foreach ($EmployeeWork as $work)
                    <tr>
                        
                        <td>{{ $work->Date }}</td>
                        <td>{{ $work->Day }}</td>
                        <td>{{ $work->Clock_in }}</td>
                        <td>{{ $work->Clock_out }}</td>
                        <td>{{ $work->Total_Hours }}</td>
                        <td>{{ $work->Daily_Report }}</td>
                        <td>{{ $work->Weekly_Report }}</td>
                        <td>
                          <a href="{{ route('employee_work.edit',$work->id) }}" class="btn btn-sm btn-info px-2">Edit</a>
                        </td>
                    </tr>
                  @endforeach
                @else
                    <tr>
                        <td colspan="13">No work details available.</td>
                    </tr>
                @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
  </div>
  <!-- work card end -->

  <!-- task card -->

  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Task list </h4>
        <p class="card-description">  <code></code>
        </p>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6>heading</h6></th>
                    <th><h6>Date</h6></th>
                    <th><h6>Time</h6></th>
                    <th><h6>ToDo</h6></th>
                    <th><h6>Reminder</h6></th>
                    <th><h6>Status</h6></th>
                    <th><h6>details</h6></th>

                    <th><h6>Estimated Time</h6></th>
                    <th><h6>Start Time</h6></th>
                    <th><h6>End Time</h6></th>
                    <th><h6>Actual Time</h6></th>

                    <th><h6>Action</h6></th>
                </tr>
            </thead>
            
            
            <tbody>
                @if ($notes)
                  @foreach ($notes as $note)
                    <tr>
                        <td>{{ $note->heading }}</td>
                        <td>{{ $note->date }}</td>
                        <td>{{ $note->time }}</td>
                        <!-- <td>{{ $note->todo_list }}</td> -->
                        <td> 
                              @if ($note->todo_list)
                              <i class="  mdi mdi-clipboard-check  text-success "></i>
                          @else
                              <i class=" mdi mdi-close-box  text-danger"></i>
                          @endif
                            </td>

                            <td> 
                              @if ($note->remainder)
                              <i class="mdi mdi-clipboard-check text-success"></i>
                          @else
                              <i class="mdi mdi-close-box text-danger"></i>
                          @endif
                            </td>

                        <!-- <td>{{ $note->status }}</td> -->
                        <td>
                              
                              @if ($note->status === 'Process')
                              <div class="badge badge-outline-primary">{{$note->status}}</div>
                          @elseif ($note->status === 'Pending')
                              <div class="badge badge-outline-warning">{{$note->status}}</div>
                          @elseif ($note->status === 'Complete')
                              <div class="badge badge-outline-success">{{$note->status}}</div>
                          @else
                              <div class="badge badge-outline-secondary">Unknown</div>
                          @endif
                        </td>
                        <td>{{ $note->details }}</td>
                        <td>{{ $note->Estimated_Time }}</td>
                        <td>{{ $note->Start_Time }}</td>
                        <td>{{ $note->End_Time }}</td>
                        <td>{{ $note->Actual_Time }}</td>

                        <td>
                          <a href="{{ url('policy/'.$note->id.'/edit') }}" class="btn btn-sm btn-info px-2">Edit</a>
                        </td>
                    </tr>
                  @endforeach
                @else
                    <tr>
                        <td colspan="13">No premium calculation details available.</td>
                    </tr>
                @endif
            </tbody>
            
            
          </table>
        </div>
      </div>
    </div>
  </div>

<!-- task card end -->

      </div>
      <!-- content-wrapper ends -->
@endsection
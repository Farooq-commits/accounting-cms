@extends('admin_frontend.master')

@section('content')

<div class="content-wrapper">
    <form class="form-sample" action="{{ route('employee_work.store') }}" method="POST">
        @csrf
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Work Details</h4>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Date</label>
                                <div class="col-sm-9">
                                    <input type="date" class="form-control" name="Date" required />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Day</label>
                                <div class="col-sm-9">
                                    <select class="form-control" required name="Day" >
                                    <option value="Monday">Monday</option>
                                    <option value="Tuesday">Tuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                    <option value="Saturday">Saturday</option>
                                    <option value="Sunday">Sunday</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Clock In</label>
                                <div class="col-sm-9">
                                    <input type="time" class="form-control" name="Clock_in" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Clock Out</label>
                                <div class="col-sm-9">
                                    <input type="time" class="form-control" name="Clock_out" required />
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <!-- <div class="col-md-6">
                            <div a s  s  sform-group row">
                                <label class="col-sm-3 col-form-label">Total Hours</label>
                                <div class="col-sm-9">
                                    <input type="number" step="0.01" class="form-control" name="Total_Hours" required />
                                </div>
                            </div>
                        </div> -->

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Total Hours</label>
                                <div class="col-sm-9">
                                    <input type="number" step="0.01" class="form-control" name="Total_Hours" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Member</label>
                                <div class="col-sm-9">
                                    <select class="form-control" required name="employee_id" >
                                        @foreach ($employee as $employee)
                                        <option value="{{ $employee->id }}" >{{ $employee->email }}</option>
                                    @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <!-- <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Daily Report</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" name="Daily_Report" rows="4"></textarea>
                                </div> 
                            </div>
                        </div> -->

                        <div class="col-md-9">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Daily Report</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="Daily_Report" rows="5"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Weekly Report</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="Weekly_Report" rows="5"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 grid-margin">
            <button type="submit" class="btn btn-primary mr-2">Submit Form</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection

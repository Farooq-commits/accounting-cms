@extends('admin_frontend.master')

@section('content')

<div class="content-wrapper">
    <form class="form-sample" action="{{ route('employee_work.update',$data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Work Details</h4>

                    <div class="row">

                    <input type="hidden" name="employee_id" value="{{$data->employee_id}}" >


                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Date</label>
                                <div class="col-sm-9">
                                    <input type="date" class="form-control" name="Date" value="{{$data->Date}}" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Day</label>
                                <div class="col-sm-9">
                                <select class="form-control"  name="Day">
                                        <option value="Monday" {{ $data->Day == 'Monday' ? 'selected' : '' }}>Monday</option>
                                        <option value="Tuesday" {{ $data->Day == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
                                        <option value="Wednesday" {{ $data->Day == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
                                        <option value="Thursday" {{ $data->Day == 'Thursday' ? 'selected' : '' }}>Thursday</option>
                                        <option value="Friday" {{ $data->Day == 'Friday' ? 'selected' : '' }}>Friday</option>
                                        <option value="Saturday" {{ $data->Day == 'Saturday' ? 'selected' : '' }}>Saturday</option>
                                        <option value="Sunday" {{ $data->Day == 'Sunday' ? 'selected' : '' }}>Sunday</option>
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
                                    <input type="time" class="form-control" name="Clock_in" value="{{$data->Clock_in}}" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Clock Out</label>
                                <div class="col-sm-9">
                                    <input type="time" class="form-control" name="Clock_out" value="{{$data->Clock_out}}" />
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
                                    <input type="number" step="0.01" class="form-control" name="Total_Hours" value="{{$data->Total_Hours}}" />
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
                                    <textarea class="form-control" name="Daily_Report" rows="5">{{$data->Daily_Report}}
                                    </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Weekly Report</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="Weekly_Report" rows="5">{{$data->Weekly_Report}}
                                    </textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 grid-margin">
            <button type="submit" class="btn btn-primary mr-2">Update Work</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection

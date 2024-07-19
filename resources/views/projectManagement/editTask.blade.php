@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Project/task/update',$id)}}" method="POST" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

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

        <h4 class="card-title">Edit Task </h4>
         <p class="card-description">Task Info</p>

        
         <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="task_name">Task Name</label>
                    <input type="text" class="form-control" id="task_name" name="task_name" value="{{$task->task_name}}">
                </div>
              
            
                <div class="form-group">
                    <label for="End_time">Completed at</label>
                    <input type="datetime-local" class="form-control" id="End_time" name="End_time" value="{{ old('End_time', $task->End_time) }}">
                </div>
            

             

             


                <div class="form-group">
                    <label for="long_detail">Notes</label>
                    <textarea class="form-control" id="Notes" name="Notes">{{$task->Notes}}</textarea>
                </div>


                {{-- <button type="button" class="btn btn-primary">Add More Person</button> --}}
                
            </div>
            
            <div class="col">

                <div class="form-group">
                    <label for="time_estimate">Time Estimate (in minutes)</label>
                    <input type="number" class="form-control" id="time_estimate" name="time_estimate" value="{{$task->time_estimate}}">
                </div>


                <div class="form-group">
                    <label for="Start_time">Started at</label>
                    <input type="datetime-local" class="form-control" id="Start_time" name="Start_time" value="{{ old('Start_time', $task->Start_time) }}">
                </div>

                {{-- <div class="form-group">
                    <label for="total_time">Total Hours Spend</label>
                    <input required type="text" class="form-control" id="total_time" name="total_time" value="{{$task->total_time}}" >
                </div> --}}

                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Working" {{ $task->status == 'Working' ? 'selected' : '' }}>Working</option>
                        <option value="Done" {{ $task->status == 'Done' ? 'selected' : '' }}>Done</option>
                        <option value="Time Out" {{ $task->status == 'Time Out' ? 'selected' : '' }}>Time Out</option>
                        <option value="Can't do" {{ $task->status == "Can't do" ? 'selected' : '' }}>Can't do</option>

                        
                    </select>
                </div>
              

            

                
            </div>
        </div>
        
        


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function(){
        $('#total_time').on('input', function() {
            this.value = this.value
                .replace(/[^0-9.]/g, '') // Remove any character that's not a digit or a dot
                .replace(/(\..*?)\..*/g, '$1'); // Allow only one dot
        });
    });
</script>

@endsection

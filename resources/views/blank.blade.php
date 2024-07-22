@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
{{-- <form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf --}}

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">DashBoard </h4>
         <p class="card-description"></p>


         {{-- due task card --}}
    <div class="row ">
     
              
              @if($tasks->isEmpty())
                  {{-- <p>No overdue tasks.</p> --}}
              @else
              <h4 class="card-title">Task Over Due</h4>
              <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                      
                      <th class="card-title">Task Name</th>
                      <th class="card-title">Assign To</th>
                      <th class="card-title">Project</th>
                      <th class="card-title">Due Date</th>
                      <th class="card-title">Status</th>
                     
                    </tr>
                  </thead>
                  <tbody>
                            @foreach($tasks as $task)
                            <tr>
                                <td>{{ $task->task_name }}</td>
                                <td> {{ $task->user->First_Name }}</td>
                                <td>{{ $task->project->project_name ?? 'N/A' }}</td>
                                <td>{{ $task->DueDate }}</td>
                                <td>{{ $task->status }}</td>
                                
                               
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
              @endif
              </div>
            </div>
         
  
  {{-- due task card end  --}}
   
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}



</div></div>

{{-- </form> --}}




<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

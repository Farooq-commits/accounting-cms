@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
    <h3 class="card-title"> {{$data->project_name}} </h3>


    {{-- <div class="container-fluid"> --}}
    <div class="row ">
      
         {{-- col 4 start --}}
            <div class="col-4">
                <div class="card my-2">
                    <div class="card-body">
                        <h4 class="card-title">Task</h4>
                        <p class="card-description"></p>

                        <!-- Task List -->
                        <div class="task-list">
                            @foreach ($pending as $Pending)
                            <button id=" {{ $Pending->id }}" class="task"> {{ $Pending->task_name }} </button>

                            @endforeach
                            
                        </div>
                        <br>
                        <!-- Add Task Button -->
                        <div class="col-12 grid-margin">
                            <a class="btn btn-primary mr-2" href="{{url('Project/task/add', $id)}}">Add Task</a>
                            {{-- <button class="btn btn-primary mr-2 add-task-btn">Add Task</button> --}}
                        </div>

                    </div>
                </div>
            </div>
            {{-- div col 4 end --}}


                  {{-- col 4 start --}}
                  <div class="col-4">

                    <div class="card my-2">
                    <div class="card-body">
    
                        <h4 class="card-title">Doing </h4>
                        <p class="card-description"></p>

                               <!-- Task List -->
                               <div class="task-list">
                                @foreach ($working as $Working)
                                <button id=" {{ $Working->id }}" class="task"> {{ $Working->task_name }} </button>
                                    
                                @endforeach
                                 
                            </div>
                            <br>
                <div class="col-12 grid-margin">
                    <a class="btn btn-primary mr-2" href="{{url('Project/task/add', $id)}}">Add Task</a>
                </div>
    
                </div></div>
    
                </div>
                {{-- div col 4 end --}}

                {{-- col 4 start --}}
                   <div class="col-4">

                    <div class="card my-2">
                    <div class="card-body">
    
                        <h4 class="card-title">Done </h4>
                        <p class="card-description"></p>

                             <!-- Task List -->
                             <div class="task-list">
                                @foreach ($done as $Done)
                                <button id=" {{ $Done->id }}" class="task"> {{ $Done->task_name }} </button>

                                @endforeach
                               
                            </div>
                            <br>
                <div class="col-12 grid-margin">
                    <a class="btn btn-primary mr-2" href="{{url('Project/task/add', $id)}}">Add Task</a>
                </div>
    
                </div></div>
    
                </div>
                {{-- div col 4 end --}}

                {{-- col 4 start --}}
                <div class="col-4">

                 
    
                <div class="col-12 grid-margin">
                    <button type="button" class="btn btn-primary mr-2" >Add Card </button> 
                </div>
    
    
                </div>
                {{-- div col 4 end --}}

    </div>

   
    <!-- Task Details Modal -->
        <div class="modal fade" id="taskDetailsModal" tabindex="-1" role="dialog" aria-labelledby="taskDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="taskDetailsModalLabel">Task Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Task Details will be filled dynamically here -->
                    </div>
                </div>
            </div>
        </div>
    {{-- modal end --}}





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        // Click event for task items
        $('.task').click(function () {
            var taskId = $(this).attr('id'); // Retrieve task ID from button's ID attribute
            // Make an AJAX request to fetch task details based on taskId
            $.ajax({
                url: '/get-task-details/' + taskId, // Update the URL to your route
                type: 'GET',
                success: function (response) {
                    // Fill the modal body with task details
                    $('#taskDetailsModal .modal-body').html(response);
                    // Show the modal
                    $('#taskDetailsModal').modal('show');
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });
        });

        $('.add-task-btn').click(function () {
            var task = prompt('Enter Task:');
            if (task) {
                $('.task-list').append('<p class="task">' + task + '</p>');
            }
        });
    });
</script>



<script>
    $(document).ready(function () {
        $('.add-task-btn').click(function () {
            var task = prompt('Enter Task:');
            if (task) {
                $('.task-list').append('<div class="task">' + task + '</div>');
            }
        });
    });
</script>


@endsection

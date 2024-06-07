@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Project/Store')}}" method="POST" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Add Project </h4>
         <p class="card-description">Project Info</p>

         

         <div class="row">

            <div class="col">
                <div class="form-group">
                    <label for="project_name">Project Name</label>
                    <input type="text" class="form-control" id="project_name" name="project_name">
                </div>

                <div class="form-group">
                    <label for="project_template">Project Template</label>
                    <select class="form-control" id="project_template" name="project_template">
                        <option value="Basic">Basic</option>
                        <option value="Tax">Tax</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Active">Active</option>
                        <option value="Not Active">Not Active</option>
                    </select>
                </div>

             
              
            </div>
            <div class="col">


                <div class="form-group">
                    <label for="project_type">Project Type</label>
                    <select class="form-control" id="project_type" name="project_type">
                        <option value="Tax">Tax</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Tech">Tech</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

             

                <div class="form-group ">
                    <label for="phases">Phase</label>
                    <select class="form-control" id="phases" name="phases">
                        <option value="Initiation">Initiation</option>
                        <option value="Planning">Planning</option>
                        <option value="Execution">Execution</option>
                        <option value="Monitoring">Monitoring</option>
                        <option value="Closing">Closing</option>
                    </select>
                </div>
            </div>
        </div>
        
        





</div></div>




    <br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>

</form>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

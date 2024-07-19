@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Project/Update', ['id' => $project->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card my-2" id="cloneILPContainer">
            <div class="card-body">
                <h4 class="card-title">Edit Project </h4>
                <p class="card-description">Project Info</p>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input type="text" class="form-control" id="project_name" name="project_name" value="{{ old('project_name', $project->project_name) }}">
                        </div>

                        <div class="form-group">
                            <label for="project_template">Project Template</label>
                            <select class="form-control" id="project_template" name="project_template">
                                <option value="Basic" {{ $project->project_template == 'Basic' ? 'selected' : '' }}>Basic</option>
                                <option value="Tax" {{ $project->project_template == 'Tax' ? 'selected' : '' }}>Tax</option>
                                <option value="Insurance" {{ $project->project_template == 'Insurance' ? 'selected' : '' }}>Insurance</option>
                                <option value="Other" {{ $project->project_template == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="Active" {{ $project->status == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Not Active" {{ $project->status == 'Not Active' ? 'selected' : '' }}>Not Active</option>
                            </select>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="project_type">Project Type</label>
                            <select class="form-control" id="project_type" name="project_type">
                                <option value="Tax" {{ $project->project_type == 'Tax' ? 'selected' : '' }}>Tax</option>
                                <option value="Insurance" {{ $project->project_type == 'Insurance' ? 'selected' : '' }}>Insurance</option>
                                <option value="Tech" {{ $project->project_type == 'Tech' ? 'selected' : '' }}>Tech</option>
                                <option value="Other" {{ $project->project_type == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="phases">Phase</label>
                            <select class="form-control" id="phases" name="phases">
                                <option value="Initiation" {{ $project->phases == 'Initiation' ? 'selected' : '' }}>Initiation</option>
                                <option value="Planning" {{ $project->phases == 'Planning' ? 'selected' : '' }}>Planning</option>
                                <option value="Execution" {{ $project->phases == 'Execution' ? 'selected' : '' }}>Execution</option>
                                <option value="Monitoring" {{ $project->phases == 'Monitoring' ? 'selected' : '' }}>Monitoring</option>
                                <option value="Closing" {{ $project->phases == 'Closing' ? 'selected' : '' }}>Closing</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <br>
        <div class="col-12 grid-margin">
            <button type="submit" class="btn btn-primary mr-2">Submit</button>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</div>

@endsection

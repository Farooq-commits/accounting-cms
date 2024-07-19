@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->

      <!-- header -->
      <div class="page-header">
        <h3 class="page-title">  </h3>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb"> 
            <button type="button" class="btn btn-info btn-icon-text" 
            onclick="window.location.href='{{ URL::TO('Project/Add') }}';" >
                      <i class="mdi mdi-plus-circle-outline"></i>
                      Add New Project </button>
          </ol>
        </nav>
      </div>
      <!-- header end -->

<!-- form start -->
<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Projects List</h4>
                    <p class="card-description">  <code></code>
                    </p>
                    <div class="table-responsive">
                    <table class="table table-bordered">
    <thead>
            <tr>
              <th>Name</th>
              <th>Type</th>
              <th>Phase</th>
              <th>Status</th>
              <th>Date</th>


            
              <th><h6>Action</h6></th>
            </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
            <tr>
                {{-- <td> <a href="{{ route('accounts.show',$item->id) }}"> {{ $item->name }}</a>  </td> --}}

                <td>
                  <a href="{{ URL::TO('Project/page', $item->id) }}">{{ $item->project_name }}</a>
                </td>
                <td>{{ $item->project_type }}</td>
                <td>{{ $item->phases }}</td>
                <td>{{ $item->status }}</td>
                <td>{{ $item->created_at }}</td>


                <td>
                    <!-- Button to trigger modal for account deletion -->
                    <a class="btn btn-sm btn-info px-2" href="{{ route('Project.edit', $item->id) }}">Edit</a>
                    <button class="btn btn-sm btn-danger px-2" onclick="showForm('{{ route('Project.Delete', $item->id) }}')">Delete</button>
                </td>
                
            </tr>
        @endforeach
        
    </tbody>
</table>


                    </div>
                  </div>
                </div>
              </div>

              <!-- Modal -->
              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete  Project</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" >
                      @method('delete')
                      @csrf
                    <div class="modal-body">
                      Are you sure you want to delete
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Delete</button>
                    </div>
                  </form>
                  </div>
                </div>
              </div>
              
<script>
  function showForm(url){
  
  $("#exampleModal form").attr('action', url);
  $("#exampleModal").modal("show");
  }
  
  </script>
@endsection

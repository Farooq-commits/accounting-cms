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
          onclick="window.location.href='{{ URL::TO('drivers/create') }}';" >
                    <i class="mdi mdi-plus-circle-outline"></i>
                    Add New Driver </button>
        </ol>
      </nav>
    </div>
    <!-- header end -->


<!-- new  -->

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Driver Details List</h4>
        <p class="card-description">  <code></code>
        </p>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6>Named Driver</h6></th>
                    <th><h6>Relationship</h6></th>
                    <th><h6>First Name</h6></th>
                    <th><h6>Middle Name</h6></th>
                    <th><h6>Last Name</h6></th>
                    <th><h6>Email</h6></th>
                    <th><h6>Phone</h6></th>
                    <th><h6>Gender</h6></th>
                    <th><h6>DOB</h6></th>
                    <th><h6>SS #</h6></th>
                    <th><h6>ID #</h6></th>
                    <th><h6>ID Type</h6></th>
                    <th><h6>Employer or Business Name</h6></th>
                    <th><h6>Type of Business / Work</h6></th>
                    <th><h6>EIN (if applies):</h6></th>
                    <th><h6>Business / Work Phone</h6></th>
                    <th><h6>Customer Id</h6></th>
                    <th><h6>Action</h6></th>
                </tr>
            </thead>
            <tbody>
                @if ($driverDetail)
                  @foreach ($driverDetail as $driverDetail)
                    <tr>
                        <td>{{ $driverDetail->driver_name }}</td>
                        <td>{{ $driverDetail->relationship }}</td>
                        <td>{{ $driverDetail->f_name }}</td>
                        <td>{{ $driverDetail->m_name }}</td>
                        <td>{{ $driverDetail->l_name }}</td>
                        <td>{{ $driverDetail->email }}</td>
                        <td>{{ $driverDetail->phone }}</td>
                        <td>{{ $driverDetail->gender }}</td>
                        <td>{{ $driverDetail->dob }}</td>
                        <td>{{ $driverDetail->ss_no }}</td>
                        <td>{{ $driverDetail->id_no }}</td>
                        <td>{{ $driverDetail->id_type }}</td>
                        <td>{{ $driverDetail->employer_or_bsn_name }}</td>
                        <td>{{ $driverDetail->type_of_bsn_or_work }}</td>
                        <td>{{ $driverDetail->ein }}</td>
                        <td>{{ $driverDetail->bsn_or_work_phone }}</td>
                        <td>{{ $driverDetail->customer_id }}</td>
                        <td>
                          <a href="{{ route('driverDetail.edit',$driverDetail->id) }}" class="btn btn-sm btn-info px-2">Edit</a>
                          @php
                          $url = 'drivers/'.$driverDetail->id;
                        @endphp

                          <i class=" btn btn-sm btn-danger px-2"   onclick="showForm('<?php echo $url; ?>')" > Delete</i>   
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="13">No driver details available.</td>
                    </tr>
                @endif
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
                      <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete Payment Details</h1>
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

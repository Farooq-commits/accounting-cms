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
                  onclick="window.location.href='{{ URL::TO('Employee/Freelancer/ContractorInfo') }}';" >
                            <i class="mdi mdi-plus-circle-outline"></i>
                            Add Employee/Freelancer/ContractorInfo </button>
                </ol>
              </nav>
            </div>
            <!-- header end -->

<!-- form start -->
<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Employee/Freelancer/ContractorInfo List</h4>

                    @if(session('success'))
                      <div class="alert alert-success">
                          {{ session('success') }}
                      </div>
                    @endif
                    
                    <p class="card-description"> All Employee/Freelancer/ContractorInfo Details <code></code>
                    </p>
                    <div class="table-responsive">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th> <h6 class="card-title">Full Name </h6> </th>
                            <th> <h6 class="card-title">Business Name </h6> </th>
                            <th> <h6 class="card-title">CNIC / NTN </h6> </th>
                            <th> <h6 class="card-title">Phone Number </h6> </th>
                            <th> <h6 class="card-title">Email </h6> </th>
                            <th> <h6 class="card-title">Website </h6> </th>
                            <th> <h6 class="card-title">Add to TeamMember</h6> </th>
                            <th> <h6 class="card-title">Actions</h6> </th>
                          </tr>
                        </thead>
                        <tbody>

                            @foreach ($Employee_Freelancer_Contractor_Inf as $member)
                            <tr>
                                <td>{{ $member->full_name }}</td>
                                <td>{{ $member->business_name }}</td>
                                <td>{{ $member->cnic_number }}</td>
                                <td>{{ $member->PhoneNumber }}</td>
                                <td>{{ $member->Email }}</td>
                                <td>{{ $member->Website }}</td>
                                <td>
                                  
                                  <div style="text-align: center;">
                                   
                                    @if($member->addedTo_Team_Member === 0)
                                      <a href="{{url('Add/Employee_Freelancer_Contractor_Inf0/'.$member->id)}}">
                                      <button class="btn btn-primary">Add Member</button>
                                    </a>
                                    @endif

                                    @if($member->addedTo_Team_Member === 1)
                                        <button class="btn btn-danger">Member Added</button> 
                                    </a>
                                    @endif
                                </div>
                                
                                
                                  </td>
                                <td>
                                    <a href="{{ url('Edit/Employee_Freelancer_Contractor_Inf0/'.$member->id) }}">
                                        <i class="mdi mdi-table-edit" style="color: yellow; font-size: 24px;" title="Edit"></i>
                                    </a>
                                    
                                    <!-- Button trigger modal -->
                                    <i class="mdi mdi-delete" style="color:red; font-size: 24px; cursor: pointer;" onclick="showForm('{{ url('Delete/Employee_Freelancer_Contractor_Inf0/'.$member['id']) }}')"></i>
                                    
                                    <a href="{{ url('Employee/Freelancer/ContractorInfo/Show/'.$member['id']) }}">
                                        <i class="mdi mdi-eye" style="color:green; font-size: 24px;" title="View"></i>
                                    </a>
                                    
                                </td>
                            </tr>
                        @endforeach
                        

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <!-- Modal Start -->
                <center>
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <form method="POST" > 
                      @csrf
                      @method('delete')
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete Team Member</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        Are you sure you want to delete ?
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Delete</button>
                      </div>
                    </div>
                  </form>
                  </div>
                </div>
              </center>
<!-- Modal End-->
              </div>
              


<script>
function showForm(url){

$("#exampleModal form").attr('action', url);
$("#exampleModal").modal("show");
}

</script>
@endsection

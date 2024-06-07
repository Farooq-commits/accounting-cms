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
                  onclick="window.location.href='{{ URL::TO('AddTeamMember/create') }}';" >
                            <i class="mdi mdi-plus-circle-outline"></i>
                            Add New Team Member </button>
                </ol>
              </nav>
            </div>
            <!-- header end -->

<!-- form start -->
<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Done Team Member List</h4>

                    @if(session('success'))
                      <div class="alert alert-success">
                          {{ session('success') }}
                      </div>
                    @endif
                    
                    <p class="card-description"> All Team Member Details <code></code>
                    </p>
                    <div class="table-responsive">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th> <h6 class="card-title">Image </h6> </th>
                            <th> <h6 class="card-title">Start Date </h6> </th>
                            <th> <h6 class="card-title">First Name </h6> </th>
                            <th> <h6 class="card-title">Middle Name </h6> </th>
                            <th> <h6 class="card-title">Surname </h6> </th>
                            <th> <h6 class="card-title">Company Name </h6> </th>
                            <th> <h6 class="card-title">CNIC/NTN </h6> </th>
                            <th> <h6 class="card-title">Cell </h6> </th>
                            <th> <h6 class="card-title">Email </h6> </th>
                            <th> <h6 class="card-title">Address Line 1 </h6> </th>
                            <th> <h6 class="card-title">Address Line 2 </h6> </th>
                            <th> <h6 class="card-title">City </h6> </th>
                            <th> <h6 class="card-title">Province </h6> </th>
                            <th> <h6 class="card-title">Status </h6> </th>
                            <th> <h6 class="card-title">Salary Type </h6> </th>
                            <th> <h6 class="card-title">Tax Accountant </h6> </th>
                            <th> <h6 class="card-title">Life Insurance </h6> </th>
                            <th> <h6 class="card-title">Non-Life Insurance </h6> </th>
                            <th> <h6 class="card-title">Wordpress </h6> </th>
                            <th> <h6 class="card-title">PHP Laravel </h6> </th>
                            <th> <h6 class="card-title">MySQL </h6> </th>
                            <th> <h6 class="card-title">On-Page SEO </h6> </th>
                            <th> <h6 class="card-title">Off-Page SEO </h6> </th>
                            <th> <h6 class="card-title">Technical SEO </h6> </th>
                            <th> <h6 class="card-title">PPC </h6> </th>
                            <th> <h6 class="card-title">Non-Life Insurance </h6> </th>
                            <th> <h6 class="card-title">Content Writer </h6> </th>
                            <th> <h6 class="card-title">Notes </h6> </th>
                            <th> <h6 class="card-title">Social Media </h6> </th>
                            <th> <h6 class="card-title">Graphic Designer </h6> </th>
                            <th> <h6 class="card-title">Action </h6> </th>
                                                                           
                           
                          </tr>
                        </thead>
                        <tbody>

                            @foreach ($addTeamMembers as $member)
                            <tr>
                                <td><img src="{{ asset('images/' . $member->image) }}" alt="Member Image"></td>
                                <td>{{ $member->start_date }}</td>
                                <td>{{ $member->First_Name }}</td>
                                <td>{{ $member->Middle_Name }}</td>
                                <td>{{ $member->Surname }}</td>
                                <td>{{ $member->Company_Name }}</td>
                                <td>{{ $member->CNIC_NTN }}</td>
                                <td>{{ $member->Cell }}</td>
                                <td>{{ $member->Email }}</td>
                                <td>{{ $member->Address_Line_1 }}</td>
                                <td>{{ $member->Address_Line_2 }}</td>
                                <td>{{ $member->City }}</td>
                                <td>{{ $member->Province }}</td>
                                <td>{{ $member->status ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $member->salary_type }}</td>
                                <td>{{ $member->Tax_Accountant ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Life_Insurance ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Non_Life_Insurance ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Wordpress ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->PHP_Laravel ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->MySQL ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->On_Page_SEO ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Off_Page_SEO ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Technical_SEO ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->PPC ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Non_LifeInsurance ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Content_Writer ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Notes }}</td>
                                <td>{{ $member->Social_Media ? 'Yes' : 'No' }}</td>
                                <td>{{ $member->Graphic_Designer ? 'Yes' : 'No' }}</td>
                                <td>
                                    <a href="{{ url('EditTeamMember/'.$member->id) }}">
                                        <i class="mdi mdi-table-edit" style="color: yellow; font-size: 24px;" title="Edit"></i>
                                    </a>
                                    
                                    <!-- Button trigger modal -->
                                    <i class="mdi mdi-delete" style="color:red; font-size: 24px; cursor: pointer;" onclick="showForm('{{ url('DeleteTeamMember/'.$member->id) }}')"></i>
                                    
                                    <a href="{{ url('ViewTeamMember/'.$member->id) }}">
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

@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->


     <!-- header -->
     <div class="page-header d-flex justify-content-between">
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb"> 
              <li class="breadcrumb-item">
                  <button type="button" class="btn btn-info btn-icon-text" onclick="window.location.href='{{ URL::TO('Insurance-cutomer2-View') }}';">
                      <i class="mdi mdi-plus-circle-outline"></i>
                      Add Insurance Customer  
                  </button>
              </li>
          </ol>
      </nav>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb"> 
              <li class="breadcrumb-item">
                  <button type="button" class="btn btn-info btn-icon-text" onclick="window.location.href='{{ URL::TO('Insurance-cutomer2-Search') }}';">
                      <i class="mdi mdi-plus-circle-outline"></i>
                      Search Insurance Customer  
                  </button>
              </li>
          </ol>
      </nav>
  </div>
  
    <!-- header end -->

  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <form action="{{ url('Team-Member/Master-Pay') }}" method="GET">
          <!-- Add this form -->
          @csrf
          <br>
        </form>




        <h4 class="card-title">Insurance Cutomer 2</h4>
        <p class="card-description"> All Details <code></code>
        </p>

        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>
                  <h6 class="card-title">Policy Status</h6>
                </th>
                <th>
                  <h6 class="card-title">Autopay</h6>
                </th>
                <th>
                  <h6 class="card-title">Next Due Date</h6>
                </th>
                <th>
                  <h6 class="card-title">Amount Due</h6>
                </th>
                <th>
                  <h6 class="card-title">Carrier</h6>
                </th>
                <th>
                  <h6 class="card-title">Policy Number</h6>
                </th>
                <th>
                  <h6 class="card-title">DOB</h6>
                </th>
                <th>
                  <h6 class="card-title">Type of ID</h6>
                </th>
                <th>
                  <h6 class="card-title">DL / ID #</h6>
                </th>
                <th>
                  <h6 class="card-title">SSN</h6>
                </th>
                <th>
                  <h6 class="card-title">Zip</h6>
                </th>
                <th>
                  <h6 class="card-title">FIRST NAME</h6>
                </th>
                <th>
                  <h6 class="card-title">Middle</h6>
                </th>
                <th>
                  <h6 class="card-title">LAST NAME</h6>
                </th>
                <th>
                  <h6 class="card-title">Phone</h6>
                </th>
                <th>
                  <h6 class="card-title">Email</h6>
                </th>
                <th>
                  <h6 class="card-title">Effective Date</h6>
                </th>
                <th>
                  <h6 class="card-title">Expiration Date</h6>
                </th>
                <th>
                  <h6 class="card-title">Term</h6>
                </th>
                <th>
                  <h6 class="card-title">Base Premium</h6>
                </th>
                <th>
                  <h6 class="card-title">State Fee (MVCA)</h6>
                </th>
                <th>
                  <h6 class="card-title">Policy Fee</h6>
                </th>
                <th>
                  <h6 class="card-title">Roadside Assistance fee</h6>
                </th>
                <th>
                  <h6 class="card-title">SR22</h6>
                </th>
                <th>
                  <h6 class="card-title">Other Fee (if any)</h6>
                </th>
                <th>
                  <h6 class="card-title">Total Premium</h6>
                </th>
                <th>
                  <h6 class="card-title">Annual Premium</h6>
                </th>
                <th>
                  <h6 class="card-title">Insured Items</h6>
                </th>
                <th>
                  <h6 class="card-title">Insured Drivers</h6>
                </th>
                <th>
                  <h6 class="card-title">Excluded Drivers</h6>
                </th>
                <th>
                  <h6 class="card-title">Lien</h6>
                </th>
              </tr>
            </thead>
            <tbody>

              @foreach($InsuranceCustomer2 as $customer)
<tr>
    <td>
        <select name="Policy Status" id="">
            <option value="Active" {{$customer->policy_status == 'active' ? 'selected' : ''}}>Active</option>
            <option value="Cancelled" {{$customer->policy_status == 'cancelled' ? 'selected' : ''}}>Cancelled</option>
            <option value="Expired" {{$customer->policy_status == 'expired' ? 'selected' : ''}}>Expired</option>
        </select>
    </td>
    <td>{{$customer->autopay}}</td>
    <td>{{$customer->next_due_date}}</td>
    <td>{{$customer->amount_due}}</td>
    <td>{{$customer->carrier}}</td>
    <td>{{$customer->policy_number}}</td>
    <td>{{$customer->dob}}</td>
    <td>{{$customer->type_of_id}}</td>
    <td>{{$customer->dl_id}}</td>
    <td>{{$customer->ssn}}</td>
    <td>{{$customer->zip}}</td>
    <td>{{$customer->first_name}}</td>
    <td>{{$customer->middle_name}}</td>
    <td>{{$customer->last_name}}</td>
    <td>{{$customer->phone}}</td>
    <td>{{$customer->email}}</td>
    <td>{{$customer->effective_date}}</td>
    <td>{{$customer->expiration_date}}</td>
    <td>{{$customer->term}}</td>
    <td>{{$customer->base_premium}}</td>
    <td>{{$customer->state_fee}}</td>
    <td>{{$customer->policy_fee}}</td>
    <td>{{$customer->roadside_assistance_fee}}</td>
    <td>{{$customer->sr22}}</td>
    <td>{{$customer->other_fee}}</td>
    <td>{{$customer->total_premium}}</td>
    <td>{{$customer->annual_premium}}</td>
    <td>{{$customer->insured_items}}</td>
    <td>{{$customer->insured_drivers}}</td>
    <td>{{$customer->excluded_drivers}}</td>
    <td>{{$customer->lien}}</td>
    <td>
        <button type="button" class="btn btn-primary">Edit</button>
        <button type="button" class="btn btn-danger">Delete</button>
    </td>
</tr>
@endforeach


            </tbody>
          </table>
        </div>


      </div>
    </div>

  </div>
  <!-- Modal Start -->
  <center>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form method="POST">
          @csrf
          @method('delete')
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete Vendor Details</h1>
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
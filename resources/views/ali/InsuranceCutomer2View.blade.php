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
            onclick="window.location.href='{{ URL::TO('Insurance-cutomer2') }}';" >
                      <i class="mdi mdi-plus-circle-outline"></i>
                      View Insurance Customer </button>
          </ol>
        </nav>
      </div>
      <!-- header end -->

     
      

<!-- form start -->
<div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Add Insurance Customer</h4>
                    <p class="card-description"> Details </p>

                    
                    <form action="{{ url('Insurance-cutomer2')}}" method="POST">
                        @csrf

                        @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
                    @endif

                    {{-- div rate --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="policy_status">Policy Status</label>
                                <select class="form-control" id="policy_status" name="policy_status">
                                    <option value="active">Active</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="expired">Expired</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="autopay">Autopay</label>
                                <input type="text" class="form-control" id="autopay" name="autopay">
                            </div>
                            <div class="form-group">
                                <label for="next_due_date">Next Due Date</label>
                                <input type="date" class="form-control" id="next_due_date" name="next_due_date">
                            </div>
                            <div class="form-group">
                                <label for="amount_due">Amount Due</label>
                                <input type="text" class="form-control" id="amount_due" name="amount_due">
                            </div>
                            <div class="form-group">
                                <label for="carrier">Carrier</label>
                                <input type="text" class="form-control" id="carrier" name="carrier">
                            </div>
                            <div class="form-group">
                                <label for="policy_number">Policy Number</label>
                                <input type="text" class="form-control" id="policy_number" name="policy_number">
                            </div>
                            <div class="form-group">
                                <label for="dob">DOB</label>
                                <input type="date" class="form-control" id="dob" name="dob">
                            </div>
                            <div class="form-group">
                                <label for="type_of_id">Type of ID</label>
                                <input type="text" class="form-control" id="type_of_id" name="type_of_id">
                            </div>
                            <div class="form-group">
                                <label for="dl_id">DL / ID #</label>
                                <input type="text" class="form-control" id="dl_id" name="dl_id">
                            </div>
                            <div class="form-group">
                                <label for="ssn">SSN</label>
                                <input type="text" class="form-control" id="ssn" name="ssn">
                            </div>
                            <div class="form-group">
                                <label for="zip">Zip</label>
                                <input type="text" class="form-control" id="zip" name="zip">
                            </div>
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name">
                            </div>
                            <div class="form-group">
                                <label for="middle_name">Middle</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name">
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="form-group">
                                <label for="effective_date">Effective Date</label>
                                <input type="date" class="form-control" id="effective_date" name="effective_date">
                            </div>
                            <div class="form-group">
                                <label for="expiration_date">Expiration Date</label>
                                <input type="date" class="form-control" id="expiration_date" name="expiration_date">
                            </div>
                            <div class="form-group">
                                <label for="term">Term</label>
                                <input type="text" class="form-control" id="term" name="term">
                            </div>
                            <div class="form-group">
                                <label for="base_premium">Base Premium</label>
                                <input type="text" class="form-control" id="base_premium" name="base_premium">
                            </div>
                            <div class="form-group">
                                <label for="state_fee">State Fee (MVCA)</label>
                                <input type="text" class="form-control" id="state_fee" name="state_fee">
                            </div>
                            <div class="form-group">
                                <label for="policy_fee">Policy Fee</label>
                                <input type="text" class="form-control" id="policy_fee" name="policy_fee">
                            </div>
                            <div class="form-group">
                                <label for="roadside_assistance_fee">Roadside Assistance Fee</label>
                                <input type="text" class="form-control" id="roadside_assistance_fee" name="roadside_assistance_fee">
                            </div>
                            <div class="form-group">
                                <label for="sr22">SR22</label>
                                <input type="text" class="form-control" id="sr22" name="sr22">
                            </div>
                            <div class="form-group">
                                <label for="other_fee">Other Fee (if any)</label>
                                <input type="text" class="form-control" id="other_fee" name="other_fee">
                            </div>
                            <div class="form-group">
                                <label for="total_premium">Total Premium</label>
                                <input type="text" class="form-control" id="total_premium" name="total_premium">
                            </div>
                            <div class="form-group">
                                <label for="annual_premium">Annual Premium</label>
                                <input type="text" class="form-control" id="annual_premium" name="annual_premium">
                            </div>
                            <div class="form-group">
                                <label for="insured_items">Insured Items</label>
                                <textarea class="form-control" id="insured_items" name="insured_items" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="insured_drivers">Insured Drivers</label>
                                <textarea class="form-control" id="insured_drivers" name="insured_drivers" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="excluded_drivers">Excluded Drivers</label>
                                <textarea class="form-control" id="excluded_drivers" name="excluded_drivers" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="lien">Lien</label>
                                <input type="text" class="form-control" id="lien" name="lien">
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" style="height: 30px; width: 500px;" class="btn btn-primary btn-sm mr-2">Submit Form</button>
                        </div>
                    </div>
                    </form>
                    
                    {{-- div rate end --}}
                    
                </div>
            </div>
        </div>

            
@endsection



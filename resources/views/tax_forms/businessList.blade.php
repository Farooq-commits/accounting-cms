@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">


    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Business Registration List </h4>
         <p class="card-description"></p>

          <br>
          <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="card-title">Full Name</th>
                        <th class="card-title">Cell Number</th>
                        <th class="card-title">Email</th>
                        <th class="card-title">Type of Business</th>
                        <th class="card-title">Start-up Capital</th>
                        <th class="card-title">Name 1</th>
                        <th class="card-title">Name 2</th>
                        <th class="card-title">Name 3</th>
                        <th class="card-title">Business Cell Number</th>
                        <th class="card-title">Service Provider</th>
                        <th class="card-title">Service Provider 2</th>
                        <th class="card-title">Business Address</th>
                        <th class="card-title">City</th>
                        <th class="card-title">Province</th>
                        <th class="card-title">Postal Code</th>
                        <th class="card-title">Is Office Address</th>
                        <th class="card-title">Partner Name CNIC</th>
                        <th class="card-title">Partner CNIC</th>
                        <th class="card-title">Partner Phone</th>
                        <th class="card-title">Partner Service Provider</th>
                        <th class="card-title">Partner Ownership Percent</th>
                        <th class="card-title">Partner Number on CNIC</th>
                        <th class="card-title">Partner Address</th>
                        <th class="card-title">Partner Address Line 2</th>
                        <th class="card-title">Partner City</th>
                        <th class="card-title">Partner Province</th>
                        <th class="card-title">Partner Postal Code</th>
                        <th class="card-title">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr>
                        <td>{{ $item->full_name }}</td>
                        <td>{{ $item->cell_number }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->type_of_business }}</td>
                        <td>{{ $item->start_up_capital }}</td>
                        <td>{{ $item->name_1 }}</td>
                        <td>{{ $item->name_2 }}</td>
                        <td>{{ $item->name_3 }}</td>
                        <td>{{ $item->business_cell_number }}</td>
                        <td>{{ $item->service_provider }}</td>
                        <td>{{ $item->service_provider2 }}</td>
                        <td>{{ $item->business_address }}</td>
                        <td>{{ $item->city }}</td>
                        <td>{{ $item->province }}</td>
                        <td>{{ $item->postal_code }}</td>
                        <td>{{ $item->is_office_address }}</td>
                        <td>{{ $item->partner_name_cnic }}</td>
                        <td>{{ $item->partner_cnic }}</td>
                        <td>{{ $item->partner_phone }}</td>
                        <td>{{ $item->partner_service_provider }}</td>
                        <td>{{ $item->partner_ownership_percent }}</td>
                        <td>{{ $item->partner_number_on_cnic }}</td>
                        <td>{{ $item->partner_address }}</td>
                        <td>{{ $item->partner_address_line2 }}</td>
                        <td>{{ $item->partner_city }}</td>
                        <td>{{ $item->partner_province }}</td>
                        <td>{{ $item->partner_postal_code }}</td>
                        <td>{{ $item->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}


</div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

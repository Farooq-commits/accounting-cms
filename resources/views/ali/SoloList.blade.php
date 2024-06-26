@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">


    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Sole Proprietor List </h4>
         <p class="card-description"></p>
         @if(session('success'))
          <div class="alert alert-success">
              {{ session('success') }}
          </div>
      @endif

         <div class="table-responsive">
            <table class="table table-bordered">
               <thead>
                   <tr>
                       <th><h6 class="card-title">Business Name</h6></th>
                       <th><h6 class="card-title">Address Type</h6></th>
                       <th><h6 class="card-title">Unit</h6></th>
                       <th><h6 class="card-title">Complex Street</h6></th>
                       <th><h6 class="card-title">Area Locality</h6></th>
                       <th><h6 class="card-title">District</h6></th>
                       <th><h6 class="card-title">Town</h6></th>
                       <th><h6 class="card-title">City</h6></th>
                       <th><h6 class="card-title">Province</h6></th>
                       <th><h6 class="card-title">Postal Code</h6></th>
                       <th><h6 class="card-title">Telephone</h6></th>
                       <th><h6 class="card-title">Cell Phone</h6></th>
                       <th><h6 class="card-title">Fax</h6></th>
                       <th><h6 class="card-title">Email</h6></th>
                       <th><h6 class="card-title">Full Name</h6></th>
                       <th><h6 class="card-title">Nationality</h6></th>
                       <th><h6 class="card-title">CNIC/NICOP</h6></th>
                       <th><h6 class="card-title">Passport No</h6></th>
                       <th><h6 class="card-title">Relationship</h6></th>
                       <th><h6 class="card-title">Father/Husband Name</h6></th>
                       <th><h6 class="card-title">Address</h6></th>
                       <th><h6 class="card-title">Country</h6></th>
                       <th><h6 class="card-title">Occupation</h6></th>
                       <th><h6 class="card-title">NTN</h6></th>
                   </tr>
               </thead>
               <tbody>
                   @foreach($data as $item)
                       <tr>
                           <td>{{ $item->business_name }}</td>
                           <td>{{ $item->address_type }}</td>
                           <td>{{ $item->unit }}</td>
                           <td>{{ $item->complex_street }}</td>
                           <td>{{ $item->area_locality }}</td>
                           <td>{{ $item->district }}</td>
                           <td>{{ $item->town }}</td>
                           <td>{{ $item->city }}</td>
                           <td>{{ $item->province }}</td>
                           <td>{{ $item->postal_code }}</td>
                           <td>{{ $item->telephone }}</td>
                           <td>{{ $item->cell_phone }}</td>
                           <td>{{ $item->fax }}</td>
                           <td>{{ $item->email }}</td>
                           <td>{{ $item->full_name }}</td>
                           <td>{{ $item->nationality }}</td>
                           <td>{{ $item->cnic_nicop }}</td>
                           <td>{{ $item->passport_no }}</td>
                           <td>{{ $item->relationship }}</td>
                           <td>{{ $item->father_husband_name }}</td>
                           <td>{{ $item->address }}</td>
                           <td>{{ $item->country }}</td>
                           <td>{{ $item->occupation }}</td>
                           <td>{{ $item->ntn }}</td>
                       </tr>
                   @endforeach
               </tbody>
           </table>
        </div>
        


<br>



</div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

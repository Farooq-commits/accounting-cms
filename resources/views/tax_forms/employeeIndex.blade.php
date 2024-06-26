@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">


    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Employee Benefits List </h4>
         <p class="card-description"></p>

          <br>
          <div class="container mt-5">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered">
                   <thead>
                       <tr>
                           <th><h6 class="card-title">Name</h6></th>
                           <th><h6 class="card-title">Email</h6></th>
                           <th><h6 class="card-title">Phone</h6></th>
                           <th><h6 class="card-title">Business Name</h6></th>
                           <th><h6 class="card-title">Business Phone</h6></th>
                           <th><h6 class="card-title">Position</h6></th>
                           <th><h6 class="card-title">Activity</h6></th>
                           <th><h6 class="card-title">Website</h6></th>
                           <th><h6 class="card-title">Business Email</h6></th>
                           <th><h6 class="card-title">Business Address</h6></th>
                           <th><h6 class="card-title">Annual Turnover</h6></th>
                           <th><h6 class="card-title">Number of Employees</h6></th>
                           <th><h6 class="card-title">Life/Health Coverage</h6></th>
                           <th><h6 class="card-title">Retirement/Pension Plans</h6></th>
                           <th><h6 class="card-title">Provident Fund/Gratuity</h6></th>
                           <th><h6 class="card-title">EOBI Management</h6></th>
                           <th><h6 class="card-title">Payroll Management</h6></th>
                           <th><h6 class="card-title">Sales Tax Assistance</h6></th>
                           <th><h6 class="card-title">Accounting Assistance</h6></th>
                           <th><h6 class="card-title">Business Logo</h6></th>
                           <th><h6 class="card-title">Insurance Assistance</h6></th>
                           <th><h6 class="card-title">Professional Email</h6></th>
                           <th><h6 class="card-title">Website Need</h6></th>
                           <th><h6 class="card-title">Social Media Pages</h6></th>
                           <th><h6 class="card-title">Digital Marketing Assistance</h6></th>
                       </tr>
                   </thead>
                   <tbody>
                       @foreach($data as $item)
                           <tr>
                               <td>{{ $item->your_name }}</td>
                               <td>{{ $item->your_email }}</td>
                               <td>{{ $item->your_phone }}</td>
                               <td>{{ $item->business_name }}</td>
                               <td>{{ $item->business_phone }}</td>
                               <td>{{ $item->your_position }}</td>
                               <td>{{ $item->business_activity }}</td>
                               <td>{{ $item->website_address }}</td>
                               <td>{{ $item->business_email }}</td>
                               <td>{{ $item->business_address }}</td>
                               <td>{{ $item->annual_turnover }}</td>
                               <td>{{ $item->number_of_employees }}</td>
                               <td>{{ $item->life_health_coverage }}</td>
                               <td>{{ $item->retirement_pension_plans }}</td>
                               <td>{{ $item->provident_fund_gratuity }}</td>
                               <td>{{ $item->eobi_management }}</td>
                               <td>{{ $item->payroll_management }}</td>
                               <td>{{ $item->sales_tax_assistance }}</td>
                               <td>{{ $item->accounting_assistance }}</td>
                               <td>{{ $item->business_logo }}</td>
                               <td>{{ $item->insurance_assistance }}</td>
                               <td>{{ $item->business_email_professional }}</td>
                               <td>{{ $item->website_need }}</td>
                               <td>{{ $item->social_media_pages }}</td>
                               <td>{{ $item->digital_marketing_assistance }}</td>
                           </tr>
                       @endforeach
                   </tbody>
               </table>
            </div>
        </div>
      
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}


</div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

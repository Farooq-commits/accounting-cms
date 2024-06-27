@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        
         <h4 class="card-title">Company-PSEB </h4>
         <br>
         <p class="card-description"></p> 
        

         <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="registration_address">Registration Corporate Address</label>
                    <input type="text" class="form-control" id="registration_address" name="registration_address">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="cnic">CNIC</label>
                    <input type="text" class="form-control" id="cnic" name="cnic">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" class="form-control" id="contact" name="contact">
                </div>
            </div>
        </div>

        {{-- div end --}}

        <br>
        <p class="card-description">Corporate Details:</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="organization_name">Name of Organization</label>
                    <input type="text" class="form-control" id="organization_name" name="organization_name">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="url">URL</label>
                    <input type="text" class="form-control" id="url" name="url">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="organization_head">Organization Head in Pakistan</label>
                    <input type="text" class="form-control" id="organization_head" name="organization_head">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="stn">STN</label>
                    <input type="text" class="form-control" id="stn" name="stn">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="clients">Number of clients</label>
                    <input type="number" class="form-control" id="clients" name="clients">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="designation">Designation</label>
                    <input type="text" class="form-control" id="designation" name="designation">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="operational_address">Operational Address</label>
                    <input type="text" class="form-control" id="operational_address" name="operational_address">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="complete_address">Complete Corporate Address</label>
                    <input type="text" class="form-control" id="complete_address" name="complete_address">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="city">City</label>
                    <select class="form-control" id="city" name="city">
                        <option value="Vehari">Vehari</option>
                        <!-- Add more options here -->
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="establishment_date">Date of establishment</label>
                    <input type="date" class="form-control" id="establishment_date" name="establishment_date">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="business_email">Business Email</label>
                    <input type="email" class="form-control" id="business_email" name="business_email">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="business_contact">Business Contact</label>
                    <input type="text" class="form-control" id="business_contact" name="business_contact">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="business_ntn">Business NTN</label>
                    <input type="text" class="form-control" id="business_ntn" name="business_ntn">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="years">No of Years</label>
                    <select class="form-control" id="years" name="years">
                        <option value="1">1</option>
                        <!-- Add more options here -->
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Select Corporate/Legal Structure:</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="legal_structure">Corporate/Legal Structure</label>
                    <select class="form-control" id="legal_structure" name="legal_structure">
                        <option value="Proprietorship">Proprietorship</option>
                        <!-- Add more options here -->
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="call_center_type">Type of Call Center</label>
                    <select class="form-control" id="call_center_type" name="call_center_type">
                        <option value="International">International</option>
                        <!-- Add more options here -->
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="inbound_outbound">Inbound/Outbound</label>
                    <select class="form-control" id="inbound_outbound" name="inbound_outbound">
                        <option value="Inbound">Inbound</option>
                        <!-- Add more options here -->
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="inbound_traffic">Inbound Traffic (%)</label>
                    <input type="number" class="form-control" id="inbound_traffic" name="inbound_traffic">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="outbound_traffic">Outbound Traffic (%)</label>
                    <input type="number" class="form-control" id="outbound_traffic" name="outbound_traffic">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="contact">Contact (Phone)</label>
                    <input type="text" class="form-control" id="contact" name="contact">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="designation">Designation</label>
                    <input type="text" class="form-control" id="designation" name="designation">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="mobile_number">Contact (Mobile)</label>
                    <input type="text" class="form-control" id="mobile_number" name="mobile_number">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">EMPLOYMENT AND HUMAN RESOURCES</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="call_center_seats">Call Center Seats</label>
                    <input type="number" class="form-control" id="call_center_seats" name="call_center_seats">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="it_professionals">IT Professionals</label>
                    <input type="number" class="form-control" id="it_professionals" name="it_professionals">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="marketing_professionals">Marketing Professionals</label>
                    <input type="number" class="form-control" id="marketing_professionals" name="marketing_professionals">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="other_staff">Other Staff</label>
                    <input type="number" class="form-control" id="other_staff" name="other_staff">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="total_employees">Total Employees</label>
                    <input type="number" class="form-control" id="total_employees" name="total_employees">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">OFFICE SPACE</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="current_location">Current Location</label>
                    <select class="form-control" id="current_location" name="current_location">
                        <option value="Owned">Owned</option>
                        <option value="Rented">Rented</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="rent_per_month">Rent per month (in PKR)</label>
                    <input type="number" class="form-control" id="rent_per_month" name="rent_per_month">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="covered_area">Covered Area (sq.ft.)</label>
                    <input type="number" class="form-control" id="covered_area" name="covered_area">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">PRIMARY CONNECTIVITY</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="bandwidth_provider">Bandwidth Provider</label>
                    <select class="form-control" id="bandwidth_provider" name="bandwidth_provider">
                        <!-- Options for bandwidth providers -->
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="media">Media</label>
                    <select class="form-control" id="media" name="media">
                        <!-- Options for media -->
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="backup">Backup</label>
                    <select class="form-control" id="backup" name="backup">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="bandwidth_mbps">Bandwidth (mbps)</label>
                    <input type="number" class="form-control" id="bandwidth_mbps" name="bandwidth_mbps">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="bandwidth_type">Bandwidth Type</label>
                    <select class="form-control" id="bandwidth_type" name="bandwidth_type">
                        <option value="Dedicated">Dedicated</option>
                        <option value="Non-dedicated">Non-dedicated</option>
                        <option value="Fiber">Fiber</option>
                    </select>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="ips_whitelisted">Number of IPs to be whitelisted</label>
                    <select class="form-control" id="ips_whitelisted" name="ips_whitelisted">
                        <!-- Options for number of IPs to be whitelisted -->
                    </select>
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">REVENUE INFORMATION</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="export_revenue">Export Revenue during last year in US $</label>
                    <input type="number" class="form-control" id="export_revenue" name="export_revenue">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="reporting_period_from">Period of reporting from</label>
                    <input type="date" class="form-control" id="reporting_period_from" name="reporting_period_from">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="domestic_revenue">Domestic revenue during last financial year (PKR)</label>
                    <input type="number" class="form-control" id="domestic_revenue" name="domestic_revenue">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="reporting_period_to">Period of reporting to</label>
                    <input type="date" class="form-control" id="reporting_period_to" name="reporting_period_to">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="revenue_remittance">Revenue remitted to Pakistan last year (US$)</label>
                    <input type="number" class="form-control" id="revenue_remittance" name="revenue_remittance">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="total_tax_paid">Total taxes paid in last year (in PKR)</label>
                    <input type="number" class="form-control" id="total_tax_paid" name="total_tax_paid">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="reporting_from">Domestic reporting from</label>
                    <input type="text" class="form-control" id="reporting_from" name="reporting_from">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="reporting_to">Domestic reporting to</label>
                    <input type="text" class="form-control" id="reporting_to" name="reporting_to">
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">EXPORT REVENUE DISTRIBUTION DURING LAST FINACIAL YEAR</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="north_america">North America</label>
                    <input type="number" class="form-control" id="north_america" name="north_america">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="europe">Europe</label>
                    <input type="number" class="form-control" id="europe" name="europe">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="middle_east">Middle East</label>
                    <input type="number" class="form-control" id="middle_east" name="middle_east">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="australia">Australia</label>
                    <input type="number" class="form-control" id="australia" name="australia">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="south_america">South America</label>
                    <input type="number" class="form-control" id="south_america" name="south_america">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="asia">Asia</label>
                    <input type="number" class="form-control" id="asia" name="asia">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="others">Others</label>
                    <input type="number" class="form-control" id="others" name="others">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="total">Total</label>
                    <input type="number" class="form-control" id="total" name="total" >
                </div>
            </div>
        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">INCUBATION CENTRE DETAILS</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="incubation_center">Are you based in Incubation Center?</label>
                    <select class="form-control" id="incubation_center" name="incubation_center">
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="name_of_incubation_center">Name of Incubation Center</label>
                    <input type="text" class="form-control" id="name_of_incubation_center" name="name_of_incubation_center">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="address_of_incubation_center">Address of Incubation Center</label>
                    <input type="text" class="form-control" id="address_of_incubation_center" name="address_of_incubation_center">
                </div>
            </div>
        </div>
        
        {{-- div end --}}


<br>

<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

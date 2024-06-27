@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        
         <h4 class="card-title">BPO/CALL CENTER REGISTRATION </h4>
         <br>
         <p class="card-description">Detail of Owner or any one of Shareholder/Partner:        </p> 
        

         <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="full_name">Initial Registration with Full Name (*)</label>
                    <input type="text" class="form-control" id="full_name" name="full_name">
                </div>
                <div class="form-group">
                    <label for="corporate_address">Initial Registration Corporate Address (*)</label>
                    <input type="text" class="form-control" id="corporate_address" name="corporate_address">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="registration_email">Initial Registration Registration Email (*)</label>
                    <input type="email" class="form-control" id="registration_email" name="registration_email">
                </div>
                <div class="form-group">
                    <label for="cnic">CNIC (*)</label>
                    <input type="text" class="form-control" id="cnic" name="cnic">
                </div>
                <div class="form-group">
                    <label for="contact_no">Initial Registration Contact No (*)</label>
                    <input type="text" class="form-control" id="contact_no" name="contact_no">
                </div>
            </div>

        </div>
        {{-- div end --}}

        <br>
        <p class="card-description">Corporate Details:        </p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="organization_name">Name of Organization (*)</label>
                    <input type="text" class="form-control" id="organization_name" name="organization_name">
                </div>
                <div class="form-group">
                    <label for="contact_phone">Contact (Phone) (*)</label>
                    <input type="text" class="form-control" id="contact_phone" name="contact_phone">
                </div>
                <div class="form-group">
                    <label for="url">Url</label>
                    <input type="text" class="form-control" id="url" name="url">
                </div>
                <div class="form-group">
                    <label for="organization_head">Organization Head in Pakistan (*)</label>
                    <input type="text" class="form-control" id="organization_head" name="organization_head">
                </div>
                <div class="form-group">
                    <label for="number_of_clients">Number of Clients</label>
                    <input type="text" class="form-control" id="number_of_clients" name="number_of_clients">
                </div>
                <div class="form-group">
                    <label for="stn">STN</label>
                    <input type="text" class="form-control" id="stn" name="stn">
                </div>

                <div class="form-group">
                    <label for="designation">Designation (*)</label>
                    <input type="text" class="form-control" id="designation" name="designation">
                </div>

                <div class="form-group">
                    <label for="operational_address">Operational Address (*)</label>
                    <input type="text" class="form-control" id="operational_address" name="operational_address">
                </div>


            </div>
            <div class="col-md-6">

               

                <div class="form-group">
                    <label for="complete_corporate_address">Complete Corporate Address</label>
                    <input type="text" class="form-control" id="complete_corporate_address" name="complete_corporate_address">
                </div>
                <div class="form-group">
                    <label for="city">City (Operational Location) (*)</label>
                    <select class="form-control" id="city" name="city">
                        <option value="">Select City</option>
                        <!-- Add city options here -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="establishment_date">Date Of Establishment (*)</label>
                    <input type="date" class="form-control" id="establishment_date" name="establishment_date">
                </div>
                <div class="form-group">
                    <label for="business_ntn">Business NTN (*)</label>
                    <input type="text" class="form-control" id="business_ntn" name="business_ntn">
                </div>
                <div class="form-group">
                    <label for="email_organization_head">Email (Organizational Head in Pakistan) (*)</label>
                    <input type="email" class="form-control" id="email_organization_head" name="email_organization_head">
                </div>
                <div class="form-group">
                    <label for="contact_organization_head">Contact No (Organizational Head in Pakistan) (*)</label>
                    <input type="text" class="form-control" id="contact_organization_head" name="contact_organization_head">
                </div>
                <div class="form-group">
                    <label for="registration_years">No of Years (Intend to apply for registration) (*)</label>
                    <select class="form-control" id="registration_years" name="registration_years">
                        <option value="">Select No of Years</option>
                        <!-- Add year options here -->
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}
        
        <br>
        <p class="card-description">Select Corporate/Legal Structure:</p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="legal_structure">Corporate/Legal Structure (*)</label>
                    <select class="form-control" id="legal_structure" name="legal_structure">
                        <option value="">Select Corporate/Legal Structure</option>
                        <option value="Proprietorship">Proprietorship</option>
                        <option value="Partnership">Partnership</option>
                        <option value="Registered Firm">Registered Firm</option>
                        <option value="Pvt (Ltd)">Pvt (Ltd)</option>
                        <option value="SMC-(Pvt)Ltd">SMC-(Pvt)Ltd</option>
                        <option value="LLP">LLP</option>
                        <option value="Public Limited">Public Limited</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="call_center_type">Type of Call Center (*)</label>
                    <select class="form-control" id="call_center_type" name="call_center_type">
                        <option value="">Select Type of Call Center</option>
                        <option value="International">International</option>
                        <option value="Domestic">Domestic</option>
                        <option value="Blended">Blended</option>
                    </select>
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Nature Of Call Center:</p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="inbound_outbound">Inbound/Outbound (*)</label>
                    <select class="form-control" id="inbound_outbound" name="inbound_outbound">
                        <option value="">Select Inbound/Outbound</option>
                        <option value="Inbound">Inbound</option>
                        <option value="Outbound">Outbound</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="inbound_traffic">Inbound traffic (%)</label>
                    <input type="text" class="form-control" id="inbound_traffic" name="inbound_traffic">
                </div>
                <div class="form-group">
                    <label for="outbound_traffic">Outbound traffic (%)</label>
                    <input type="text" class="form-control" id="outbound_traffic" name="outbound_traffic">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Contact Person for PSEB:</p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="contact_name">Name (*)</label>
                    <input type="text" class="form-control" id="contact_name" name="contact_name">
                </div>
                <div class="form-group">
                    <label for="contact_email">Email (*)</label>
                    <input type="email" class="form-control" id="contact_email" name="contact_email">
                </div>
                <div class="form-group">
                    <label for="contact_phone">Contact (Phone)</label>
                    <input type="text" class="form-control" id="contact_phone" name="contact_phone">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="contact_designation">Designation (*)</label>
                    <input type="text" class="form-control" id="contact_designation" name="contact_designation">
                </div>
                <div class="form-group">
                    <label for="contact_mobile">Contact (Mobile) (*)</label>
                    <input type="text" class="form-control" id="contact_mobile" name="contact_mobile">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Employment and Human Resources:        </p>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="call_center_seats">Call Centers Seats (*)</label>
                    <input type="text" class="form-control" id="call_center_seats" name="call_center_seats">
                </div>
                <div class="form-group">
                    <label for="it_professionals">IT Professionals (*)</label>
                    <input type="text" class="form-control" id="it_professionals" name="it_professionals">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="marketing_professionals">Marketing Professionals</label>
                    <input type="text" class="form-control" id="marketing_professionals" name="marketing_professionals">
                </div>
                <div class="form-group">
                    <label for="other_staff">Other Staff</label>
                    <input type="text" class="form-control" id="other_staff" name="other_staff">
                </div>
                <div class="form-group">
                    <label for="total_employees">Total Employees (*)</label>
                    <input type="text" class="form-control" id="total_employees" name="total_employees">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

        <br>
        <p class="card-description">Office Space:</p>

        <div class="form-group">
            <label for="current_location">Current Location (*)</label>
            <select class="form-control" id="current_location" name="current_location">
                <option value="Owned">Owned</option>
                <option value="Rented">Rented</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="rent_per_month">Rent per month(in PKR)</label>
                    <input type="text" class="form-control" id="rent_per_month" name="rent_per_month">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="covered_area">Covered Area (sq.ft.)</label>
                    <input type="text" class="form-control" id="covered_area" name="covered_area">
                </div>
            </div>

        </div>
        
        {{-- div end --}}

         <br>
         <p class="card-description">Primary Connectivity:</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="bandwidth_provider">Bandwidth Provider (*)</label>
                    <select class="form-control" id="bandwidth_provider" name="bandwidth_provider">
                        <option value="PTCL">PTCL</option>
                        <option value="Wi-Tribe">Wi-Tribe</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="media">Media (*)</label>
                    <select class="form-control" id="media" name="media">
                        <option value="Wireless">Wireless</option>
                        <option value="NonWireless">NonWireless</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="backup">Backup(If any)</label>
                    <select class="form-control" id="backup" name="backup">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="bandwidth">Bandwidth (mbps)</label>
                    <input type="text" class="form-control" id="bandwidth" name="bandwidth">
                </div>
                <div class="form-group">
                    <label for="bandwidth_type">Bandwidth Type</label>
                    <select class="form-control" id="bandwidth_type" name="bandwidth_type">
                        <option value="Dedicated">Dedicated</option>
                        <option value="Nondedicated">Nondedicated</option>
                        <option value="Fiber">Fiber</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="whitelisted_ips">Number of IPs to be whitelisted</label>
                    <select class="form-control" id="whitelisted_ips" name="whitelisted_ips">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
                <div class="form-group">
                    <label for="ips">Enter Ips here (comma separated)</label>
                    <input type="text" class="form-control" id="ips" name="ips">
                </div>
            </div>

        </div>
        
		 {{-- div end --}}

         <br>
         <p class="card-description">Revenue Information:</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="export_revenue">Export Revenue during last year in US $ (*)</label>
                    <input type="text" class="form-control" id="export_revenue" name="export_revenue">
                </div>
                <div class="form-group">
                    <label for="reporting_from">Period of reporting from</label>
                    <input type="date" class="form-control" id="reporting_from" name="reporting_from">
                </div>
                <div class="form-group">
                    <label for="domestic_revenue">Domestic revenue during last financial year (PKR)</label>
                    <input type="text" class="form-control" id="domestic_revenue" name="domestic_revenue">
                </div>
                <div class="form-group">
                    <label for="domestic_reporting_from">Domestic reporting from</label>
                    <input type="date" class="form-control" id="domestic_reporting_from" name="domestic_reporting_from">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="revenue_remittance">Revenue remitted to Pakistan last year (US$)</label>
                    <input type="text" class="form-control" id="revenue_remittance" name="revenue_remittance">
                </div>
                <div class="form-group">
                    <label for="reporting_to">Period of reporting to</label>
                    <input type="date" class="form-control" id="reporting_to" name="reporting_to">
                </div>
                <div class="form-group">
                    <label for="taxes_paid">Total taxes paid in last year (in PKR)</label>
                    <input type="text" class="form-control" id="taxes_paid" name="taxes_paid">
                </div>
                <div class="form-group">
                    <label for="domestic_reporting_to">Domestic reporting to</label>
                    <input type="date" class="form-control" id="domestic_reporting_to" name="domestic_reporting_to">
                </div>
            </div>

        </div>
        
		 {{-- div end --}}


         <br>
         <p class="card-description">Export Revenue distribution during last financial year (%):</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="north_america">North America</label>
                    <input type="text" class="form-control" id="north_america" name="north_america">
                </div>
                <div class="form-group">
                    <label for="europe">Europe</label>
                    <input type="text" class="form-control" id="europe" name="europe">
                </div>
                <div class="form-group">
                    <label for="australia">Australia</label>
                    <input type="text" class="form-control" id="australia" name="australia">
                </div>
                <div class="form-group">
                    <label for="middle_east">Middle East</label>
                    <input type="text" class="form-control" id="middle_east" name="middle_east">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="south_america">South America</label>
                    <input type="text" class="form-control" id="south_america" name="south_america">
                </div>
                <div class="form-group">
                    <label for="asia">Asia</label>
                    <input type="text" class="form-control" id="asia" name="asia">
                </div>
                <div class="form-group">
                    <label for="africa">Africa</label>
                    <input type="text" class="form-control" id="africa" name="africa">
                </div>
                <div class="form-group">
                    <label for="others">Others</label>
                    <input type="text" class="form-control" id="others" name="others">
                </div>
            </div>

        </div>
        
		 {{-- div end --}}

         <br>
         <p class="card-description">Incubation Center Details:</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="incubation_center">Are you based in Incubation Center?</label>
                    <select class="form-control" id="incubation_center" name="incubation_center">
                        <option value="No">No</option>
                        <option value="Yes">Yes</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="incubation_center_name">Name of Incubation Center</label>
                    <input type="text" class="form-control" id="incubation_center_name" name="incubation_center_name">
                </div>
                <div class="form-group">
                    <label for="incubation_center_address">Address of Incubation Center</label>
                    <input type="text" class="form-control" id="incubation_center_address" name="incubation_center_address">
                </div>
            </div>

        </div>
        
		 {{-- div end --}}

         <br>
         <p class="card-description">Documents:</p>

          <div class="row">
            <div class="form-group">
                <label for="cnic_documents">Complete owner/directors/partners CNIC (pdf or Jpeg)</label>
                <input type="file" class="form-control" id="cnic_documents" name="cnic_documents" accept=".pdf,.jpeg">
                <small>Attachment size should be less than 2 MB.</small>
            </div>
            
        </div>
		 {{-- div end --}}

         <br>
         <p class="card-description">Declaration:</p>

          <div class="row">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation1" name="confirmation1">
                <label class="form-check-label" for="confirmation1">
                    We confirm that the information provided by us in this form is correct and it is open for inspection/verification by PSEB.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation2" name="confirmation2">
                <label class="form-check-label" for="confirmation2">
                    We undertake that the call center operation will not be misused or used for any other purpose other than call center operation.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation3" name="confirmation3">
                <label class="form-check-label" for="confirmation3">
                    We undertake that all telecom services for call center operation shall be obtained from a PTA authorized telecom service provider only.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation4" name="confirmation4">
                <label class="form-check-label" for="confirmation4">
                    Any grey traffic on call center IP’s will be treated as an illegal operation by PTA.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation5" name="confirmation5">
                <label class="form-check-label" for="confirmation5">
                    In case of any type of misuse of call center operation, call center registration shall immediately be cancelled by PSEB and the PTA/ licensed telecom service provider shall be authorized to immediately terminate services and undertake legal action under the relevant laws of Pakistan.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation6" name="confirmation6">
                <label class="form-check-label" for="confirmation6">
                    Authorized Government security agencies will have the right to intercept the traffic/data originated/terminated at the call centers for the purpose of analysis and scrutiny.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation7" name="confirmation7">
                <label class="form-check-label" for="confirmation7">
                    I/we do agree to update PSEB immediately in case of any change in connectivity information provided in this form. I do understand that failing to do so may result in delisting/blocking of my IP addresses(s) by PTA.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation8" name="confirmation8">
                <label class="form-check-label" for="confirmation8">
                    I/We understand that this certificate is for call center registration/renewal only with no legal obligation on part of PSEB.
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="confirmation9" name="confirmation9">
                <label class="form-check-label" for="confirmation9">
                    We hereby confirm that the Application Form has been read and understood fully and agree upon all conditions set forth in the form.
                </label>
            </div>
            
        </div>
		 {{-- div end --}}


         <br>
         <p class="card-description">In order to receive regular updates, please subscribe our newsletter.</p>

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

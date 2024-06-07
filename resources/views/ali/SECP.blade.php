@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Business Registration forms</h4>
             <p class="card-description">Company Name Reservation and Incorporation </p>


<div class="row">

<!-- Company Details -->
<div class="col-md-12">
    <h5 class="card-subtitle">Proposed Company Information</h5>
    <p>Enter company name without company kind i.e. (PVT) Limited, (SMC-PVT) Limited, Limited) Propose three options for name reservation in the order of priority Please do not enter Kind of company while entering proposed name    </p>
</div>


<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Type of Company</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_type" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Company's Proposed Name (Option 1)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_name_option1" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Meaning / Significance of Proposed Company Names / Non Dictionary Words / Abbreviations (Option 1)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="meaning_option1" />
        </div>
    </div>
</div>

<!-- Repeat the above three blocks for Options 2 to 5 -->

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Principal Line of Business</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="principal_line_of_business" />
        </div>
    </div>
</div>

<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-12 col-form-label">If any local/foreign company or entity exists with identical or similar name, please mention your relationship with such company or entity along with board resolution/NOC showing no objection on registration of a company with similar name</label>
        <div class="col-sm-12">
            <textarea class="form-control" name="relationship_with_existing_company"></textarea>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">If the company intends to adopt tables contained in First Schedule to the Companies Act, 2017(XIX of 2017) as its articles of association (choose one)</label>
        <div class="col-sm-6">
            <select class="form-control" name="articles_of_association">
                <option value="Table A- Part I">Table A- Part I (Articles of association of company limited by shares)</option>
                <option value="Table A- Part II">Table A- Part II (Articles of association of single-member company limited by shares)</option>
            </select>
        </div>
    </div>
</div>


<div class="col-md-12">
    <h5 class="card-subtitle">Company Information</h5>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Address Type</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_address_type" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_unit" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complex/Street</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area/Locality:</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Town</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Province</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Postal Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Telephone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cell Phone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Email</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Holding Company (if applicable)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_complex_street" />
        </div>
    </div>
</div>


<div class="col-md-12">
    <h5 class="card-subtitle">Capital Structure</h5>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Kind of Share</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="share_kind" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Class of Share</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="share_class" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Per Share Value</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="share_value" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Authorized Capital Shares</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="authorized_capital_shares" />
        </div>
    </div>
</div>

<div class="col-md-12">
    <button type="button" class="btn btn-primary">Add More</button>
</div>


<div class="col-md-12">
    <h5 class="card-subtitle">Details of Subscribers, Partner, Directors And Chief Executive Officer</h5>
</div>

<!-- Name and Surname (Present and Former) In Full -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Name and Surname (Present and Former) In Full</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="full_name" />
        </div>
    </div>
</div>

<!-- Designation Director/Shareholder (specify) -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Designation Director/Shareholder (specify)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="designation" />
        </div>
    </div>
</div>

<!-- Nature of Directorship -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Nature of Directorship</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="directorship_nature" />
        </div>
    </div>
</div>

<!-- Entity Nominating the Director -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Entity Nominating the Director</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="nominating_entity" />
        </div>
    </div>
</div>
<!-- Nationality (With Former Nationality and Nationality of the Origin If different) -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Nationality (With Former Nationality and Nationality of the Origin If different)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="nationality" />
        </div>
    </div>
</div>

<!-- CNIC/NICOP (Pakistani National) -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">CNIC/NICOP (Pakistani National)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="cnic_nicop" />
        </div>
    </div>
</div>

<!-- Passport No (In Case of Foreigner) -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Passport No (In Case of Foreigner)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="passport_no" />
        </div>
    </div>
</div>

<!-- Relationship -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Relationship</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="relationship" />
        </div>
    </div>
</div>

<!-- Father / Husband Name in Full -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Father / Husband Name in Full</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="father_husband_name" />
        </div>
    </div>
</div>

<!-- Residential Address / Registered Office Address or Principal Office -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Residential Address / Registered Office Address or Principal Office</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address" />
        </div>
    </div>
</div>
<!-- City -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city" />
        </div>
    </div>
</div>

<!-- Province -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Province</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="province" />
        </div>
    </div>
</div>

<!-- Country -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Country</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="country" />
        </div>
    </div>
</div>

<!-- Postal Code -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Postal Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="postal_code" />
        </div>
    </div>
</div>

<!-- Occupation -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Occupation</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="occupation" />
        </div>
    </div>
</div>

<!-- NTN (National Tax No.) -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">NTN (National Tax No.)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="ntn" />
        </div>
    </div>
</div>

<!-- Kind of Share -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Kind of Share</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="kind_of_share" />
        </div>
    </div>
</div>

<!-- Class of Share -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Class of Share</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="class_of_share" />
        </div>
    </div>
</div>
<!-- Number of Shares (Subscribers) -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Number of Shares (Subscribers)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="number_of_shares" />
        </div>
    </div>
</div>

<!-- Company Name -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Company Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_name" />
        </div>
    </div>
</div>

<!-- Incorporation Registration No. -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Incorporation Registration No.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="incorporation_registration_no" />
        </div>
    </div>
</div>

<!-- Company Address -->
<div class="col-md-12">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Company Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_address" />
        </div>
    </div>
</div>

<!-- Add more fields for Shares if necessary -->
<!-- Add more fields for Shares if necessary -->
<div class="col-md-12">
    <button type="button" class="btn btn-primary" id="addMoreShares">Add More</button>
</div>


<!-- Applicant Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Applicant Information</h5>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Full Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_full_name" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">ID Type</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_id_type" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">ID No.</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_id_no" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Email</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_email" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Telephone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_telephone" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Applicant Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_address" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="applicant_city" />
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Today's Date</label>
        <div class="col-sm-6">
            <input type="checkbox" name="today_date_checkbox" />
        </div>
    </div>
</div>






</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

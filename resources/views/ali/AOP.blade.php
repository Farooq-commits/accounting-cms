@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Business Registration forms</h4>
             {{-- <p class="card-description">Business </p> --}}


<div class="row">

<!-- Company Details -->
<div class="col-md-12">
    <h5 class="card-subtitle">Company Details</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Company Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_name" />
        </div>
    </div>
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
        <label class="col-sm-6 col-form-label">Area/Locality</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_area_locality" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_district" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Town</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_town" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_city" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Province</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_province" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Postal Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_postal_code" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Telephone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_telephone" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cell Phone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_cell_phone" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_fax" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Email</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="company_email" />
        </div>
    </div>
</div>
<!-- Add more fields for Company if necessary -->

<!-- Partner Details -->
<div class="col-md-12">
    <h5 class="card-subtitle">Partner Details</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Name and Surname (Present and Former) In Full</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_name" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Nationality (With Former Nationality and Nationality of the Origin If different)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_nationality" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">CNIC/NICOP (Pakistani National)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_cnic" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Passport No (In Case of Foreigner)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_passport_no" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Relationship</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_relationship" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Father / Husband Name in Full</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_father_husband_name" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Residential Address / Registered Office Address or Principal Office</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_residential_address" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_city" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Province</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_province" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Country</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_country" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Postal Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_postal_code" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Occupation</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_occupation" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">NTN (National Tax No.)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="partner_ntn" />
        </div>
    </div>
</div>
<!-- Add more fields for Partner if necessary -->
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">(+)</label>
        <div class="col-sm-6">
            <button type="button" class="btn btn-primary" id="addPartner">Add More</button>
        </div>
    </div>
</div>




</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

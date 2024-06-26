@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Quote/BusinessRegistrationforms/SoleProprietor')}}" method="Post" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Business Registration forms</h4>
             {{-- <p class="card-description">Business </p> --}}


<div class="row">

<!-- Business Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Business Information</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Business Name</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="business_name" />
        </div>
    </div>
</div>

<!-- Address Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Address Information</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Address Type</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address_type" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Unit</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="unit" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Complex/Street</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="complex_street" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Area/Locality</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="area_locality" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">District</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="district" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Town</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="town" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Province</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="province" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Postal Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="postal_code" />
        </div>
    </div>
</div>

<!-- Contact Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Contact Information</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Telephone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="telephone" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Cell Phone</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="cell_phone" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Fax</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="fax" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Email</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="email" />
        </div>
    </div>
</div>


<!-- Personal Information -->
<div class="col-md-12">
    <h5 class="card-subtitle">Personal Information</h5>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Name and Surname (Present and Former) In Full</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="full_name" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Nationality (With Former Nationality and Nationality of the Origin If different)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="nationality" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">CNIC/NICOP (Pakistani National)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="cnic_nicop" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Passport No (In Case of Foreigner)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="passport_no" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Relationship</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="relationship" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Father / Husband Name in Full</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="father_husband_name" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Residential Address / Registered Office Address or Principal Office</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="address" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">City</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="city" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Province</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="province" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Country</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="country" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Postal Code</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="postal_code" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">Occupation</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="occupation" />
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group row">
        <label class="col-sm-6 col-form-label">NTN (National Tax No.)</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="ntn" />
        </div>
    </div>
</div>

<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>




</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

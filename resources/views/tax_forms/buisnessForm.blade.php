@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Business/Form')}}" method="Post" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">
        @if ($errors->any())
        <div class="col-md-12">
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

        <h4 class="card-title">Business Registration </h4>
         <p class="card-description"></p>

          <br>
          <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="address_type">Address Type</label>
                    <select id="address_type" name="address_type" class="form-control">
                        <option value="home">Home</option>
                        <option value="office">Office</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="unit">Unit</label>
                    <input type="text" id="unit" name="unit" class="form-control">
                </div>
                <div class="form-group">
                    <label for="complex_street">Complex/Street</label>
                    <input type="text" id="complex_street" name="complex_street" class="form-control">
                </div>
                <div class="form-group">
                    <label for="area_locality">Area/Locality</label>
                    <input type="text" id="area_locality" name="area_locality" class="form-control">
                </div>
                <div class="form-group">
                    <label for="district">District</label>
                    <input type="text" id="district" name="district" class="form-control">
                </div>
                <div class="form-group">
                    <label for="town">Town</label>
                    <input type="text" id="town" name="town" class="form-control">
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" class="form-control">
                </div>
                <div class="form-group">
                    <label for="province">Province</label>
                    <input type="text" id="province" name="province" class="form-control">
                </div>
                <div class="form-group">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code" class="form-control">
                </div>
                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control">
                </div>
                <div class="form-group">
                    <label for="cell_phone">Cell Phone</label>
                    <input type="text" id="cell_phone" name="cell_phone" class="form-control">
                </div>
                <div class="form-group">
                    <label for="fax">Fax</label>
                    <input type="text" id="fax" name="fax" class="form-control">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="full_name">Name and Surname (Present and Former) In Full</label>
                    <input type="text" id="full_name" name="full_name" class="form-control">
                </div>
                <div class="form-group">
                    <label for="nationality">Nationality (With Former Nationality and Nationality of the Origin If different)</label>
                    <input type="text" id="nationality" name="nationality" class="form-control">
                </div>
                <div class="form-group">
                    <label for="cnic_nicop">CNIC/NICOP (Pakistani National)</label>
                    <input type="text" id="cnic_nicop" name="cnic_nicop" class="form-control">
                </div>
                <div class="form-group">
                    <label for="passport_no">Passport No (In Case of Foreigner)</label>
                    <input type="text" id="passport_no" name="passport_no" class="form-control">
                </div>
                <div class="form-group">
                    <label for="relationship">Relationship</label>
                    <select id="relationship" name="relationship" class="form-control">
                        <option value="self">Self</option>
                        <option value="father">Father</option>
                        <option value="mother">Mother</option>
                        <option value="spouse">Spouse</option>
                        <option value="sibling">Sibling</option>
                        <option value="child">Child</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="father_husband_name">Father / Husband Name in Full</label>
                    <input type="text" id="father_husband_name" name="father_husband_name" class="form-control">
                </div>
                <div class="form-group">
                    <label for="address">Residential Address / Registered Office Address or Principal Office</label>
                    <input type="text" id="address" name="address" class="form-control">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="res_city">City</label>
                    <input type="text" id="res_city" name="res_city" class="form-control">
                </div>
                <div class="form-group">
                    <label for="res_province">Province</label>
                    <input type="text" id="res_province" name="res_province" class="form-control">
                </div>
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" class="form-control">
                </div>
                <div class="form-group">
                    <label for="res_postal_code">Postal Code</label>
                    <input type="text" id="res_postal_code" name="res_postal_code" class="form-control">
                </div>
                <div class="form-group">
                    <label for="occupation">Occupation</label>
                    <input type="text" id="occupation" name="occupation" class="form-control">
                </div>
                <div class="form-group">
                    <label for="ntn">NTN (National Tax No.)</label>
                    <input type="text" id="ntn" name="ntn" class="form-control">
                </div>
            </div>
   
        
        </div>

<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</div></div>
</form>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

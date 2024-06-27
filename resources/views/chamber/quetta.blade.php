@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Chamber/Quetta')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        
         <h4 class="card-title">Quetta </h4>
         <br>
         <p class="card-description">Quetta Info</p> 
        

        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Station:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="station" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Applicant Sign:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="applicant_sign" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Proposed by MR:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proposed_by_mr" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="membership_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Signature:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="signature" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Representative of Ms:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="representative_of_ms" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Seconded by MR:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_by_mr" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_membership_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Signature:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_signature" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Representative of Ms:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_representative_of_ms" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_address" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Applicant:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="applicant_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="firm_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone:</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="telephone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Cell:</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="cell" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Fax:</label>
                    <div class="col-sm-6">
                        <input type="tel" class="form-control" name="fax" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Office:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="office" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">CNIC:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="cnic" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Proof of Location:</label>
                    <div class="col-sm-6">
                        <input type="file" class="form-control" name="proof_of_location" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">NTN Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ntn_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Bank:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="bank_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Year of Establishment:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="year_of_establishment" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Line:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_line" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Principle:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="principle" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Others:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="others" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Station:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="station" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Date:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Signature with Stamp:</label>
                    <div class="col-sm-9">
                        <input type="file" class="form-control" name="signature_with_stamp" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership Fees:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="membership_fees" />
                    </div>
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

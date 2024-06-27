@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        
         <h4 class="card-title">Pishawar </h4>
         <p class="card-description">Pishawar Info</p> 
        


         <div class="row">

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership No:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="membership_no" />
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
                    <label class="col-sm-6 col-form-label">Name of Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="firm_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Nature of Business:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="nature_of_business" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Proprietor:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proprietor" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Representation of the Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="firm_representation" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Designation:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="designation" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">National Tax Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ntn" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">GST No:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="gst_no" />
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
                    <label class="col-sm-6 col-form-label">Business Phone:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Residence Phone:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="residence_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Mobile No:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mobile_no" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Fax:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="fax" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Email:</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Next of Kin Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="next_of_kin_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Next of Kin Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="next_of_kin_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Next of Kin Phone:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="next_of_kin_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Website:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="website" />
                    </div>
                </div>
            </div>
            
            
         </div>
         {{-- div end --}}

         
         <br>
         <p class="card-description">PERSON WHO WILL REPRESENT THE FIRM</p> 


         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Full Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="full_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Designation:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="designation" />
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
                    <label class="col-sm-6 col-form-label">NTN:</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="ntn" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Tax Challan:</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="tax_challan" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Partnership Deed:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="partnership_deed" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Photographs of Person Representing the Chamber:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="representative_photos" />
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
         <p class="card-description">OTHER REQUIRED DOCUMENTS</p> 

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">MOA (Memorandum of Association):</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="moa" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">SECP Certificate:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="secp_certificate" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Form 29:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="form_29" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Certificate of Incorporation:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="certificate_of_incorporation" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Bank Account Maintenance Documents:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="bank_account_maintenance" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Rent Agreement:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="rent_agreement" />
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
                    <label class="col-sm-6 col-form-label">NTN:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ntn" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">2 Photographs:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="photographs" multiple />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Type of Business Entity:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="business_entity_type">
                            <option value="Pvt Ltd">Private Limited</option>
                            <option value="Sole Proprietor">Sole Proprietor</option>
                            <option value="Plc Ltd">Public Limited</option>
                            <option value="Importer">Importer</option>
                            <option value="Exporter">Exporter</option>
                            <option value="Partnership">Partnership</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- If the business entity type is Partnership -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Partnership Deed:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="partnership_deed" />
                    </div>
                </div>
            </div>
            
            <!-- If the business entity type is not Partnership -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership No:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="membership_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_address" />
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
                    <label class="col-sm-6 col-form-label">Seconded By:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_by" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership No:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_membership_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Address:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconded_business_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Stamp of Applying Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="stamp_of_firm" />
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

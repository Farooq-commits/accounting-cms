@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Karachi </h4>
         <p class="card-description">Karachi Info</p>


         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Firm</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="firm_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Karachi Office Address</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="karachi_office_address" />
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
                    <label class="col-sm-6 col-form-label">Town</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="town" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone No</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="telephone_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Res</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="res_telephone_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Cell No</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="cell_no" />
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
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Website</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="website" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">National Tax No</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="national_tax_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">National Sales No</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="national_sales_no" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Industry</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="industry" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Trading</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="trading" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Services</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="services" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Status of Organization</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="organization_status">
                            <option value="Proprietorship">Proprietorship</option>
                            <option value="Partnership">Partnership</option>
                            <option value="Private Ltd.Co">Private Ltd.Co</option>
                            <option value="Public Ltd.Co">Public Ltd.Co</option>
                            <option value="AOP">AOP</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Director</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="director_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Partner</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="partner_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Proprietor</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proprietor_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Nationality</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="nationality" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Nature of Business</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="nature_of_business" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Exporter of:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="exporter_of" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Importer of:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="importer_of" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Manufacturer of:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="manufacturer_of" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Services:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="services" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Others (specify):</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="others" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Authorized Representative for Election:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="authorized_representative_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Status in Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="status_in_firm" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">C.N.I.C. No.:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="cnic_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Signature of the Applicant Authorized Representative:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="signature_applicant_representative" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Proposer:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proposer" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of the Company/Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="company_firm_name" />
                    </div>
                </div>
            </div>
            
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
                    <label class="col-sm-6 col-form-label">Signature of Authorized Representative with Stamp of Company/Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="signature_representative_stamp" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Seconder:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of the Company/Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_company_firm_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership No:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_membership_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Signature of Authorized Representative with Stamp of Company/Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_signature_representative_stamp" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">CNIC:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_cnic" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Status in Firm:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_status_in_firm" />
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
         <p class="card-description">SPECIMEN SIGNATURE CARD</p>

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Company/Firm Name:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="company_firm_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Sr NO:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="sr_no" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Code:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="code" />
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
                    <label class="col-sm-6 col-form-label">Status of the Firm Corporate/Associate Member:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="status_of_firm" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Authorized Representative:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="authorized_representative_name" />
                    </div>
                </div>
            </div>
            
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
                    <label class="col-sm-6 col-form-label">Status:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="status" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Names of Partner:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="partners_names" />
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
            
         </div>
         {{-- div row --}}



<br>

<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

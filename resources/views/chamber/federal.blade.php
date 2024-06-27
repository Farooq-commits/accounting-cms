@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Federal </h4>
         <p class="card-description">Federal Info</p>

         <div class="row">

                        <!-- Type of form select field -->
            <div class="col-md-6">
            <div class="form-group">
                <label for="typeOfForm">Type of form</label>
                <select class="form-control" id="typeOfForm" name="typeOfForm">
                    <option value="Old">Old</option>
                    <option value="New">New</option>
                </select>
            </div>
        </div>

        <!-- Type of organization select field -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="typeOfOrganization">Type of organization</label>
                <select class="form-control" id="typeOfOrganization" name="typeOfOrganization">
                    <option value="Joint Chamber of Commerce & Industry">Joint Chamber of Commerce & Industry</option>
                    <option value="Membership of Pakistan">Membership of Pakistan</option>
                </select>
            </div>
        </div>

         </div>
         {{-- div end --}}

         <br>
         <p class="card-description">PERSONAL INFORMATION</p>


         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Applicant name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="applicant_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Designation</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="designation" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Company name</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="company_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">CNIC</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="cnic" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Office address and city</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="office_address_city" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone office</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="telephone_office" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone residence</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="telephone_residence" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Mobile alternative</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="mobile_alternative" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">NTN</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ntn" />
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
                    <label class="col-sm-6 col-form-label">Fax</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="fax" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">ISO</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="iso" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Valid Membership Certificate of Chamber or Association</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="membership_certificate" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Interest 1</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_interest_1" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Interest 2</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_interest_2" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Interest 3</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_interest_3" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Interest 4</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_interest_4" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Business Interest 5</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="business_interest_5" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Documents</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="documents" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Online Pay</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="online_pay" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">By Post</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="by_post" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">If Pay Order</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="if_pay_order">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Membership Fees</label>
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

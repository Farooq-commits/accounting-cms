@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        
         <h4 class="card-title">Lahore </h4>
         <p class="card-description">Lahore Info</p> 
        


         <div class="row">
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
                    <label class="col-sm-6 col-form-label">Membership #:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="membership_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Class of Membership:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="class_of_membership">
                            <option value="Associate">Associate</option>
                            <option value="Corporate Class">Corporate Class</option>
                            <option value="Body Corporate">Body Corporate</option>
                            <option value="Multinational">Multinational</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Sales Tax Regd. Manufacturing Concern:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="sales_tax_registered" />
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
                    <label class="col-sm-6 col-form-label">Number of Employees:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="number_of_employees" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Annual Turnover:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="annual_turnover" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Main Line of Business:</label>
                    <div class="col-sm-6">
                        <select class="form-control" name="main_line_of_business">
                            <option value="Manufacturer">Manufacturer</option>
                            <option value="Importer">Importer</option>
                            <option value="Trader">Trader</option>
                        </select>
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
                    <label class="col-sm-6 col-form-label">Items of Manufacturing:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="manufacturing_items" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Item of Import:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="import_item" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Item of Export:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="export_item" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Item of Trading:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="trading_item" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Cell:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="cell" />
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
                    <label class="col-sm-6 col-form-label">Telephone:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="telephone" />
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
                    <label class="col-sm-6 col-form-label">Email:</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Web:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="web" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">GST Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="gst_number" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Banker:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="banker_name" />
                    </div>
                </div>
            </div>
            
            
         </div>
         {{-- div end --}}

         
         <br>
         <p class="card-description">PERSONAL INFORMATION</p> 

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of CEO:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ceo_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Address of CEO:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ceo_address" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Cell:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ceo_cell" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Telephone:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ceo_telephone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Email:</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="ceo_email" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">CNIC:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="ceo_cnic" />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- div end --}}

         <br>
         <p class="card-description"> INCASE OF NEW MEMBER</p> 

         <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Proposer:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proposer_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proposer_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Mobile:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="proposer_mobile" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Name of Seconder:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_name" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Phone Number:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_phone" />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Cell:</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="seconder_cell" />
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
                    <label class="col-sm-6 col-form-label">Date:</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="date" />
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

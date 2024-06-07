@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Lead')}}" method="Post" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Lead INFORMATION</h4>
         <p class="card-description">PART 1</p>


         <div class="row">

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Are you requesting a quote for:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="quoteFor" required name="quoteFor">
                            <option selected value="Yourself or Family">Yourself or Family</option>
                            <option value="Business">Business</option>
                            <option value="Both">Both</option>
                        </select>
                    </div>
                </div>
            </div>

         </div>

         {{-- business div --}}
         <div class="row" id="businessInfo" style="display: none;">
            <p class="card-description">Business Info </p>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Business Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="business_name"  />
                        
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Type of Business</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="type_business"  name="type_business">
                            <option selected value="Yourself or Family">Yourself or Family</option>
                            <option value="Sole Proprietor">Sole Proprietor</option>
                            <option value="Partnership">Partnership</option>
                            <option value="LLC">LLC</option>
                            <option value="S Corp">S Corp</option>
                            <option value="C Corp">C Corp</option>

                        </select>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Type of Industry</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="type_industry"  />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Years in Business</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" name="years_in_business"  />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Annual Revenues</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" name="annual_revenues"  />
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Number of Employees</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" name="number_employees"  />
                    </div>
                </div>
            </div>
            
         </div>
         {{-- business div end --}}


        <div class="row" id="leadInfo">

            <p class="card-description">Lead Info </p>

            <!-- Add First Name, Middle Initial, Last Name, Suffix -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">First Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="first_name"  />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Middle Initial</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="middle_initial" />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Last Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="last_name"  />
                    </div>
                </div>
            </div>

   

         
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Email</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" name="email"  />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Phone</label>
                    <div class="col-sm-9">
                        <input type="tel" class="form-control" name="phone"  />
                    </div>
                </div>
            </div>

          
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Zip Code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="zip_code"  />
                    </div>
                </div>
            </div>


         {{-- row end --}}
        </div>



<br>
<div class="col-12 grid-margin">
   <button type="submit" class="btn btn-primary mr-2" >Next Step </button> 

</div>

</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
    $("#quoteFor").change(function() {
        var selectedOption = $(this).val();
        if (selectedOption === "Business" || selectedOption === "Both") {
            $("#businessInfo").show();
        } else {
            $("#businessInfo").hide();
        }
    });
});

</script>

@endsection

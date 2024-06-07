@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Vehicle/personal/1')}}" method="Get" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">PART 1</h4>
         <p class="card-description">Principal Name Insured</p>


         <div class="row">

            <!-- Add First Name, Middle Initial, Last Name, Suffix -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">First Name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="first_name" required />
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
                        <input type="text" class="form-control" name="last_name" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Suffix</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="suffix" />
                    </div>
                </div>
            </div>

            <!-- Add Date of Birth, Gender, Marital Status, SSN -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Date of Birth</label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" name="dob" required />
                    </div>
                </div>
            </div>

            <p class="card-description">Contact Information</p>


            {{-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Gender</label>
                    <div class="col-sm-9">
                        <select class="form-control" required name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Marital Status</label>
                    <div class="col-sm-9">
                        <select class="form-control" required name="marital_status">
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Divorced">Divorced</option>
                            <option value="Widowed">Widowed</option>
                        </select>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">SSN</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="ssn" required />
                    </div>
                </div>
            </div> --}}

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Customer Email</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" name="email" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Phone Number</label>
                    <div class="col-sm-9">
                        <input type="tel" class="form-control" name="phone" required />
                    </div>
                </div>
            </div>

            <p class="card-description">Address</p>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Address</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="address" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">City</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="city" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">State</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="state" required />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Zip Code</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="zip_code" required />
                    </div>
                </div>
            </div>

            <!-- Existing fields continue... -->

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Mailing Address same?</label>
                    <div class="col-sm-9">
                        <input type="checkbox" id="same_mailing_address" name="same_mailing_address" checked>
                    </div>
                </div>
            </div>

            <div class="row" id="mailing_address_fields" style="display: none;">

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Mailing Address</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="mailing_address" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">City</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="city"  />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">State</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="state"  />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Zip Code  </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="ZipCode"  />
                        </div>
                    </div>
                </div>

               
            </div>

            <!-- Add "Has the Insured moved in the last 2 months?" -->
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-6 col-form-label">Has the Insured moved in the last 2 months?</label>
                    <div class="col-sm-6">
                        <input type="checkbox" id="movedRecently" name="movedRecently" checked>
                    </div>
                </div>
            </div>

            <!-- Add Prior Address, Prior City, Prior State, Prior Zip Code fields -->
            <div class="row" id="priorAddressFields" style="display: none;" >

                <div class="col-md-6" id="priorAddressField" style="display: block;">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Prior Address</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="prior_address" />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6" id="priorCityFields" style="display: block;">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Prior City</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="prior_city" />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6" id="priorStateFields" style="display: block;">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Prior State</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="prior_state" />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6" id="priorZipFields" style="display: block;">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Prior Zip Code</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="prior_zip_code" />
                        </div>
                    </div>
                </div>


            </div>


            

        {{-- row end --}}
        </div>

        <div class="row" id="product">

            <div class="col-md-6">
                <!-- Choose Products Field -->
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Choose products*</label>
                    <div class="col-sm-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]" value="auto" id="auto">
                            <label class="form-check-label" for="auto">
                                Auto
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]" value="motorcycle" id="motorcycle">
                            <label class="form-check-label" for="motorcycle">
                                Motorcycle
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]" value="boat" id="boat">
                            <label class="form-check-label" for="boat">
                                Boat
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]" value="motor_home" id="motor_home">
                            <label class="form-check-label" for="motor_home">
                                Motor Home
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="products[]" value="travel_trailer" id="travel_trailer">
                            <label class="form-check-label" for="travel_trailer">
                                Travel Trailer
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            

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
    $(document).ready(function(){
    $("#navlist").hide();
    $("#logoutid").hide();
});

</script>

<script>
    $(document).ready(function() {
    $("#same_mailing_address").change(function() {
        if ($(this).is(":checked")) {
            $("#mailing_address_fields").hide();
        } else {
            $("#mailing_address_fields").show();
        }
    });
});
</script>

<script>
    $(document).ready(function() {
    $("#movedRecently").change(function() {
        if ($(this).is(":checked")) {
            $("#priorAddressFields").hide();
        } else {
            $("#priorAddressFields").show();
        }
    });
});
</script>


<script src="https://cdn.botpress.cloud/webchat/v1/inject.js"></script>
<script src="https://mediafiles.botpress.cloud/bc5b5872-6c0f-40e2-8fe0-5be014f23277/webchat/config.js" defer></script>

@endsection

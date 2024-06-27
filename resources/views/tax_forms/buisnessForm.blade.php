@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Business/Form')}}" method="Post" enctype="multipart/form-data">
@csrf

    <div class="card my-2" >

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

    <div class="card-body" id="Step1" style="display: block">

        <h4 class="card-title">Business Registration</h4>

          <br>
        
        <!-- Personal and Business Information Section -->
        <div class="row" id="personal-business-info-section">
           

        </div>
        <div class="row">
            <!-- Full Name -->
            <div class="col-md-4">
                <div class="form-group">
                    <label for="full_name">Your Full Name</label>
                    <input type="text" name="full_name" id="full_name" class="form-control" >
                </div>
            </div>
            <!-- Cell Number -->
            <div class="col-md-4">
                <div class="form-group">
                    <label for="cell_number">Your Cell Number</label>
                    <input type="number" name="cell_number" id="cell_number" class="form-control" >
                </div>
            </div>
            <!-- Service Provider -->
            {{-- <div class="col-md-4">
                <div class="form-group">
                    <label>Service Provider</label>
                    <div class="d-flex">
                        <div class="form-check mr-2">
                            <input class="form-check-input" type="radio" name="service_provider" id="service_provider_yes" value="yes" >
                            <label class="form-check-label" for="service_provider_yes">
                                Yes
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="service_provider" id="service_provider_no" value="no" >
                            <label class="form-check-label" for="service_provider_no">
                                No
                            </label>
                        </div>
                    </div>
                </div>
            </div> --}}

            <div class="col-md-4">
                <div class="form-group">
                    <label for="province">Service Provider</label>
                    <select name="service_provider" id="service_provider" class="form-control" >
                        <option value="" disabled selected>Select Province</option>
                        <option value="Jazz">Jazz</option>
                        <option value="Telenor">Telenor</option>
                        <option value="Ufone">Ufone Pakhtunkhwa</option>
                        <option value="Warid">Warid</option>
                        <option value="Zong">Zong</option>
                    </select>
                </div>
            </div>


        </div>
        <div class="row">
            <!-- Email -->
            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" name="email" id="email" class="form-control" >
                </div>
            </div>
            <!-- Type of Business -->
            <div class="col-md-4">
                <div class="form-group">
                    <label for="type_of_business">Type of Business</label>
                    <input type="text" name="type_of_business" id="type_of_business" class="form-control">
                </div>
            </div>
            <!-- Start Up Capital -->
            <div class="col-md-4">
                <div class="form-group">
                    <label for="start_up_capital">Start Up Capital</label>
                    <input type="number" name="start_up_capital" id="start_up_capital" class="form-control">
                </div>
            </div>
        </div>
        



        


<br>
<div class="col-12 grid-margin">
    <button type="button" id="btn1" class="btn btn-primary mr-2">Next </button>
</div>


    </div></div>

    {{-- step2 card --}}
    <div class="card" id="Step2" style="display: none">
        <div class="card-body">
            <h4 class="card-title">Step 2</h4>
            <p class="card-description">Please list 3 Business Names in order of priority to check name availability  </p>

            <!-- Business Activity Section -->
            <div class="row">
                <!-- Name 1 -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name_1">Name 1</label>
                        <input type="text" name="name_1" id="name_1" class="form-control" >
                    </div>
                </div>
                <!-- Name 2 -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name_2">Name 2</label>
                        <input type="text" name="name_2" id="name_2" class="form-control" >
                    </div>
                </div>
                <!-- Name 3 -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name_3">Name 3</label>
                        <input type="text" name="name_3" id="name_3" class="form-control" >
                    </div>
                </div>
            </div>
            




            <br>
            <div class="col-12 grid-margin">
                <button type="button" id="btn12" class="btn btn-info mr-2">Back </button>
                <button type="button" id="btn2" class="btn btn-primary mr-2">Next </button>

            </div>

        </div>
    </div>
    {{-- step2 card end --}}



    {{-- step3 card --}}
       <div class="card" id="Step3" style="display: none">
        <div class="card-body">
            <h4 class="card-title">Step 3</h4>
            {{-- <p class="card-description"> </p> --}}

            <div class="row">
                <!-- Business Cell Number -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="business_cell_number">Business Cell Number</label>
                        <input type="number" name="business_cell_number" id="business_cell_number" class="form-control" >
                    </div>
                </div>
            
                <!-- Service Provider -->
         

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="province">Service Provider</label>
                        <select name="service_provider2" id="service_provider2" class="form-control" >
                            <option value="" disabled selected>Select Province</option>
                            <option value="Jazz">Jazz</option>
                            <option value="Telenor">Telenor</option>
                            <option value="Ufone">Ufone Pakhtunkhwa</option>
                            <option value="Warid">Warid</option>
                            <option value="Zong">Zong</option>
                        </select>
                    </div>
                </div>
            
                <!-- Business Address -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="business_address">Business Address</label>
                        <input type="text" name="business_address" id="business_address" class="form-control" >
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- City -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" name="city" id="city" class="form-control" >
                    </div>
                </div>
            
                <!-- Province -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="province">Province</label>
                        <select name="province" id="province" class="form-control" >
                            <option value="" disabled selected>Select Province</option>
                            <option value="punjab">Punjab</option>
                            <option value="sindh">Sindh</option>
                            <option value="kpk">Khyber Pakhtunkhwa</option>
                            <option value="balochistan">Balochistan</option>
                        </select>
                    </div>
                </div>
                
            
                <!-- Postal Code -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="postal_code">Postal Code</label>
                        <input type="number" name="postal_code" id="postal_code" class="form-control" >
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Is this office address -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Is this office address?</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_office_address" id="is_office_address_yes" value="Rented" >
                            <label class="form-check-label" for="is_office_address_yes">Rented</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="is_office_address" id="is_office_address_no" value="Owned" >
                            <label class="form-check-label" for="is_office_address_no">No</label>
                        </div>
                    </div>
                </div>
            </div>
            




            <br>
            <div class="col-12 grid-margin">
                <button type="button" id="btn13" class="btn btn-info mr-2">Back </button>
                <button type="button" id="btn3" class="btn btn-primary mr-2">Next </button>
            </div>

        </div>
    </div>
    {{-- step3 card end --}}

    {{-- step4 card --}}
        <div class="card" id="Step4" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Step 4</h4>
                <p class="card-description">Owner/Director/Partner Info </p>
    
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_name_cnic">Name just as in CNIC</label>
                            <input type="text" class="form-control" id="partner_name_cnic" name="partner_name_cnic" >
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_cnic">CNIC</label>
                            <input type="number" class="form-control" id="partner_cnic" name="partner_cnic" >
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_phone">Phone</label>
                            <input type="number" class="form-control" id="partner_phone" name="partner_phone" >
                        </div>
                    </div>
                </div>
                <div class="row">

                    {{-- <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_service_provider">Service Provider</label>
                            <input type="text" class="form-control" id="partner_service_provider" name="partner_service_provider" >
                        </div>
                    </div> --}}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="province">Service Provider</label>
                            <select name="partner_service_provider" id="partner_service_provider" class="form-control" >
                                <option value="" disabled selected>Select Province</option>
                                <option value="Jazz">Jazz</option>
                                <option value="Telenor">Telenor</option>
                                <option value="Ufone">Ufone Pakhtunkhwa</option>
                                <option value="Warid">Warid</option>
                                <option value="Zong">Zong</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_ownership_percent">Percent of Ownership</label>
                            <input type="text" class="form-control" id="partner_ownership_percent" name="partner_ownership_percent" >
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>This number is on this CNIC</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="partner_number_on_cnic" id="partner_number_on_cnic_yes" value="yes" >
                                <label class="form-check-label" for="partner_number_on_cnic_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="partner_number_on_cnic" id="partner_number_on_cnic_no" value="no" >
                                <label class="form-check-label" for="partner_number_on_cnic_no">No</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_address">Address</label>
                            <input type="text" class="form-control" id="partner_address" name="partner_address" >
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_address_line2">Address Line 2</label>
                            <input type="text" class="form-control" id="partner_address_line2" name="partner_address_line2">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_city">City</label>
                            <input type="text" class="form-control" id="partner_city" name="partner_city" >
                        </div>
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="province">Province</label>
                            <select name="partner_province" id="partner_province" class="form-control" >
                                <option value="" disabled selected>Select Province</option>
                                <option value="punjab">Punjab</option>
                                <option value="sindh">Sindh</option>
                                <option value="kpk">Khyber Pakhtunkhwa</option>
                                <option value="balochistan">Balochistan</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="partner_postal_code">Postal Code</label>
                            <input type="number" class="form-control" id="partner_postal_code" name="partner_postal_code" required>
                        </div>
                    </div>
                </div>
                
    
    
    
    
                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn14" class="btn btn-info mr-2">Back </button>
                    <button type="submit" id="btn4" class="btn btn-primary mr-2">Submit </button>
                </div>
    
            </div>
        </div>
        {{-- step4 card end --}}


</form>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
        $("#btn1").click(function() {
            $("#Step1").hide();
            $("#Step2").show();
        });

        $("#btn2").click(function() {
            $("#Step2").hide();
            $("#Step3").show();
        });

        $("#btn3").click(function() {
            $("#Step3").hide();
            $("#Step4").show();
        });

        // back 
        $("#btn12").click(function() {
            $("#Step1").show();
            $("#Step2").hide();
        });
        $("#btn13").click(function() {
            $("#Step2").show();
            $("#Step3").hide();
        });
        $("#btn14").click(function() {
            $("#Step3").show();
            $("#Step4").hide();
        });

    });
</script>


@endsection

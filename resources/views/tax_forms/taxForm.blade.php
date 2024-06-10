@extends('admin_frontend.master')
@section('content')


<div class="content-wrapper">
    <form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
        @csrf

        <div class="card my-2" id="cloneILPContainer">
            <div class="card-body" id="step1" style="display: block">

                <h4 class="card-title">Tax Form </h4>
                <p class="card-description">PART</p>

                <br>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category">Choose Your Category</label>
                            <select class="form-control" id="category" name="category">
                                <option value="salaried_person">Salaried Person</option>
                                <option value="sole_proprietorship">Sole Proprietorship</option>
                                <option value="freelancer">Freelancer</option>
                                <option value="commission_agent">Commission Agent</option>
                                <option value="first_time_filer">First Time Filer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="form-group">
                            <label for="cell_number">Cell Number</label>
                            <input type="text" class="form-control" id="cell_number" name="cell_number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="form-group">
                            <label for="cnic">CNIC</label>
                            <input type="text" class="form-control" id="cnic" name="cnic">
                        </div>
                        <div class="form-group">
                            <label for="fbr_password">FBR/ IRIS Password</label>
                            <input type="password" class="form-control" id="fbr_password" name="fbr_password">
                        </div>
                    </div>

                </div>






                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn1" class="btn btn-primary mr-2">Next </button>

                </div>



            </div>
        </div>

        <!-- address card -->
        <div class="card" id="Step2" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Sources of Income </h4>
                <p class="card-description"> Income Details</p>
                <input type="hidden" name="total_address" value="3">

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td>
                                    <h6 class="card-title">Sources</h6>
                                </td>

                                <td>
                                    <h6 class="card-title">Total Annual Amount</h6>
                                </td>
                                <td>
                                    <h6 class="card-title">total WHT </h6>
                                </td>
                                <td>
                                    <h6 class="card-title"> Other Amount </h6>
                                </td>
                                <td>
                                    <h6 class="card-title">Other Tax </h6>
                                </td>
                                <td>
                                    <h6 class="card-title"> </h6>
                                </td>
                            </tr>
                            <!-- row the end -->





                            <!-- row -->
                            <tr>
                                <td>
                                    <br>
                                    <h6>Salary Only </h6>
                                    <input type="hidden" name="type_of_address2" value="nameIncome">

                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" type="text" name="income">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" type="text" name="taxHeld">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        {{-- <input class="typeahead" type="text" name="pa_country2"> --}}
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        {{-- <input class="typeahead" type="text" name="pa_zip_code2"> --}}
                                    </div>
                                </td>
                                <td>
                                    <div id="">

                                    </div>
                                </td>
                            </tr>
                            <!-- row end -->

                            <!-- row -->
                            <tr>
                                <td>
                                    <br>
                                    <h6>Pension </h6>
                                    <input type="hidden" name="type_of_address3" value="Business">

                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" type="text" name="pa_street_address3">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" type="text" name="pa_city3">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Pension from all other sources "
                                            type="text" name="pa_country3">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Any Tax Withheld " type="text"
                                            name="pa_zip_code3">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <!-- <input class="typeahead" type="text" name="own"> -->
                                        {{-- <select class="typeahead form-control" name="pa_rent_or_own3">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select> --}}
                                    </div>
                                </td>
                            </tr>
                            <!-- row end -->

                            <!-- row -->
                            <tr>
                                <td>
                                    <br>
                                    <h6>Commissions </h6>
                                    <input type="hidden" name="type_of_address2" value="nameIncome">
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Total Annual Commissions" type="text"
                                            name="income">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" type="text" name="taxHeld">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        {{-- <input class="typeahead" type="text" name="pa_country2"> --}}
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        {{-- <input class="typeahead" type="text" name="pa_zip_code2"> --}}
                                    </div>
                                </td>
                                <td>
                                    <div id="">

                                    </div>
                                </td>
                            </tr>
                            <!-- row end -->

                            <!-- row -->
                            <tr>
                                <td>
                                    <br>
                                    <h6>Freelance Pakistan </h6>
                                    <input type="hidden" name="nameIncome" value="nameIncome">

                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Total Income " type="text" name="income">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Any Tax Withheld " type="text"
                                            name="taxHeld">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Total Expense to Earn Income " type="text"
                                            name="pa_country2">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Type of Activity " type="text"
                                            name="pa_zip_code2">
                                    </div>
                                </td>
                                <td>
                                    <div id="">

                                    </div>
                                </td>
                            </tr>
                            <!-- row end -->


                            <!-- row -->
                            <tr>
                                <td>
                                    <br>
                                    <h6>Freelance Abroad </h6>
                                    <input type="hidden" name="nameIncome" value="nameIncome">

                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Total Income " type="text" name="income">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Any Tax Withheld " type="text"
                                            name="taxHeld">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Total Expense to Earn Income " type="text"
                                            name="pa_country2">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Type of Activity " type="text"
                                            name="pa_zip_code2">
                                    </div>
                                </td>
                                <td>
                                    <div id="">

                                    </div>
                                </td>
                            </tr>
                            <!-- row end -->

                            <!-- row -->
                            <tr>
                                <td>
                                    <br>
                                    <h6>Rental Income </h6>
                                    <input type="hidden" name="nameIncome" value="nameIncome">

                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Rental Agricultural  " type="text" name="income">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Any Tax Withheld " type="text"
                                            name="taxHeld">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Rental Income Non- Agricultural Total Expense to Earn Income " type="text"
                                            name="pa_country2">
                                    </div>
                                </td>
                                <td>
                                    <div id="">
                                        <input class="typeahead" placeholder="Any Tax Withheld " type="text"
                                            name="pa_zip_code2">
                                    </div>
                                </td>
                                <td>
                                    <div id="">

                                    </div>
                                </td>
                            </tr>
                            <!-- row end -->




                        </tbody>
                    </table>
                </div>
                {{-- table end --}}

                <br><br>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="bank_profit_total">Total Profit</label>
                            <input type="text" class="form-control" id="bank_profit_total" name="bank_profit_total">
                        </div>
                        <div class="form-group">
                            <label for="bank_profit_tax_withheld">Total Tax Withheld</label>
                            <input type="text" class="form-control" id="bank_profit_tax_withheld" name="bank_profit_tax_withheld">
                        </div>
                        <div class="form-group">
                            <label for="bank_name">Name of Bank</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name">
                        </div>
                        <div class="form-group">
                            <label for="bank_branch_address">Branch Address</label>
                            <input type="text" class="form-control" id="bank_branch_address" name="bank_branch_address">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="bank_iban">IBAN</label>
                            <input type="text" class="form-control" id="bank_iban" name="bank_iban">
                        </div>
                        <div class="form-group">
                            <label for="bank_account_type">Account Type</label>
                            <input type="text" class="form-control" id="bank_account_type" name="bank_account_type">
                        </div>
                        <div class="form-group">
                            <label for="bank_other_profit">Are you receiving profit from any other bank?</label>
                            <input type="text" class="form-control" id="bank_other_profit" name="bank_other_profit">
                        </div>
                        <div class="form-group">
                            <label for="stock_dividend_total">Total Dividend Income</label>
                            <input type="text" class="form-control" id="stock_dividend_total" name="stock_dividend_total">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="stock_dividend_tax_withheld">Total Tax Withheld</label>
                            <input type="text" class="form-control" id="stock_dividend_tax_withheld" name="stock_dividend_tax_withheld">
                        </div>
                        <div class="form-group">
                            <label for="certificate_income_total">Total Income</label>
                            <input type="text" class="form-control" id="certificate_income_total" name="certificate_income_total">
                        </div>
                        <div class="form-group">
                            <label for="certificate_tax_withheld">Tax Withheld</label>
                            <input type="text" class="form-control" id="certificate_tax_withheld" name="certificate_tax_withheld">
                        </div>
                        <div class="form-group">
                            <label for="certificate_details">Details</label>
                            <textarea class="form-control" id="certificate_details" name="certificate_details"></textarea>
                        </div>
                    </div>
                </div>
                
                <br><br>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_profit_loss">Profit/Loss from Sale of Assets</label>
                            <input type="text" class="form-control" id="asset_profit_loss" name="asset_profit_loss">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_type">Type of Asset Sold</label>
                            <input type="text" class="form-control" id="asset_type" name="asset_type">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_ownership_duration">How long did you own the asset before selling</label>
                            <input type="text" class="form-control" id="asset_ownership_duration" name="asset_ownership_duration">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_sale_amount">Amount of Sale</label>
                            <input type="text" class="form-control" id="asset_sale_amount" name="asset_sale_amount">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_sale_date">Date of Sale</label>
                            <input type="date" class="form-control" id="asset_sale_date" name="asset_sale_date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_purchase_amount">Amount this asset was purchased for</label>
                            <input type="text" class="form-control" id="asset_purchase_amount" name="asset_purchase_amount">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_purchase_date">Date of Purchase</label>
                            <input type="date" class="form-control" id="asset_purchase_date" name="asset_purchase_date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="asset_tax_paid">Any Tax Paid at the time of Sale</label>
                            <input type="text" class="form-control" id="asset_tax_paid" name="asset_tax_paid">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="other_assets_sold">Did you sell any other Asset this tax year?</label>
                            <select class="form-control" id="other_assets_sold" name="other_assets_sold">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                    </div>
                </div>
                




                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn2" class="btn btn-primary mr-2">Next </button>

                </div>

            </div>
        </div>
        <!-- address card end -->


        {{-- step3 card --}}
    <div class="card" id="Step3" style="display: none">
      <div class="card-body">
        <h4 class="card-title">If you want to take advantage on the taxes you already paid click them</h4>
        {{-- <p class="card-description">   </p> --}}

        <div class="row" id="telephone-fields">
            <p class="card-description"> Telephone Card</p>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="telephone_bill_amount">Receipt Value</label>
                    <input type="text" class="form-control" name="telephone_bill_amount[]">
                </div>
                <div class="form-group">
                    <label for="telephone_tax_deducted">Tax Deducted</label>
                    <input type="text" class="form-control" name="telephone_tax_deducted[]">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="telephone_consumer_number">Reference/Consumer Number</label>
                    <input type="text" class="form-control" name="telephone_consumer_number[]">
                </div>
                <div class="form-group">
                    <label for="telephone_utility_type">Utility Type: Telephone</label>
                    <input type="text" class="form-control" name="telephone_utility_type[]" value="Telephone" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="telephone_utility_company">Utility Company: PTCL etc</label>
                    <input type="text" class="form-control" name="telephone_utility_company[]">
                </div>
                {{-- <div class="form-group">
                    <label for="another_telephone">Do you have another Telephone?</label>
                    <select class="form-control" name="another_telephone[]">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div> --}}
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary mt-4" onclick="addMoreTelephoneFields()">Add Another Telephone </button>
            </div>
        </div>
        
        <script>
            function addMoreTelephoneFields() {
                var original = document.getElementById('telephone-fields');
                var clone = original.cloneNode(true);
        
                // Clear the input values in the cloned node
                var inputs = clone.querySelectorAll('input');
                inputs.forEach(input => input.value = '');
        
                var selects = clone.querySelectorAll('select');
                selects.forEach(select => select.value = 'no');
        
                // Append the clone after the original
                original.parentNode.appendChild(clone);
            }
        </script>
        
        <br>

        <div class="row" id="prepaid-telephone-fields">
            <p class="card-description"> Telephone Card</p>

            <div class="col-md-3">
                <div class="form-group">
                    <label for="prepaid_receipt_value">Receipt Value</label>
                    <input type="text" class="form-control" name="prepaid_receipt_value[]">
                </div>
                <div class="form-group">
                    <label for="prepaid_tax_deducted">Tax Deducted</label>
                    <input type="text" class="form-control" name="prepaid_tax_deducted[]">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="prepaid_consumer_number">Reference/Consumer Number</label>
                    <input type="text" class="form-control" name="prepaid_consumer_number[]">
                </div>
                <div class="form-group">
                    <label for="prepaid_utility_type">Utility Type: Telephone</label>
                    <input type="text" class="form-control" name="prepaid_utility_type[]" value="Telephone Card" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="prepaid_utility_company">Utility Company: PTCL etc</label>
                    <input type="text" class="form-control" name="prepaid_utility_company[]">
                </div>
                {{-- <div class="form-group">
                    <label for="another_prepaid_card">Do you have another Telephone Card?</label>
                    <select class="form-control" name="another_prepaid_card[]">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div> --}}
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary mt-4" onclick="addMorePrepaidTelephoneFields()">Add Another Telephone Card</button>
            </div>
        </div>
        
        <script>
            function addMorePrepaidTelephoneFields() {
                var original = document.getElementById('prepaid-telephone-fields');
                var clone = original.cloneNode(true);
        
                // Clear the input values in the cloned node
                var inputs = clone.querySelectorAll('input');
                inputs.forEach(input => input.value = '');
        
                var selects = clone.querySelectorAll('select');
                selects.forEach(select => select.value = 'no');
        
                // Append the clone after the original
                original.parentNode.appendChild(clone);
            }
        </script>
<br> 

<div class="row" id="prepaid-internet-fields">
    <p class="card-description"> Commercial/Residential</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="internet_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="internet_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="internet_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="internet_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="internet_consumer_number">Reference/Consumer Number</label>
            <input type="text" class="form-control" name="internet_consumer_number[]">
        </div>
        <div class="form-group">
            <label for="internet_service_provider">Service Provider</label>
            <input type="text" class="form-control" name="internet_service_provider[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="internet_usage_type">Commercial/Residential</label>
            <select class="form-control" name="internet_usage_type[]">
                <option value="commercial">Commercial</option>
                <option value="residential">Residential</option>
            </select>
        </div>
        {{-- <div class="form-group">
            <label for="another_internet_card">Do you have another Prepaid Internet Connection?</label>
            <select class="form-control" name="another_internet_card[]">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div> --}}
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMorePrepaidInternetFields()">Add More</button>
    </div>
</div>

<script>
    function addMorePrepaidInternetFields() {
        var original = document.getElementById('prepaid-internet-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'no');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>

<br>

<div class="row" id="cell-phone-fields">
    <p class="card-description">Cell Phone (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="cell_annual_bill">Annual Bill</label>
            <input type="text" class="form-control" name="cell_annual_bill[]">
        </div>
        <div class="form-group">
            <label for="cell_annual_tax_paid">Annual Tax Paid</label>
            <input type="text" class="form-control" name="cell_annual_tax_paid[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="cell_number">Number</label>
            <input type="text" class="form-control" name="cell_number[]">
        </div>
        <div class="form-group">
            <label for="cell_service_provider">Service Provider</label>
            <input type="text" class="form-control" name="cell_service_provider[]">
        </div>
    </div>
    <div class="col-md-3">
        <!-- Empty column for alignment purposes -->
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreCellPhoneFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreCellPhoneFields() {
        var original = document.getElementById('cell-phone-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="internet-fields">
    <p class="card-description">Internet (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="internet_annual_bill">Annual Bill</label>
            <input type="text" class="form-control" name="internet_annual_bill[]">
        </div>
        <div class="form-group">
            <label for="internet_annual_tax_paid">Annual Tax Paid</label>
            <input type="text" class="form-control" name="internet_annual_tax_paid[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="internet_number">Number</label>
            <input type="text" class="form-control" name="internet_number[]">
        </div>
        <div class="form-group">
            <label for="internet_service_provider">Service Provider</label>
            <input type="text" class="form-control" name="internet_service_provider[]">
        </div>
    </div>
    <div class="col-md-3">
        <!-- Empty column for alignment purposes -->
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreInternetFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreInternetFields() {
        var original = document.getElementById('internet-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="vehicle-tax-fields">
    <p class="card-description">Private Vehicle Tax</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="vehicle_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="vehicle_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="vehicle_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_registration_number">Registration Number</label>
            <input type="text" class="form-control" name="vehicle_registration_number[]">
        </div>
        <div class="form-group">
            <label for="vehicle_make_year">Make Year</label>
            <input type="text" class="form-control" name="vehicle_make_year[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_model">Model</label>
            <input type="text" class="form-control" name="vehicle_model[]">
        </div>
        <div class="form-group">
            <label for="vehicle_engine_capacity">Engine Capacity</label>
            <input type="text" class="form-control" name="vehicle_engine_capacity[]">
        </div>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreVehicleTaxFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreVehicleTaxFields() {
        var original = document.getElementById('vehicle-tax-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="commercial-vehicle-tax-fields">
    <p class="card-description">Commercial Vehicle Tax (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="commercial_vehicle_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="commercial_vehicle_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="commercial_vehicle_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="commercial_vehicle_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="commercial_vehicle_registration_number">Registration Number</label>
            <input type="text" class="form-control" name="commercial_vehicle_registration_number[]">
        </div>
        <div class="form-group">
            <label for="commercial_vehicle_make_year">Make Year</label>
            <input type="text" class="form-control" name="commercial_vehicle_make_year[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="commercial_vehicle_model">Model</label>
            <input type="text" class="form-control" name="commercial_vehicle_model[]">
        </div>
        <div class="form-group">
            <label for="commercial_vehicle_engine_capacity">Engine Capacity</label>
            <input type="text" class="form-control" name="commercial_vehicle_engine_capacity[]">
        </div>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreCommercialVehicleTaxFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreCommercialVehicleTaxFields() {
        var original = document.getElementById('commercial-vehicle-tax-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="motor-vehicle-registration-fields">
    <p class="card-description">Motor Vehicle Registration Fee (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="vehicle_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="vehicle_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="vehicle_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_registration_number">Registration Number</label>
            <input type="text" class="form-control" name="vehicle_registration_number[]">
        </div>
        <div class="form-group">
            <label for="vehicle_make_year">Make Year</label>
            <input type="text" class="form-control" name="vehicle_make_year[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_model">Model</label>
            <input type="text" class="form-control" name="vehicle_model[]">
        </div>
        <div class="form-group">
            <label for="vehicle_engine_capacity">Engine Capacity</label>
            <input type="text" class="form-control" name="vehicle_engine_capacity[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="vehicle_type">Commercial/Private</label>
            <select class="form-control" name="vehicle_type[]">
                <option value="commercial">Commercial</option>
                <option value="private">Private</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreMotorVehicleRegistrationFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreMotorVehicleRegistrationFields() {
        var original = document.getElementById('motor-vehicle-registration-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'private');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="motor-vehicle-transfer-fields">
    <p class="card-description">Motor Vehicle Transfer Fee (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="transfer_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="transfer_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="transfer_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="transfer_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="transfer_registration_number">Registration Number</label>
            <input type="text" class="form-control" name="transfer_registration_number[]">
        </div>
        <div class="form-group">
            <label for="transfer_make_year">Make Year</label>
            <input type="text" class="form-control" name="transfer_make_year[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="transfer_model">Model</label>
            <input type="text" class="form-control" name="transfer_model[]">
        </div>
        <div class="form-group">
            <label for="transfer_engine_capacity">Engine Capacity</label>
            <input type="text" class="form-control" name="transfer_engine_capacity[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="transfer_vehicle_type">Commercial/Private</label>
            <select class="form-control" name="transfer_vehicle_type[]">
                <option value="commercial">Commercial</option>
                <option value="private">Private</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreMotorVehicleTransferFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreMotorVehicleTransferFields() {
        var original = document.getElementById('motor-vehicle-transfer-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'private');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="electricity-bill-commercial-fields">
    <p class="card-description">Electricity Bill Commercial (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="commercial_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="commercial_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="commercial_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="commercial_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="commercial_consumer_number">Reference/Consumer Number</label>
            <input type="text" class="form-control" name="commercial_consumer_number[]">
        </div>
        <div class="form-group">
            <label for="commercial_utility_type">Utility Type</label>
            <select class="form-control" name="commercial_utility_type[]">
                <option value="electricity">Electricity</option>
                <option value="gas">Gas</option>
                <!-- Add more options if needed -->
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="commercial_utility_company">Utility Company</label>
            <input type="text" class="form-control" name="commercial_utility_company[]">
        </div>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreElectricityBillCommercialFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreElectricityBillCommercialFields() {
        var original = document.getElementById('electricity-bill-commercial-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'electricity');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="electricity-bill-residential-fields">
    <p class="card-description">Electricity Bill Residential (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="residential_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="residential_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="residential_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="residential_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="residential_consumer_number">Reference/Consumer Number</label>
            <input type="text" class="form-control" name="residential_consumer_number[]">
        </div>
        <div class="form-group">
            <label for="residential_utility_type">Utility Type</label>
            <select class="form-control" name="residential_utility_type[]">
                <option value="electricity">Electricity</option>
                <option value="gas">Gas</option>
                <!-- Add more options if needed -->
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="residential_utility_company">Utility Company</label>
            <input type="text" class="form-control" name="residential_utility_company[]">
        </div>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreElectricityBillResidentialFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreElectricityBillResidentialFields() {
        var original = document.getElementById('electricity-bill-residential-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'electricity');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="immovable-property-fields">
    <p class="card-description">Rent on Immovable Property (must be in your name)</p>

    <div class="col-md-3">
        <div class="form-group">
            <label for="property_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="property_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="property_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="property_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="property_address">Address</label>
            <input type="text" class="form-control" name="property_address[]">
        </div>
        <div class="form-group">
            <label for="property_type">Residential/Commercial</label>
            <select class="form-control" name="property_type[]">
                <option value="residential">Residential</option>
                <option value="commercial">Commercial</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="property_area">Area</label>
            <input type="text" class="form-control" name="property_area[]">
        </div>
        <div class="form-group">
            <label for="property_city">City</label>
            <input type="text" class="form-control" name="property_city[]">
        </div>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreImmovablePropertyFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreImmovablePropertyFields() {
        var original = document.getElementById('immovable-property-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'residential');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>

<div class="row" id="immovable-transfer-fields">
    <p class="card-description">Purchase/Transfer of Immovable (must be in your name)</p>

    <div class="col-md-4">
        <div class="form-group">
            <label for="transfer_receipt_value">Receipt Value</label>
            <input type="text" class="form-control" name="transfer_receipt_value[]">
        </div>
        <div class="form-group">
            <label for="transfer_tax_deducted">Tax Deducted</label>
            <input type="text" class="form-control" name="transfer_tax_deducted[]">
        </div>
    </div>
    <div class="col-md-4">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreImmovableTransferFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreImmovableTransferFields() {
        var original = document.getElementById('immovable-transfer-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>
<br>



      </div>

      <div class="col-12 grid-margin">
        <button type="button" id="btn3" class="btn btn-primary mr-2">Next </button>

    </div>
    </div>
    {{-- step3 card end --}}

    {{-- step4 card --}}
        <div class="card" id="Step4" style="display: none">
            <div class="card-body">
              <h4 class="card-title">Loans/Advances</h4>
              {{-- <p class="card-description">   </p> --}}
      
              <div class="row" id="loan-fields">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="loan_amount">Amount</label>
                        <input type="text" class="form-control" name="loan_amount[]">
                    </div>
                    <div class="form-group">
                        <label for="loan_cnic">CNIC</label>
                        <input type="text" class="form-control" name="loan_cnic[]">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="loan_date">Date</label>
                        <input type="date" class="form-control" name="loan_date[]">
                    </div>
                    <div class="form-group">
                        <label for="another_loan_date">Another Loan Date</label>
                        <input type="date" class="form-control" name="another_loan_date[]">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="another_loan">Did you borrow another Loan/advance?</label>
                        <select class="form-control" name="another_loan[]">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-primary mt-4" onclick="addMoreLoanFields()">Add More</button>
                </div>
            </div>
            
            <script>
                function addMoreLoanFields() {
                    var original = document.getElementById('loan-fields');
                    var clone = original.cloneNode(true);
            
                    // Clear the input values in the cloned node
                    var inputs = clone.querySelectorAll('input');
                    inputs.forEach(input => input.value = '');
            
                    var selects = clone.querySelectorAll('select');
                    selects.forEach(select => select.value = 'no');
            
                    // Append the clone after the original
                    original.parentNode.appendChild(clone);
                }
            </script>

<div class="row" id="loan-given-fields">
    <div class="col-md-3">
        <div class="form-group">
            <label for="loan_given_amount">Amount</label>
            <input type="text" class="form-control" name="loan_given_amount[]">
        </div>
        <div class="form-group">
            <label for="loan_given_name">Name</label>
            <input type="text" class="form-control" name="loan_given_name[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="loan_given_cnic">CNIC</label>
            <input type="text" class="form-control" name="loan_given_cnic[]">
        </div>
        <div class="form-group">
            <label for="loan_given_date">Date</label>
            <input type="date" class="form-control" name="loan_given_date[]">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="another_loan_given">Did you give another Loan/advance?</label>
            <select class="form-control" name="another_loan_given[]">
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <button type="button" class="btn btn-primary mt-4" onclick="addMoreLoanGivenFields()">Add More</button>
    </div>
</div>

<script>
    function addMoreLoanGivenFields() {
        var original = document.getElementById('loan-given-fields');
        var clone = original.cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = clone.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        var selects = clone.querySelectorAll('select');
        selects.forEach(select => select.value = 'no');

        // Append the clone after the original
        original.parentNode.appendChild(clone);
    }
</script>



      
           
      
            </div>


            

            <br>
            <div class="col-12 grid-margin">
                <button type="button" id="btn4" class="btn btn-primary mr-2">Next </button>
    
            </div>

          </div>
      {{-- step4 card end --}}



    </form>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#btn1").click(function() {
                $("#step1").hide();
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

        });
    </script>
    

    @endsection
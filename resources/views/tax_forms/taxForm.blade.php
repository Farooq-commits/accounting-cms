@extends('admin_frontend.master')
@section('content')


<div class="content-wrapper">
    <form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
        @csrf

        <div class="card my-2" id="cloneILPContainer">
            <div class="card-body">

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
                {{-- <div class="col-12 grid-margin">
                    <button type="submit" class="btn btn-primary mr-2">Submit </button>

                </div> --}}



            </div>
        </div>

        <!-- address card -->
        <div class="card">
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
                






            </div>
        </div>
        <!-- address card end -->





    </form>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



    @endsection
@extends('admin_frontend.master')
@section('content')


<div class="content-wrapper">
    <form action="{{ url('Tax/Form')}}" method="Get" enctype="multipart/form-data">
        @csrf

        <div class="card my-2" id="cloneILPContainer">
            <div class="card-body" id="step1" style="display: block">

                <h4 class="card-title">Tax Form </h4>
                <p class="card-description">PART</p>

                <br>

                <div class="row">

                    <div class="col-md-6">
                        {{-- <div class="form-group">
                            <label for="category">Choose Your Category</label>
                            <select class="form-control" id="category" name="category">
                                <option value="salaried_person">Salaried Person</option>
                                <option value="sole_proprietorship">Sole Proprietorship</option>
                                <option value="freelancer">Freelancer</option>
                                <option value="commission_agent">Commission Agent</option>
                                <option value="first_time_filer">First Time Filer</option>
                            </select>
                        </div> --}}

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="form-group">
                            <label for="cell_number">Cell Number</label>
                            <input type="text" class="form-control" id="cell_number" name="cell_number">
                        </div>

                        <div class="form-group">
                            <label for="fbr_password">FBR/ IRIS Password</label>
                            <input type="password" class="form-control" id="fbr_password" name="fbr_password">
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
                       

                    </div>

                </div>






                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn1" class="btn btn-primary mr-2">Next </button>

                </div>



            </div>
        </div>


        {{-- step2 card --}}
        <div class="card" id="Step2" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Choose Your Sources of Income</h4>
                {{-- <p class="card-description"> </p> --}}

                <!-- Salary Section -->
                <div class="row" id="salary-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Salary</label>
                            <div>
                                <input type="radio" id="salary_yes" name="salary" value="yes"
                                    onclick="toggleSalaryFields(true)">
                                <label for="salary_yes">Yes</label>
                                <input type="radio" id="salary_no" name="salary" value="no"
                                    onclick="toggleSalaryFields(false)">
                                <label for="salary_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="salary-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_salary">Total Annual Salary</label>
                                    <input type="text" class="form-control" name="total_annual_salary">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_salary_tax_withheld">Total Salary Tax Withheld</label>
                                    <input type="text" class="form-control" name="total_salary_tax_withheld">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pension Section -->
                <div class="row" id="pension-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Pension</label>
                            <div>
                                <input type="radio" id="pension_yes" name="pension" value="yes"
                                    onclick="togglePensionFields(true)">
                                <label for="pension_yes">Yes</label>
                                <input type="radio" id="pension_no" name="pension" value="no"
                                    onclick="togglePensionFields(false)">
                                <label for="pension_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="pension-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="annual_pension_one_source">Annual Pension - One Source</label>
                                    <input type="text" class="form-control" name="annual_pension_one_source">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pension_another_source">Pension from Another Source</label>
                                    <input type="text" class="form-control" name="pension_another_source">
                                </div>
                                <div class="form-group">
                                    <label for="pension_tax_withheld">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="pension_tax_withheld">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commissions Section -->
                <div class="row" id="commissions-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Commissions</label>
                            <div>
                                <input type="radio" id="commissions_yes" name="commissions" value="yes"
                                    onclick="toggleCommissionsFields(true)">
                                <label for="commissions_yes">Yes</label>
                                <input type="radio" id="commissions_no" name="commissions" value="no"
                                    onclick="toggleCommissionsFields(false)">
                                <label for="commissions_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="commissions-type-field" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type_of_commission">Type of Commission</label>
                                    <input type="text" class="form-control" name="type_of_commission">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Life Commission Section -->
                <div class="row" id="life-commission-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Life</label>
                            <div>
                                <input type="radio" id="life_commission_yes" name="life_commission" value="yes"
                                    onclick="toggleLifeCommissionFields(true)">
                                <label for="life_commission_yes">Yes</label>
                                <input type="radio" id="life_commission_no" name="life_commission" value="no"
                                    onclick="toggleLifeCommissionFields(false)">
                                <label for="life_commission_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="life-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_life">Total Annual Commissions</label>
                                    <input type="text" class="form-control" name="total_annual_commissions_life">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_life">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_life">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Non Life Commission Section -->
                <div class="row" id="non-life-commission-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Non Life</label>
                            <div>
                                <input type="radio" id="non_life_commission_yes" name="non_life_commission" value="yes"
                                    onclick="toggleNonLifeCommissionFields(true)">
                                <label for="non_life_commission_yes">Yes</label>
                                <input type="radio" id="non_life_commission_no" name="non_life_commission" value="no"
                                    onclick="toggleNonLifeCommissionFields(false)">
                                <label for="non_life_commission_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="non-life-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_non_life">Total Annual Commissions</label>
                                    <input type="text" class="form-control" name="total_annual_commissions_non_life">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_non_life">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_non_life">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Advertising Commission Section -->
                <div class="row" id="advertising-commission-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Advertising</label>
                            <div>
                                <input type="radio" id="advertising_commission_yes" name="advertising_commission"
                                    value="yes" onclick="toggleAdvertisingCommissionFields(true)">
                                <label for="advertising_commission_yes">Yes</label>
                                <input type="radio" id="advertising_commission_no" name="advertising_commission"
                                    value="no" onclick="toggleAdvertisingCommissionFields(false)">
                                <label for="advertising_commission_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="advertising-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_advertising">Total Annual Commissions</label>
                                    <input type="text" class="form-control" name="total_annual_commissions_advertising">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_advertising">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_advertising">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other Commission Section -->
                <div class="row" id="other-commission-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Other</label>
                            <div>
                                <input type="radio" id="other_commission_yes" name="other_commission" value="yes"
                                    onclick="toggleOtherCommissionFields(true)">
                                <label for="other_commission_yes">Yes</label>
                                <input type="radio" id="other_commission_no" name="other_commission" value="no"
                                    onclick="toggleOtherCommissionFields(false)">
                                <label for="other_commission_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="other-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_other">Total Annual Commissions</label>
                                    <input type="text" class="form-control" name="total_annual_commissions_other">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_other">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_other">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Freelancer Section -->
                <div class="row" id="freelancer-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Freelancer</label>
                            <div>
                                <input type="radio" id="freelancer_yes" name="freelancer" value="yes"
                                    onclick="toggleFreelancerFields(true)">
                                <label for="freelancer_yes">Yes</label>
                                <input type="radio" id="freelancer_no" name="freelancer" value="no"
                                    onclick="toggleFreelancerFields(false)">
                                <label for="freelancer_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="freelancer-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_income_pakistan">Total Income - From Pakistan</label>
                                    <input type="text" class="form-control" name="total_income_pakistan">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_foreign_income">Total Foreign Income</label>
                                    <input type="text" class="form-control" name="total_foreign_income">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Rental Income Section -->
                <div class="row" id="rental-income-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Rental Income</label>
                            <div>
                                <input type="radio" id="rental_income_yes" name="rental_income" value="yes"
                                    onclick="toggleRentalIncomeFields(true)">
                                <label for="rental_income_yes">Yes</label>
                                <input type="radio" id="rental_income_no" name="rental_income" value="no"
                                    onclick="toggleRentalIncomeFields(false)">
                                <label for="rental_income_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="rental-income-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="agricultural_rental_income">Agricultural Rental Income</label>
                                    <input type="text" class="form-control" name="agricultural_rental_income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_agricultural_rental">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_agricultural_rental">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="other_rental_income">Other Rental Income</label>
                                    <input type="text" class="form-control" name="other_rental_income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_other_rental">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_other_rental">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit from Bank Section -->
                <div class="row" id="profit-bank-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profit from Bank</label>
                            <div>
                                <input type="radio" id="profit_bank_yes" name="profit_bank" value="yes"
                                    onclick="toggleProfitBankFields(true)">
                                <label for="profit_bank_yes">Yes</label>
                                <input type="radio" id="profit_bank_no" name="profit_bank" value="no"
                                    onclick="toggleProfitBankFields(false)">
                                <label for="profit_bank_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="profit-bank-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_name">Bank Name</label>
                                    <input type="text" class="form-control" name="bank_name">
                                </div>
                                <div class="form-group">
                                    <label for="bank_address">Bank Address</label>
                                    <input type="text" class="form-control" name="bank_address">
                                </div>
                                <div class="form-group">
                                    <label for="iban">IBAN</label>
                                    <input type="text" class="form-control" name="iban">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_amount_profit_bank">Total Amount of Profit</label>
                                    <input type="text" class="form-control" name="total_amount_profit_bank">
                                </div>
                                <div class="form-group">
                                    <label for="tax_withheld_bank">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_bank">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit from Another Bank Section -->
                <div class="row" id="profit-another-bank-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profit from Another Bank</label>
                            <div>
                                <input type="radio" id="profit_another_bank_yes" name="profit_another_bank" value="yes"
                                    onclick="toggleProfitAnotherBankFields(true)">
                                <label for="profit_another_bank_yes">Yes</label>
                                <input type="radio" id="profit_another_bank_no" name="profit_another_bank" value="no"
                                    onclick="toggleProfitAnotherBankFields(false)">
                                <label for="profit_another_bank_no">No</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="profit-another-bank-fields" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="another_bank_name">Bank Name</label>
                                <input type="text" class="form-control" name="another_bank_name">
                            </div>
                            <div class="form-group">
                                <label for="another_bank_address">Bank Address</label>
                                <input type="text" class="form-control" name="another_bank_address">
                            </div>
                            <div class="form-group">
                                <label for="another_iban">IBAN</label>
                                <input type="text" class="form-control" name="another_iban">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_amount_profit_another_bank">Total Amount of Profit</label>
                                <input type="text" class="form-control" name="total_amount_profit_another_bank">
                            </div>
                            <div class="form-group">
                                <label for="tax_withheld_another_bank">Amount of Tax Withheld</label>
                                <input type="text" class="form-control" name="tax_withheld_another_bank">
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Profit from Dividends Section -->
                <div class="row" id="profit-dividends-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profit from Dividends</label>
                            <div>
                                <input type="radio" id="profit_dividends_yes" name="profit_dividends" value="yes"
                                    onclick="toggleProfitDividendsFields(true)">
                                <label for="profit_dividends_yes">Yes</label>
                                <input type="radio" id="profit_dividends_no" name="profit_dividends" value="no"
                                    onclick="toggleProfitDividendsFields(false)">
                                <label for="profit_dividends_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="profit-dividends-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_amount_dividend">Total Amount of Dividend</label>
                                    <input type="text" class="form-control" name="total_amount_dividend">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_dividend">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_dividend">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit/Loss from Asset Sale Section -->
                <div class="row" id="asset-sale-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profit/Loss from Asset Sale</label>
                            <div>
                                <input type="radio" id="asset_sale_yes" name="asset_sale" value="yes"
                                    onclick="toggleAssetSaleFields(true)">
                                <label for="asset_sale_yes">Yes</label>
                                <input type="radio" id="asset_sale_no" name="asset_sale" value="no"
                                    onclick="toggleAssetSaleFields(false)">
                                <label for="asset_sale_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="asset-sale-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type_of_asset_sold">Type of Asset Sold</label>
                                    <input type="text" class="form-control" name="type_of_asset_sold">
                                </div>
                                <div class="form-group">
                                    <label for="date_of_purchase">Date of Purchase</label>
                                    <input type="date" class="form-control" name="date_of_purchase">
                                </div>
                                <div class="form-group">
                                    <label for="date_of_sale">Date of Sale</label>
                                    <input type="date" class="form-control" name="date_of_sale">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount_of_profit">Amount of Profit</label>
                                    <input type="text" class="form-control" name="amount_of_profit">
                                </div>
                                <div class="form-group">
                                    <label for="amount_of_loss">Amount of Loss</label>
                                    <input type="text" class="form-control" name="amount_of_loss">
                                </div>
                                <div class="form-group">
                                    <label for="tax_withheld_asset_sale">Any Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_asset_sale">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit from Bonds/Funds/Certificates Section -->
                <div class="row" id="profit-bonds-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profit from Bonds/Funds/Certificates</label>
                            <div>
                                <input type="radio" id="profit_bonds_yes" name="profit_bonds" value="yes"
                                    onclick="toggleProfitBondsFields(true)">
                                <label for="profit_bonds_yes">Yes</label>
                                <input type="radio" id="profit_bonds_no" name="profit_bonds" value="no"
                                    onclick="toggleProfitBondsFields(false)">
                                <label for="profit_bonds_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="profit-bonds-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name_of_bond">Name of Bond/Fund/Certificate</label>
                                    <input type="text" class="form-control" name="name_of_bond">
                                </div>
                                <div class="form-group">
                                    <label for="total_amount_profit_bonds">Total Amount of Profit</label>
                                    <input type="text" class="form-control" name="total_amount_profit_bonds">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_bonds">Amount of Tax Withheld</label>
                                    <input type="text" class="form-control" name="tax_withheld_bonds">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




                <script>
                    function toggleSalaryFields(show) {
                    var salaryFields = document.getElementById('salary-fields');
                    var salaryFieldsTax = document.getElementById('salary-fields-tax');
                    if (show) {
                        salaryFields.style.display = 'block';
                        salaryFieldsTax.style.display = 'block';
                    } else {
                        salaryFields.style.display = 'none';
                        salaryFieldsTax.style.display = 'none';
                    }
                }
            
                function togglePensionFields(show) {
                    var pensionFields = document.getElementById('pension-fields');
                    var pensionFieldsAnother = document.getElementById('pension-fields-another');
                    if (show) {
                        pensionFields.style.display = 'block';
                        pensionFieldsAnother.style.display = 'block';
                    } else {
                        pensionFields.style.display = 'none';
                        pensionFieldsAnother.style.display = 'none';
                    }
                }
            
                function toggleCommissionsFields(show) {
                    var commissionsTypeField = document.getElementById('commissions-type-field');
                    if (show) {
                        commissionsTypeField.style.display = 'block';
                    } else {
                        commissionsTypeField.style.display = 'none';
                    }
                }
            
                function toggleLifeCommissionFields(show) {
                    var lifeCommissionFields = document.getElementById('life-commission-fields');
                    if (show) {
                        lifeCommissionFields.style.display = 'block';
                    } else {
                        lifeCommissionFields.style.display = 'none';
                    }
                }
            
                function toggleNonLifeCommissionFields(show) {
                    var nonLifeCommissionFields = document.getElementById('non-life-commission-fields');
                    if (show) {
                        nonLifeCommissionFields.style.display = 'block';
                    } else {
                        nonLifeCommissionFields.style.display = 'none';
                    }
                }
            
                function toggleAdvertisingCommissionFields(show) {
                    var advertisingCommissionFields = document.getElementById('advertising-commission-fields');
                    if (show) {
                        advertisingCommissionFields.style.display = 'block';
                    } else {
                        advertisingCommissionFields.style.display = 'none';
                    }
                }
                function toggleOtherCommissionFields(show) {
                    var otherCommissionFields = document.getElementById('other-commission-fields');
                    if (show) {
                        otherCommissionFields.style.display = 'block';
                    } else {
                        otherCommissionFields.style.display = 'none';
                    }
                }

                function toggleFreelancerFields(show) {
                    var freelancerFields = document.getElementById('freelancer-fields');
                    if (show) {
                        freelancerFields.style.display = 'block';
                    } else {
                        freelancerFields.style.display = 'none';
                    }
                }

                function toggleRentalIncomeFields(show) {
                    var rentalIncomeFields = document.getElementById('rental-income-fields');
                    if (show) {
                        rentalIncomeFields.style.display = 'block';
                    } else {
                        rentalIncomeFields.style.display = 'none';
                    }
                }

                function toggleProfitBankFields(show) {
                    var fields = document.getElementById('profit-bank-fields');
                    fields.style.display = show ? 'block' : 'none';
                }

                function toggleProfitAnotherBankFields(show) {
                    var fields = document.getElementById('profit-another-bank-fields');
                    fields.style.display = show ? 'block' : 'none';
                }

                function toggleProfitDividendsFields(show) {
                    var fields = document.getElementById('profit-dividends-fields');
                    fields.style.display = show ? 'block' : 'none';
                }

                function toggleAssetSaleFields(show) {
                    var fields = document.getElementById('asset-sale-fields');
                    fields.style.display = show ? 'block' : 'none';
                }

                function toggleProfitBondsFields(show) {
                    var fields = document.getElementById('profit-bonds-fields');
                    fields.style.display = show ? 'block' : 'none';
                }


                </script>





                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn2" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step2 card end --}}



        {{-- step3 card --}}
        <div class="card" id="Step3" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Assets Bought</h4>
                {{-- <p class="card-description"> </p> --}}

                <br>
                <!-- Assets Bought this Tax Year Section -->
                <div class="row" id="assets-bought-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Assets Bought this Tax Year</label>
                            <div>
                                <input type="radio" id="assets_bought_yes" name="assets_bought" value="yes" onclick="toggleAssetsBoughtFields(true)">
                                <label for="assets_bought_yes">Yes</label>
                                <input type="radio" id="assets_bought_no" name="assets_bought" value="no" onclick="toggleAssetsBoughtFields(false)">
                                <label for="assets_bought_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div id="assets-bought-fields" style="display: none;">
                        <div id="assets-beginning-section" style="display: none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="beginning_value">Value of assets beginning of this Tax Year</label>
                                    <input type="number" class="form-control" name="beginning_value">
                                </div>
                            </div>
                        </div>
                        <div id="asset-fields-container">
                            <div class="row asset-fields">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="asset_type">Describe Type of Asset</label>
                                        <input type="text" class="form-control" name="asset_type[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="purchase_date">Date of purchase</label>
                                        <input type="date" class="form-control" name="purchase_date[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="asset_value">Asset Value Amount</label>
                                        <input type="number" class="form-control" name="asset_value[]">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary mt-4" onclick="addMoreAssetFields()">Add More</button>
                        </div>
                    </div>
                </div>

                <script>
                    function toggleAssetsBoughtFields(show) {
                        var fields = document.getElementById('assets-bought-fields');
                        var beginningSection = document.getElementById('assets-beginning-section');
                        fields.style.display = show ? 'block' : 'none';
                        beginningSection.style.display = show ? 'block' : 'none';

                        if (!show) {
                            clearAssetFields();
                        }
                    }

                    function addMoreAssetFields() {
                        var container = document.getElementById('asset-fields-container');
                        var original = document.querySelector('.asset-fields').cloneNode(true);

                        // Clear the input values in the cloned node
                        var inputs = original.querySelectorAll('input');
                        inputs.forEach(input => input.value = '');

                        container.appendChild(original);
                    }

                    function clearAssetFields() {
                        var container = document.getElementById('asset-fields-container');
                        container.innerHTML = '';
                        addMoreAssetFields(); // Add one initial set of fields
                    }
                </script>



                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn3" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step3 card end --}}



        {{-- step4 card --}}
        <div class="card" id="Step4" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Bank Accounts Balance</h4>
                {{-- <p class="card-description"> </p> --}}

                <!-- Bank Accounts Balance Section -->
                <div class="row" id="bank-accounts-balance-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="beginning_balance">Balance of all bank accounts beginning of this Tax Year (July 1)</label>
                            <input type="number" class="form-control" name="beginning_balance" id="beginning_balance">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_balance">Balance of all bank accounts end of this Tax Year (June 30th)</label>
                            <input type="number" class="form-control" name="end_balance" id="end_balance">
                        </div>
                    </div>
                </div>


                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn4" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step4 card end --}}

        {{-- step5 card --}}
            <div class="card" id="Step5" style="display: none">
                <div class="card-body">
                    <h4 class="card-title">Abroad Funds</h4>
                    {{-- <p class="card-description"> </p> --}}
    
                    <!-- Funds from Friends or Family Abroad Section -->
                    <div class="row" id="funds-from-abroad-section">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="funds_received_abroad">Did you receive any funds from friends or family abroad?</label>
                                <input type="number" class="form-control" name="funds_received_abroad" id="funds_received_abroad">
                            </div>
                        </div>
                    </div>

    
    
                    <br>
                    <div class="col-12 grid-margin">
                        <button type="submit" id="btn5" class="btn btn-primary mr-2">Submit </button>
                    </div>
    
                </div>
            </div>
        {{-- step5 card end --}}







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

            $("#btn4").click(function() {
                $("#Step4").hide();
                $("#Step5").show();
            });

        });
    </script>


    @endsection
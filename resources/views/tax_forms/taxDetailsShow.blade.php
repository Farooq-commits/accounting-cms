@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Tax Details </h4>
         <p class="card-description"></p>

          <br>
       
          <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" value="{{ $taxForm->name }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" class="form-control" id="email" value="{{ $taxForm->email }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="cnic">CNIC</label>
                    <input type="text" class="form-control" id="cnic" value="{{ $taxForm->cnic }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="cell_number">Cell Number</label>
                    <input type="text" class="form-control" id="cell_number" value="{{ $taxForm->cell_number }}" >
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_annual_salary">Total Annual Salary</label>
                    <input type="text" class="form-control" id="total_annual_salary" value="{{ $taxForm->total_annual_salary }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_salary_tax_withheld">Total Salary Tax Withheld</label>
                    <input type="text" class="form-control" id="total_salary_tax_withheld" value="{{ $taxForm->total_salary_tax_withheld }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="annual_pension_one_source">Annual Pension (One Source)</label>
                    <input type="text" class="form-control" id="annual_pension_one_source" value="{{ $taxForm->annual_pension_one_source }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="pension_another_source">Pension (Another Source)</label>
                    <input type="text" class="form-control" id="pension_another_source" value="{{ $taxForm->pension_another_source }}" >
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="pension_tax_withheld">Pension Tax Withheld</label>
                    <input type="text" class="form-control" id="pension_tax_withheld" value="{{ $taxForm->pension_tax_withheld }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_annual_commissions_life">Total Annual Commissions (Life)</label>
                    <input type="text" class="form-control" id="total_annual_commissions_life" value="{{ $taxForm->total_annual_commissions_life }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="tax_withheld_life">Tax Withheld (Life)</label>
                    <input type="text" class="form-control" id="tax_withheld_life" value="{{ $taxForm->tax_withheld_life }}" >
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_annual_commissions_non_life">Total Annual Commissions (Non-Life)</label>
                    <input type="text" class="form-control" id="total_annual_commissions_non_life" value="{{ $taxForm->total_annual_commissions_non_life }}" >
                </div>
            </div>
        </div>

        <br>

        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="bank_name">Bank Name</label>
                    <input type="text" class="form-control" id="bank_name" value="{{ $taxForm->bank_name }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="bank_address">Bank Address</label>
                    <input type="text" class="form-control" id="bank_address" value="{{ $taxForm->bank_address }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="iban">IBAN</label>
                    <input type="text" class="form-control" id="iban" value="{{ $taxForm->iban }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_amount_profit_bank">Total Amount Profit (Bank)</label>
                    <input type="text" class="form-control" id="total_amount_profit_bank" value="{{ $taxForm->total_amount_profit_bank }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="tax_withheld_bank">Tax Withheld (Bank)</label>
                    <input type="text" class="form-control" id="tax_withheld_bank" value="{{ $taxForm->tax_withheld_bank }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="another_bank_name">Another Bank Name</label>
                    <input type="text" class="form-control" id="another_bank_name" value="{{ $taxForm->another_bank_name }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="another_bank_address">Another Bank Address</label>
                    <input type="text" class="form-control" id="another_bank_address" value="{{ $taxForm->another_bank_address }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="another_iban">Another IBAN</label>
                    <input type="text" class="form-control" id="another_iban" value="{{ $taxForm->another_iban }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_amount_profit_another_bank">Total Amount Profit (Another Bank)</label>
                    <input type="text" class="form-control" id="total_amount_profit_another_bank" value="{{ $taxForm->total_amount_profit_another_bank }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="tax_withheld_another_bank">Tax Withheld (Another Bank)</label>
                    <input type="text" class="form-control" id="tax_withheld_another_bank" value="{{ $taxForm->tax_withheld_another_bank }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_amount_dividend">Total Amount Dividend</label>
                    <input type="text" class="form-control" id="total_amount_dividend" value="{{ $taxForm->total_amount_dividend }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="tax_withheld_dividend">Tax Withheld (Dividend)</label>
                    <input type="text" class="form-control" id="tax_withheld_dividend" value="{{ $taxForm->tax_withheld_dividend }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="type_of_asset_sold">Type of Asset Sold</label>
                    <input type="text" class="form-control" id="type_of_asset_sold" value="{{ $taxForm->type_of_asset_sold }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="date_of_purchase">Date of Purchase</label>
                    <input type="text" class="form-control" id="date_of_purchase" value="{{ $taxForm->date_of_purchase }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="date_of_sale">Date of Sale</label>
                    <input type="text" class="form-control" id="date_of_sale" value="{{ $taxForm->date_of_sale }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="amount_of_profit">Amount of Profit</label>
                    <input type="text" class="form-control" id="amount_of_profit" value="{{ $taxForm->amount_of_profit }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="amount_of_loss">Amount of Loss</label>
                    <input type="text" class="form-control" id="amount_of_loss" value="{{ $taxForm->amount_of_loss }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="tax_withheld_asset_sale">Tax Withheld (Asset Sale)</label>
                    <input type="text" class="form-control" id="tax_withheld_asset_sale" value="{{ $taxForm->tax_withheld_asset_sale }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="name_of_bond">Name of Bond</label>
                    <input type="text" class="form-control" id="name_of_bond" value="{{ $taxForm->name_of_bond }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="total_amount_profit_bonds">Total Amount Profit (Bonds)</label>
                    <input type="text" class="form-control" id="total_amount_profit_bonds" value="{{ $taxForm->total_amount_profit_bonds }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="tax_withheld_bonds">Tax Withheld (Bonds)</label>
                    <input type="text" class="form-control" id="tax_withheld_bonds" value="{{ $taxForm->tax_withheld_bonds }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="beginning_value">Beginning Value</label>
                    <input type="text" class="form-control" id="beginning_value" value="{{ $taxForm->beginning_value }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="beginning_balance">Beginning Balance</label>
                    <input type="text" class="form-control" id="beginning_balance" value="{{ $taxForm->beginning_balance }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="end_balance">End Balance</label>
                    <input type="text" class="form-control" id="end_balance" value="{{ $taxForm->end_balance }}">
                </div>
            </div>
        </div>

        {{-- <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="funds_received_abroad">Funds Received Abroad</label>
                    <input type="text" class="form-control" id="funds_received_abroad" value="{{ $taxForm->funds_received_abroad }}">
                </div>
            </div>
        </div> --}}
        <br>

        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="funds_received_abroad">Funds Received Abroad</label>
                    <input type="text" class="form-control" id="funds_received_abroad" value="{{ $taxForm->funds_received_abroad }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_life">Commission Life</label>
                    <input type="text" class="form-control" id="commission_life" value="{{ $taxForm->commission_life }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_life_held">Commission Life Held</label>
                    <input type="text" class="form-control" id="commission_life_held" value="{{ $taxForm->commission_life_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_non_life">Commission Non-Life</label>
                    <input type="text" class="form-control" id="commission_non_life" value="{{ $taxForm->commission_non_life }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_non_life_held">Commission Non-Life Held</label>
                    <input type="text" class="form-control" id="commission_non_life_held" value="{{ $taxForm->commission_non_life_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_ad">Commission AD</label>
                    <input type="text" class="form-control" id="commission_ad" value="{{ $taxForm->commission_ad }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_ad_held">Commission AD Held</label>
                    <input type="text" class="form-control" id="commission_ad_held" value="{{ $taxForm->commission_ad_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_other">Commission Other</label>
                    <input type="text" class="form-control" id="commission_other" value="{{ $taxForm->commission_other }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="commission_other_held">Commission Other Held</label>
                    <input type="text" class="form-control" id="commission_other_held" value="{{ $taxForm->commission_other_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="freelance_pak">Freelance Pakistan</label>
                    <input type="text" class="form-control" id="freelance_pak" value="{{ $taxForm->freelance_pak }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="freelance_pak_held">Freelance Pakistan Held</label>
                    <input type="text" class="form-control" id="freelance_pak_held" value="{{ $taxForm->freelance_pak_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="freelance_out">Freelance Outside Pakistan</label>
                    <input type="text" class="form-control" id="freelance_out" value="{{ $taxForm->freelance_out }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="freelance_out_held">Freelance Outside Pakistan Held</label>
                    <input type="text" class="form-control" id="freelance_out_held" value="{{ $taxForm->freelance_out_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="pension1">Pension 1</label>
                    <input type="text" class="form-control" id="pension1" value="{{ $taxForm->pension1 }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="pension1_held">Pension 1 Held</label>
                    <input type="text" class="form-control" id="pension1_held" value="{{ $taxForm->pension1_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="bonds">Bonds</label>
                    <input type="text" class="form-control" id="bonds" value="{{ $taxForm->bonds }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="bonds_held">Bonds Held</label>
                    <input type="text" class="form-control" id="bonds_held" value="{{ $taxForm->bonds_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="dividend">Dividend</label>
                    <input type="text" class="form-control" id="dividend" value="{{ $taxForm->dividend }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="dividend_held">Dividend Held</label>
                    <input type="text" class="form-control" id="dividend_held" value="{{ $taxForm->dividend_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="debt">Debt</label>
                    <input type="text" class="form-control" id="debt" value="{{ $taxForm->debt }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="debt_held">Debt Held</label>
                    <input type="text" class="form-control" id="debt_held" value="{{ $taxForm->debt_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="asset_sale">Asset Sale</label>
                    <input type="text" class="form-control" id="asset_sale" value="{{ $taxForm->asset_sale }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="asset_sale_held">Asset Sale Held</label>
                    <input type="text" class="form-control" id="asset_sale_held" value="{{ $taxForm->asset_sale_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="rental_ag">Rental Agriculture</label>
                    <input type="text" class="form-control" id="rental_ag" value="{{ $taxForm->rental_ag }}">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="rental_ag_held">Rental Agriculture Held</label>
                    <input type="text" class="form-control" id="rental_ag_held" value="{{ $taxForm->rental_ag_held }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="rental_no">Rental Non-Agriculture</label>
                    <input type="text" class="form-control" id="rental_no" value="{{ $taxForm->rental_no }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="rental_no_held">Rental Non-Agriculture Held</label>
                    <input type="text" class="form-control" id="rental_no_held" value="{{ $taxForm->rental_no_held }}">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <label for="rental_no_held">Know his password</label>
                    <input type="text" class="form-control" id="passKnow" value="{{ $taxForm->passAsk }}">
                </div>
            </div>

        </div>
        
        


<br>

</div></div>

<div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Assets Details </h4>
         <p class="card-description"></p>

         <div class="table-responsive">
         <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6 class="card-title">Asset Value</h6></th>
                    <th><h6 class="card-title">Purchase Date</h6></th>
                    <th><h6 class="card-title">Asset Type</h6></th>
                    <th><h6 class="card-title">TimeLine</h6></th>
                </tr>
            </thead>
            <tbody>
                @foreach($taxForm->assets as $asset)
                    <tr>
                        <td>{{ $asset->asset_value }}</td>
                        <td>{{ $asset->purchase_date }}</td>
                        <td>{{ $asset->asset_type }}</td>
                        <td>{{ $asset->timeLine }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

 </div></div>
 {{-- assets card end --}}


 <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">New Filer Address</h4>
         <p class="card-description"></p>

         <div class="table-responsive">
         <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6 class="card-title">Type</h6></th>
                    <th><h6 class="card-title">Form</h6></th>
                    <th><h6 class="card-title">Measurement Unit</h6></th>
                    <th><h6 class="card-title">Total Area</h6></th>
                    <th><h6 class="card-title">Unit No.</h6></th>
                    <th><h6 class="card-title">Complex / Street</h6></th>
                    <th><h6 class="card-title">Area / Locality</h6></th>
                    <th><h6 class="card-title">City</h6></th>
                    <th><h6 class="card-title">District</h6></th>
                    <th><h6 class="card-title">Capacity</h6></th>
                    <th><h6 class="card-title">% Share</h6></th>                </tr>
            </thead>
            <tbody>
                    <tr>
                        <td>{{ $taxForm->type }}</td>
                        <td>{{ $taxForm->form }}</td>
                        <td>{{ $taxForm->measurement_unit }}</td>
                        <td>{{ $taxForm->total_area }}</td>
                        <td>{{ $taxForm->unit_no }}</td>
                        <td>{{ $taxForm->complex_street }}</td>
                        <td>{{ $taxForm->area_locality }}</td>
                        <td>{{ $taxForm->city }}</td>
                        <td>{{ $taxForm->district }}</td>
                        <td>{{ $taxForm->capacity }}</td>
                        <td>{{ $taxForm->share_percentage }}</td>                    </tr>
            </tbody>
        </table>
    </div>
        
 </div></div>
 {{-- Address new Card end --}}

 <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Bank Details </h4>
         <p class="card-description"></p>

         <div class="table-responsive">
         <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6 class="card-title">TimeLine</h6></th>
                    <th><h6 class="card-title">IBN</h6></th>
                    <th><h6 class="card-title">Detail</h6></th>
                    <th><h6 class="card-title">Balance</h6></th>
                </tr>
            </thead>
            <tbody>
                @foreach($taxForm->fbrBank as $bank)
                    <tr>
                        <td>{{ $bank->timeLine }}</td>
                        <td>{{ $bank->IBN }}</td>
                        <td>{{ $bank->detail }}</td>
                        <td>{{ $bank->Balance }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
        
 </div></div>
 {{-- Bank Card end --}}

 <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Loan Details </h4>
         <p class="card-description"></p>

        <div class="table-responsive">
         <table class="table table-bordered">
            <thead>
                <tr>
                    <th><h6 class="card-title">NIC</h6></th>
                    <th><h6 class="card-title">Amount</h6></th>
                    <th><h6 class="card-title">Detail</h6></th>
                    <th><h6 class="card-title">Type</h6></th>
                </tr>
            </thead>
            <tbody>
                @foreach($taxForm->fbrLoans as $loan)
                    <tr>
                        <td>{{ $loan->NIC }}</td>
                        <td>{{ $loan->Amount }}</td>
                        <td>{{ $loan->Detail }}</td>
                        <td>{{ $loan->type }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

 </div></div>
 {{-- Loan card end --}}



</form>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

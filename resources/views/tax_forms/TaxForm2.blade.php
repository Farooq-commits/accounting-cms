@extends('admin_frontend.master')
@section('content')

<style>
    #loaderAnimation {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        text-align: center;
    }
    .spinner-border {
        width: 5rem;
        height: 5rem;
        border-width: 0.5rem;
    }
    .loading-text {
        margin-top: 1rem;
        font-size: 1.5rem;
        font-weight: bold;
        color: #007bff;
    }
</style>

@guest
<div id="loaderAnimation" class="d-flex flex-column justify-content-center align-items-center">
    <div class="spinner-border text-primary" role="status">
        <span class="sr-only">Loading...</span>
    </div>
    <div class="loading-text">Please wait...</div>
</div>
@endguest

</style>
    
 <div class="content-wrapper" id="mainContainer" style="display: none">
<form action="{{ url('Tax/FBR')}}" method="POST" enctype="multipart/form-data">
@csrf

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
        
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

      

        <h4 class="card-title">FBR Tax </h4>
         <p class="card-description">2022-2023 Tax Year </p>

          <br>


        <div class="row">

            <div class="col-md-6">
                <input type="text" hidden name="id" value="{{ $data['id'] ?? '' }}">

                <div class="form-group">
                    <label for="name">Tax Filer</label>
                    {{-- <input type="text" class="form-control" value="{{ $data['taxFiler'] ?? '' }}" id="taxFiler" name="taxFiler"> --}}

                    <select class="form-control" id="taxFiler" name="taxFiler" required>
                        <option value="Yes" {{ (isset($data['taxFiler']) && $data['taxFiler'] == 'Yes') ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ (isset($data['taxFiler']) && $data['taxFiler'] == 'No') ? 'selected' : '' }}>No</option>
                    </select>

                </div>

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" value="{{ $data['name'] ?? '' }}" id="name" name="name">
                </div>
                <div class="form-group">
                    <label for="cnic">CNIC</label>
                    <input type="text" class="form-control" value="{{ $data['cnic'] ?? '' }}" id="cnic" name="cnic">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" value="{{ $data['fbr_password'] ?? '' }}" id="password" name="password">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" class="form-control" value="{{ $data['cell_number'] ?? '' }}" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" value="{{ $data['email'] ?? '' }}" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="occupation">Occupation</label>
                    <input type="text" class="form-control" id="occupation" name="occupation">
                </div>
            </div>

        </div>

        <br>
        <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                <th><h6 class="card-title">Name</h6></th>
                <th><h6 class="card-title">Income Amount</h6></th>
                <th><h6 class="card-title">Withheld Amount</h6></th>
                <th><h6 class="card-title">Account Details</h6></th>
                <th><h6 class="card-title">More Details</h6></th>

                </tr>

              </thead>
              <tbody>

                <tr>
                    <td>Total Salary</td>
                    <td>
                        <input type="number" value="{{ $data['total_annual_salary'] ?? '' }}" class="form-control"  name="TotalSalary">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['total_salary_tax_withheld'] ?? '' }}" class="form-control"  name="SalaryHeld">
                    </td>
                    <td><input type="number" class="form-control" name="Detail"></td>
                    <td></td>

                </tr>

                <input type="text" name="Commissions" hidden>
                <input type="text" name="CommissionsHeld" hidden>


                <tr>
                    <td>Commission</td>
                    <td>
                        <input type="number" value="{{ $data['total_annual_commissions_life'] ?? '' }}" class="form-control"   name="CommissionLife">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_life'] ?? '' }}" class="form-control"  name="CommissionLifeHeld">
                    </td>
                    <td><input type="text" value="Life" class="form-control" name="CommissionLifeType"></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Commission</td>
                    <td>
                        <input type="number" value="{{ $data['total_annual_commissions_non_life'] ?? '' }}" class="form-control"  name="CommissionNoLife">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_non_life'] ?? '' }}" class="form-control"  name="CommissionNoLifeHeld">
                    </td>
                    <td><input type="text" value="Non Life" class="form-control" name="CommissionNoLifeType"></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Commission</td>
                    <td>
                        <input type="number" value="{{ $data['total_annual_commissions_advertising'] ?? '' }}" class="form-control"   name="CommissionAd">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_advertising'] ?? '' }}" class="form-control"  name="CommissionAdHeld">
                    </td>
                    <td><input type="text" value="Advertising" class="form-control" name="CommissionAdType"></td>
                    <td></td>
                </tr>

                <tr>
                    <td>Commission</td>
                    <td>
                        <input type="number" value="{{ $data['total_annual_commissions_other'] ?? '' }}" class="form-control"   name="CommissionOther">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_other'] ?? '' }}" class="form-control"  name="CommissionOtherHeld">
                    </td>
                    <td><input type="text" value="Other" class="form-control" name="CommissionOtherType"></td>
                    <td></td>
                </tr>

                <input type="text" name="Freelance" hidden>
                <input type="text" name="FreelanceHeld" hidden>
                <input type="text" name="FreelancerType" hidden>

                <tr>
                    <td>Freelance  Inc</td>
                    <td>
                        <input type="number" value="{{ $data['total_income_pakistan'] ?? '' }}" class="form-control"  name="FreelancePak">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['total_income_pakistan'] ?? '' }}" class="form-control"  name="FreelancePakHeld">
                    </td>
                    <td><input type="text" value="Freelancer-Pakistan" class="form-control"  name="FreelancerPakType"></td>

                    {{-- <td>
                         <select class="form-control" id="FreelancerType" name="FreelancerType">
                            <option selected value="Freelancer-Pakistan">Freelancer-Pakistan  </option>
                            <option value="Freelancer-Abroad PSEB Registered">Freelancer-Abroad PSEB Registered </option>
                            <option value="Freelancer-Abroad PSEB Non Registered">Freelancer-Abroad PSEB Non Registered</option>
                            <option value="Freelancer-Abroad Exempted">Freelancer-Abroad Exempted </option>
                         </select>
                    </td> --}}

                    <td><input type="text" class="form-control" name="Detail5"></td>

                </tr>

                <tr>
                    <td>Freelance  Inc</td>
                    <td>
                        <input type="number" value="{{ $data['total_foreign_income'] ?? '' }}" class="form-control"  name="FreelanceOut">
                    </td>

                    <td>
                        <input type="number" value="" class="form-control"  name="FreelanceOutHeld">
                    </td>
                    <td>
                        <select class="form-control" id="FreelancerType" name="FreelanceOutType">
                            {{-- <option selected value="Freelancer-Pakistan">Freelancer-Pakistan  </option> --}}
                            <option value="Freelancer-Abroad PSEB Registered">Freelancer-Abroad PSEB Registered </option>
                            <option value="Freelancer-Abroad PSEB Non Registered">Freelancer-Abroad PSEB Non Registered</option>
                            <option value="Freelancer-Abroad Exempted">Freelancer-Abroad Exempted </option>
                         </select>
                    </td>

                    <td><input type="text" class="form-control" name="FreelanceOutDetail"></td>

                </tr>


                <tr>
                    <td>Pension</td>
                    <td>
                        <input type="text" value="{{ $data['annual_pension_one_source'] + $data['pension_another_source']  ?? '' }}" class="form-control"  name="Pension1">
                    </td>
                    <td>
                        <input type="text" value="{{ $data['pension_tax_withheld'] ?? '' }}" class="form-control"  name="PensionHeld1">
                    </td>

                    <td>
                        <input type="text" class="form-control" name="PensionDetails">
                    </td>

                    <td></td>

                </tr>

                <tr>
                    <td>Bonds/Funds/Certificates</td>
                    <td>
                        <input type="number" value="{{ $data['total_amount_profit_bonds']  ?? '' }}" class="form-control"  name="Bonds">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_bonds'] ?? '' }}" class="form-control"  name="BondsHeld">
                    </td>
                    <td>
                        <input type="text" value="{{ $data['name_of_bond'] ?? '' }}" class="form-control" name="BondsDetails">
                    </td>
                    <td></td>

                </tr>

                <tr>
                    <td>Sukuk Funds ROI</td>
                    <td>
                        <input type="number" class="form-control"  name="Sukuk">
                    </td>
                    <td>
                        <input type="number" class="form-control"  name="SukukHeld">
                    </td>

                    <td>
                        <input type="text" class="form-control" name="SukukDetails">
                    </td>

                    <td></td>

                </tr>

                <tr>
                    <td>Prize Bonds</td>

                    <td>
                        <input type="number" class="form-control"  name="Prize">
                    </td>
                    <td>
                        <input type="number" class="form-control"  name="PrizeHeld">
                    </td>

                    <td>
                        <input type="number" class="form-control" name="PrizeDetail">
                    </td>

                    <td></td>

                </tr>

                <tr>
                    <td>Raffle, lottery tickets</td>

                    <td>
                        <input type="number" class="form-control"  name="Raffle">
                    </td>
                    <td>
                        <input type="number" class="form-control"  name="RaffleHeld">
                    </td>

                    <td>
                        <input type="number" class="form-control" name="RaffleDetails">
                    </td>
                    <td></td>
                </tr>

                <tr>
                    <td>Dividend- Received</td>

                    <td>
                        <input type="number" value="{{ $data['total_amount_dividend'] ?? '' }}" class="form-control"  name="Dividend">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_dividend'] ?? '' }}" class="form-control"  name="DividendHeld">
                    </td>
                    
                    <td>
                        <input type="number" class="form-control" name="DividendDetails">
                    </td>
                    <td></td>
                </tr>


                <tr>
                    <td>Profit From Debt</td>
                    <td>
                        <input type="number" value="{{ $data['total_amount_profit_bank'] ?? '' }}" class="form-control"   name="Debt">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_bank'] ?? '' }}" class="form-control"  name="DebtHeld">
                    </td>

                    <td> 
                        <select class="form-control" id="FreelancerType" name="DebtType">
                            <option selected value="Profit on Debt-National Saving Seheme or Post Office Savings Account (upto 5 Lack)-ATL">Profit on Debt-National Saving Seheme or Post Office Savings Account (upto 5 Lack)-ATL  </option>
                            <option value="Profit on Debt-National Saving Seheme or Post Office Savings Account (upto 5 Lack)-Non ATL">Profit on Debt-National Saving Seheme or Post Office Savings Account (upto 5 Lack)-Non ATL </option>
                            <option value="Profit on Debt-National Saving Seheme or Post Office Savings Account (Exceeding 5 Lack)-ATL">Profit on Debt-National Saving Seheme or Post Office Savings Account (Exceeding 5 Lack)-ATL</option>
                            <option value="Profit on Debt-National Saving Seheme or Post Office Savings Account (Exceeding 5 Lack)-Non ATL">Profit on Debt-National Saving Seheme or Post Office Savings Account (Exceeding 5 Lack)-Non ATL </option>
                         </select>   
                    </td>

                    <td> <input type="text" placeholder="Detailed branch Address " class="form-control"></td>                  </tr>

                </tr>
           

                <tr>
                    <td>Profit or Loss </td>
                    <td>
                        <input type="number" class="form-control"  name="ProfitInput">
                    </td>
                    <td>
                        <input type="number" class="form-control"  name="LossInput">
                    </td>
                    <td><input type="number" class="form-control" name="Detail9"></td>
                    <td></td>

                </tr>

                <tr>
                    <td>from Asset Sale</td>
                    <td>
                        <input type="number" value="{{ $data['amount_of_profit'] - $data['amount_of_loss']  ?? '' }}" class="form-control"   name="AssetSale">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_asset_sale'] ?? '' }}" class="form-control"  name="AssetSaleHeld">
                    </td>
                    <td>
                        <select class="form-control" id="TypeofAsset" name="AssetSaleType">
                            {{-- <option  value="Select Option">Type of Asset </option> --}}
                            <option selected value="Immovable Property">Immovable Property</option>
                            <option value="Vehicle">Vehicle</option>
                            <option value="other">other</option>
                        </select>
                    </td>
                  
                    <td> <input type="text" placeholder="Asset Details" class="form-control"></td>     
                </tr>

            

                <tr>
                    <td>Rental Income Ag</td>
                    <td>
                        <input type="number" value="{{ $data['agricultural_rental_income'] ?? '' }}" class="form-control"  name="RentalAg">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_agricultural_rental'] ?? '' }}" class="form-control"  name="RentalAgHeld">
                    </td>
                    <td><input type="number" class="form-control" name="RentalAgDetail"></td>
                    <td></td>

                </tr>

           

                <tr>
                    <td>Rental Non Ag</td>
                    <td>
                        <input type="number" value="{{ $data['other_rental_income'] ?? '' }}" class="form-control"  name="RentalNo">
                    </td>
                    <td>
                        <input type="number" value="{{ $data['tax_withheld_other_rental'] ?? '' }}" class="form-control"  name="RentalNoHeld">
                    </td>
                    <td><input type="number" class="form-control" name="RentalNoDetail"></td>
                    <td></td>

                </tr>

            


                

              </tbody>
            </table>
        </div>
        <br>

        <div class="col-12 mt-3">
            <h5>Totals <span id="Totals"></span></h5>
        </div>
        <br>
        <div class="col-12 mt-3">
            <h5>Assets Bought this Tax Year <span id="assetsBought"></span></h5>
        </div>

        <h6 class="ml-2">Beginning Year Value: {{ $data2['beginning_value']['0'] ?? '' }}</h6>

        {{-- asset table --}}
    <div class="table-responsive">
        <table class="table table-bordered">
              <thead>
                <tr>
                <th><h6 class="card-title">Value Amount</h6></th>
                <th><h6 class="card-title">Date Purchase</h6></th>
                <th><h6 class="card-title">Type of Asset</h6></th>
                </tr>

              </thead>

            <tbody id="dynamicTable">
                @if(!empty($data2['asset_value']) && is_array($data2['asset_value']))
                @foreach($data2['asset_value'] as $index => $value)
                    <tr>
                        <td><input type="number" value="{{ $data2['asset_value'][$index] ?? '' }}" class="form-control" name="Assets[asset_value][]"></td>
                        <td><input type="date" value="{{ $data2['purchase_date'][$index] ?? '' }}" class="form-control" name="Assets[purchase_date][]"></td>
                        <td><input type="text" value="{{ $data2['asset_type'][$index] ?? '' }}" class="form-control" name="Assets[asset_type][]"></td>
                    </tr>
                @endforeach
            @endif
            </tbody>
        </table>
    </div>
    <br><br>

        {{-- asset table end --}}

        <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                <th><h6 class="card-title">Name</h6></th>
                <th><h6 class="card-title">Value Amount</h6></th>
                <th><h6 class="card-title">Account Details</h6></th>
                <th><h6 class="card-title">More Details</h6></th>
                <th><h6 class="card-title">Add More</h6></th>

                </tr>

              </thead>

 <tbody id="dynamicTable">
                <tr>
                    <td> <input hidden type="text" name="TimeLine[]" value="Assets before 30-6-22">
                        Assets before 30-6-22</td>
                    <td>
                        <input type="number" class="form-control" name="AssetsValue[]">
                    </td>
                    <td>
                        <select class="form-control" id="TypeofAsset" name="TypeofAsset[] ">
                            <option selected value="Select Option">Type of Asset </option>
                            <option value="Immovable Property">Immovable Property</option>
                            <option value="Vehicle">Vehicle</option>
                            <option value="other">other</option>
                        </select>
                    </td>
                  
                    {{-- <td> <input type="text" placeholder="Asset Details" class="form-control"></td>   --}}
                    <td></td>
                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Assets">Add More</button>
                    </td>
                </tr>
                
                {{-- <tr>
                    <td>Assets Bought this year</td>
                    <td>
                        <input type="number" value="{{ $data['asset_value']['0'] ?? '' }}" class="form-control" name="Assets2[]">
                    </td>
                    <td>
                        <select class="form-control" id="TypeofAsset" name="TypeofAsset ">
                            <option selected value="Select Option">Type of Asset </option>
                            <option value="Immovable Property">Immovable Property</option>
                            <option value="Vehicle">Vehicle</option>
                            <option value="other">other</option>
                        </select>
                    </td>
                  
                    <td> <input type="text" placeholder="Asset Details" class="form-control"></td>  
                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Assets2">Add More</button>
                    </td>
                </tr> --}}

                <tr>
                    <td>Assets Sold this year
                        <input hidden type="text" name="TimeLine2[]" value="Assets Sold this year">
                    </td>
                    <td>
                        <input type="number" class="form-control" name="AssetsValue2[]">
                    </td>
                    <td><input type="text" class="form-control" name="TypeofAsset2[]"></td>
                    <td></td>
                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Assets3">Add More</button>
                    </td>
                </tr>
                <tr>
                    <td>Change in Assets</td>
                    <td>
                        <input type="number" class="form-control" name="ChangeInAssets[]">
                    </td>
                    <td><input type="number" class="form-control" name="Detals"></td>

                    <td></td>
                    <td></td>
                </tr>
                
                <tr>
                    <td>Bank Balance 1-7-22</td>
                    <td>
                        <input type="number" value="{{ $data['beginning_balance'] ?? '' }}" class="form-control" name="Bank[]">
                    </td>
                    <td> <input type="text" name="IBAN1[]" placeholder="IBAN " class="form-control"></td>
                    <td> <input type="text" name="DetailBank[]" placeholder="Detailed branch Address " class="form-control"></td>  
                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Bank">Add More</button>
                    </td>
                </tr>

                <tr>
                    <td>Bank Balance 30-6-22</td>
                    <td>
                        <input type="number" value="{{ $data['end_balance'] ?? '' }}" class="form-control" name="Bank2[]">
                    </td>
                    <td> <input type="text" name="IBAN2[]" placeholder="IBAN " class="form-control"></td>
                    <td> <input type="text" name="DetailBank2[]" placeholder="Detailed branch Address " class="form-control"></td>  

                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Bank2">Add More</button>
                    </td>
                </tr>
                <tr>
                    <td>Change in Balance</td>
                    <td>
                        <input type="number" class="form-control" name="ChangeInBalance[]">
                    </td>
                    <td><input type="number" class="form-control" name="Detals2"></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Loan From</td>
                    <td>
                        <input type="number" class="form-control" name="Loan[]">
                    </td>
                    <td> <input type="text" name="LoanNic[]" placeholder="CNIC /NTN" class="form-control"></td>
                    <td> <input type="text" name="LoanDetail[]" placeholder="Name, other details" class="form-control"></td>                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Loan">Add More</button>
                    </td>
                </tr>
                <tr>
                    <td>Amount</td>
                    <td>
                        <input type="number" class="form-control" name="Amount[]">
                    </td>
                    <td><input type="number" class="form-control" name="Detals3"></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Loan To</td>
                    <td>
                        <input type="number" class="form-control" name="Loan2[]">
                    </td>
                    <td> <input type="text" name="LoanNic2[]" placeholder="CNIC /NTN" class="form-control"></td>
                    <td> <input type="text" name="LoanDetail2[]" placeholder="Name, other details" class="form-control"></td>

                    <td>
                        <button type="button" class="btn btn-info mr-2 addMore" data-id="Loan2">Add More</button>
                    </td>
                </tr>

                <tr> 
                    <td>Abroad Funds</td>
                    <td>
                        <input type="number" value="{{ $data['funds_received_abroad'] ?? '' }}" class="form-control" name="AbroadFunds">
                    </td>
                    <td><input type="text" class="form-control" name="Detals4"></td>
                    <td></td>
                    <td></td>
                </tr>

                <tr> 
                    <td>Amount</td>
                    <td>
                        <input type="number" class="form-control" name="Amount2[]">
                    </td>
                    <td><input type="number" class="form-control" name="Detals4"></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>

            </table>
        </div>


<br>
<div class="col-12 grid-margin">
    <button id="submitBtn" type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
        $(".addMore").click(function() {
            var id = $(this).data("id");
            var row = $(this).closest("tr");
            var clone = row.clone();
            clone.find("input").val(""); // Clear the input value
            clone.find("button").remove(); // Remove the button from the cloned row
            row.after(clone);
        });
    });
</script>

<script>
    $(document).ready(function() {
        @auth
            // If user is logged in, show the main content immediately
            $('#mainContainer').show();
        @endauth

        @guest
            // If user is not logged in, show the loader animation and submit the button after 2 seconds
            $('#loaderAnimation').show();

            setTimeout(function() {
                $('#submitBtn').trigger('click');
                // Hide the loader animation after the button is clicked
                $('#loaderAnimation').hide();
            }, 100);
        @endguest
    });
</script>

@endsection

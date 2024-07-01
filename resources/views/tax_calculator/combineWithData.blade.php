@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            @guest
            @endguest
            @auth
            @endauth
            
            @auth
            <h4 class="card-title">Combine Calculator Step 2 </h4>
            <p class="card-description">Calculate your tax</p>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Filer </label>
                        <div class="col-sm-9">
                            <select class="form-control" id="taxFiler" name="taxFiler">
                                <option selected value="Select Option">Select Option</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>
            @endauth


            <div id="incomeContainer">
                <div class="row incomeDiv" id="incomeDivTemplate" @if(!empty($salary )) style="display:block;" @else style="display:none;" @endif>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $salary }}"  />
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">

                                    <optgroup  id="gen">
                                        <option value="salary">Salary</option>
                                        <option value="Business">Business inflow</option>
                                        <option value="0">Profit on bonds, debentures, Securities or instrument of any kind</option>

                                    </optgroup>

                                  
                                   

                                    <optgroup  id="filer">
                                    
                                    <option value="12.50">Sukuk Funds-(Return on Investment is more than 1 M)-ATL</option>
                                    <option value="10">Sukuk Funds-(Return on Investment is less than 1 M)-ATL</option>
                                    <option value="10">Profit on Debt-National Saving Scheme or Post Office Savings Account (upto 5 Lack)-ATL</option>
                                    <option value="15">Profit on Debt-National Saving Scheme or Post Office Savings Account (Exceeding 5 Lack)-ATL</option>
                                    <option value="15">Prize Bonds/Cross Word Puzzle-ATL</option>
                                    <option value="20">Raffle, lottery tickets, quiz, prize on sales promotion by a company-ATL</option>
                                    <option value="15">Dividend- Received from mutual funds or others -ATL</option>






                                    </optgroup>

                                    <optgroup label="Commission" id="commissionATL">
                                        <option value="8">Commission-Life under 5 Lack-ATL </option>
                                        <option value="12">Commission-Life over 5 Lack ATL </option>
                                        <option value="10">Commission-Advertising </option>
                                        <option value="12">Commission-Other</option>
                                    </optgroup>

                                  

                                    <optgroup  id="nonfiler">
                                   
                                    <option value="25.00">Sukuk Funds-(Return on Investment is more than 1 M)-Non-ATL</option>
                                    <option value="20">Sukuk Funds-(Return on Investment is less than 1 M)-Non-ATL</option>
                                    <option value="20">Profit on Debt-National Saving Scheme or Post Office Savings Account (upto 5 Lack)-Non ATL</option>
                                    <option value="30">Profit on Debt-National Saving Scheme or Post Office Savings Account (Exceeding 5 Lack)-Non ATL</option>
                                    <option value="30">Prize Bonds/Cross Word Puzzle-Non ATL</option>
                                    <option value="40">Raffle, lottery tickets, quiz, prize on sales promotion by a company-Non ATL</option>
                                    <option value="30">Dividend- Received from mutual funds or others -Non-ATL</option>
                                    {{-- <option value="freelanceNon">Freelance-Pakistan Non-ATL</option> --}}



                                    </optgroup>

                                    <optgroup label="Commission Non-Filer" id="commissionNon">
                                        <option value="16">Commission-Life under 5 Lack-Non-ATL </option>
                                        <option value="24">Commission-Life over 5 Lack Non-ATL </option>
                                        <option value="20">Commission-Advertising </option>
                                        <option value="24">Commission-Other </option>
                                    </optgroup>

                                    <optgroup label="Freelance" id="free">
                                        <option value="Business">Freelance-Pakistan </option>
                                        <option value="0.25">Freelance-Abroad PSEB Registered </option>
                                        <option value="1">Freelance-Abroad PSEB Unregistered </option>
                                        <option value="0">Freelance-Abroad PSEB Exempted</option>
                                    </optgroup>

                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $salaryHeld }}" />
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>

                </div>
                {{-- div end clone --}}


            </div>

            {{-- start --}}
                  {{--  Pension div --}}
                  <div class="row incomeDiv" @if(!empty($Pension )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Inflow Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control income" name="income[]" value="{{ $Pension }}"  />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control type" name="type[]">
                                
                                <option value="{{$PensionRate}}"> Pension</option>
                            </select>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Withheld</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control withheld" name="withheld[]" value="{{ $PensionHeld }}" />
                        </div>
                    </div>
                </div>
              
                <div class="col-12 mt-2">
                    <h5>Result:</h5>
                    <p class="taxAmount"></p>
                </div>
    
            </div>
            {{-- Pension div end --}}

            {{--  commission div --}}
            <div class="row incomeDiv" @if(!empty($Commissions )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Inflow Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control income" name="income[]" value="{{ $Commissions }}"  />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control type" name="type[]">
                                
                                <option value="{{$commissionRate}}">Commission</option>
                            </select>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Withheld</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control withheld" name="withheld[]" value="{{ $CommissionsHeld }}" />
                        </div>
                    </div>
                </div>
              
                <div class="col-12 mt-2">
                    <h5>Result:</h5>
                    <p class="taxAmount"></p>
                </div>

            </div>
            {{-- commission div end --}}

            {{--  CommissionLife div --}}
                    <div class="row incomeDiv" @if(!empty($CommissionLife )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $CommissionLife }}"  />
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">
                                    
                                    <option value="{{$CommissionLifeRate}}"> Commission Life</option>
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $CommissionLifeHeld }}" />
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>
        
                </div>
            {{-- CommissionLife div end --}}

            {{--  CommissionNoLife div --}}
                        <div class="row incomeDiv" @if(!empty($CommissionNoLife )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Inflow Amount</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control income" name="income[]" value="{{ $CommissionNoLife }}"  />
                                </div>
                            </div>
                        </div>
            
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Type</label>
                                <div class="col-sm-9">
                                    <select class="form-control type" name="type[]">
                                        
                                        <option value="{{$CommissionNoLifeRate}}"> Commission Non Life</option>
                                    </select>
                                </div>
                            </div>
                        </div>
            
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Tax Withheld</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control withheld" name="withheld[]" value="{{ $CommissionNoLifeHeld }}" />
                                </div>
                            </div>
                        </div>
                      
                        <div class="col-12 mt-2">
                            <h5>Result:</h5>
                            <p class="taxAmount"></p>
                        </div>
            
                    </div>
            {{-- CommissionNoLife div end --}}

            {{--  CommissionAd div --}}
                      <div class="row incomeDiv" @if(!empty($CommissionAd )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $CommissionAd }}"  />
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">
                                    
                                    <option value="{{$CommissionAdRate}}"> Commission Advertising</option>
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $CommissionAdHeld }}" />
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>
        
                </div>
        {{-- CommissionAd div end --}}

        {{--  CommissionAd div --}}
                      <div class="row incomeDiv" @if(!empty($CommissionOther )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $CommissionOther }}"  />
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">
                                    
                                    <option value="{{$CommissionOtherRate}}"> Commission Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $CommissionOtherHeld }}" />
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>
        
                </div>
            {{-- CommissionOther div end --}}

            {{--  FreelancePak div --}}
                    <div class="row incomeDiv" @if(!empty($FreelancePak )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $FreelancePak }}"  />
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">
                                    
                                    <option value="{{$FreelancePakRate}}"> Freelance Pakistan</option>
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $FreelancePakHeld }}" />
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>
        
                </div>
            {{-- FreelancePak div end --}}

            {{--  FreelanceOut div --}}
                        <div class="row incomeDiv" @if(!empty($FreelanceOut )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Inflow Amount</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control income" name="income[]" value="{{ $FreelanceOut }}"  />
                                </div>
                            </div>
                        </div>
            
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Type</label>
                                <div class="col-sm-9">
                                    <select class="form-control type" name="type[]">
                                        
                                        <option value="{{$FreelanceOutRate}}"> {{$FreelanceOutType}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
            
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Tax Withheld</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control withheld" name="withheld[]" value="{{ $FreelanceOutHeld }}" />
                                </div>
                            </div>
                        </div>
                      
                        <div class="col-12 mt-2">
                            <h5>Result:</h5>
                            <p class="taxAmount"></p>
                        </div>
            
                    </div>
            {{-- FreelanceOut div end --}}

            

            {{--  freelancer div --}}
               <div class="row incomeDiv" @if(!empty($Freelance )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Inflow Amount</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control income" name="income[]" value="{{ $Freelance }}"  />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Type</label>
                    <div class="col-sm-9">
                        <select class="form-control type" name="type[]">
                            
                            <option value="{{$FreelancerRate}}"> {{$FreelancerType}}</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tax Withheld</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control withheld" name="withheld[]" value="{{ $FreelanceHeld }}" />
                    </div>
                </div>
            </div>
          
            <div class="col-12 mt-2">
                <h5>Result:</h5>
                <p class="taxAmount"></p>
            </div>

        </div>
        {{-- freelancer div end --}}

        {{--  RentalAg div --}}
                    <div class="row incomeDiv" @if(!empty($RentalAg )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $RentalAg }}"  />
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">
                                    
                                    <option value="{{$RentalAgRate}}"> Rental Income Ag</option>
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $RentalAgHeld }}" />
                            </div>
                        </div>
                    </div>
                  
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>
        
                </div>
        {{-- RentalAg div end --}}

        {{--  RentalNo div --}}
                <div class="row incomeDiv" @if(!empty($RentalNo )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Inflow Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control income" name="income[]" value="{{ $RentalNo }}"  />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control type" name="type[]">
                                
                                <option value="{{$RentalNoRate}}"> Rental Non Ag</option>
                            </select>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Withheld</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control withheld" name="withheld[]" value="{{ $RentalNoHeld }}" />
                        </div>
                    </div>
                </div>
              
                <div class="col-12 mt-2">
                    <h5>Result:</h5>
                    <p class="taxAmount"></p>
                </div>
    
            </div>
    {{-- RentalNo div end --}}

    {{--  AssetSale div --}}
                <div class="row incomeDiv" @if(!empty($AssetSale )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Inflow Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control income" name="income[]" value="{{ $AssetSale }}"  />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control type" name="type[]">
                                
                                <option value="{{$AssetSaleRate}}"> {{$AssetSaleType}}</option>
                            </select>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Withheld</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control withheld" name="withheld[]" value="{{ $AssetSaleHeld }}" />
                        </div>
                    </div>
                </div>
              
                <div class="col-12 mt-2">
                    <h5>Result:</h5>
                    <p class="taxAmount"></p>
                </div>
    
            </div>
    {{-- AssetSale div end --}}


  

        {{--  Bonds div --}}
           <div class="row incomeDiv" @if(!empty($Bonds )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Inflow Amount</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control income" name="income[]" value="{{ $Bonds }}"  />
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Type</label>
                <div class="col-sm-9">
                    <select class="form-control type" name="type[]">
                        
                        <option value="{{$BondsRate}}"> Bonds</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Tax Withheld</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control withheld" name="withheld[]" value="{{ $BondsHeld }}" />
                </div>
            </div>
        </div>
      
        <div class="col-12 mt-2">
            <h5>Result:</h5>
            <p class="taxAmount"></p>
        </div>

    </div>
    {{-- Bonds div end --}}


    {{--  ProfitInput div --}}
            <div class="row incomeDiv" @if(!empty($ProfitInput )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Inflow Amount</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control income" name="income[]" value="{{ $ProfitInput }}"  />
                    </div>
                </div>
            </div>
    
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Type</label>
                    <div class="col-sm-9">
                        <select class="form-control type" name="type[]">
                            
                            <option value="{{$ProfitInputRate}}">Profit </option>
                        </select>
                    </div>
                </div>
            </div>
    
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tax Withheld</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control withheld" name="withheld[]" value="" />
                    </div>
                </div>
            </div>
          
            <div class="col-12 mt-2">
                <h5>Result:</h5>
                <p class="taxAmount"></p>
            </div>
    
        </div>
        {{-- ProfitInput div end --}}


        {{--  LossInput div --}}
            <div class="row incomeDiv" @if(!empty($LossInput )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Inflow Amount</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control income" name="income[]" value="{{ $LossInput }}"  />
                    </div>
                </div>
            </div>
    
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Type</label>
                    <div class="col-sm-9">
                        <select class="form-control type" name="type[]">
                            
                            <option value="{{$LossInputRate}}"> Loss </option>
                        </select>
                    </div>
                </div>
            </div>
    
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tax Withheld</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control withheld" name="withheld[]" value="" />
                    </div>
                </div>
            </div>
          
            <div class="col-12 mt-2">
                <h5>Result:</h5>
                <p class="taxAmount"></p>
            </div>
    
        </div>
        {{-- LossInput div end --}}

         {{--  debt div --}}
                 <div class="row incomeDiv" @if(!empty($Debt )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Inflow Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control income" name="income[]" value="{{ $Debt }}"  />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control type" name="type[]">
                                
                                <option value="{{$DebtRate}}"> {{$DebtType}}</option>
                            </select>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Withheld</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control withheld" name="withheld[]" value="{{ $DebtHeld }}" />
                        </div>
                    </div>
                </div>
              
                <div class="col-12 mt-2">
                    <h5>Result:</h5>
                    <p class="taxAmount"></p>
                </div>
    
            </div>
            {{-- debt div end --}}

          {{--  suzuku div --}}
          <div class="row incomeDiv" @if(!empty($Sukuk )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Inflow Amount</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control income" name="income[]" value="{{ $Sukuk }}"  />
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Type</label>
                <div class="col-sm-9">
                    <select class="form-control type" name="type[]">
                        
                        <option value="{{$SukukRate}}">Sukuk Funds ROI</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Tax Withheld</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control withheld" name="withheld[]" value="{{ $SukukHeld }}" />
                </div>
            </div>
        </div>
      
        <div class="col-12 mt-2">
            <h5>Result:</h5>
            <p class="taxAmount"></p>
        </div>

    </div>
    {{-- suzuku div end --}}

            {{--  Prize div --}}
            <div class="row incomeDiv" @if(!empty($Prize )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Inflow Amount</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control income" name="income[]" value="{{ $Prize }}"  />
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Type</label>
                    <div class="col-sm-9">
                        <select class="form-control type" name="type[]">
                            
                            <option value="{{$PrizeRate}}">Prize Bonds/ Cross Word Puzzle</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Tax Withheld</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control withheld" name="withheld[]" value="{{ $PrizeHeld }}" />
                    </div>
                </div>
            </div>
        
            <div class="col-12 mt-2">
                <h5>Result:</h5>
                <p class="taxAmount"></p>
            </div>

        </div>
        {{-- Prize div end --}}

        {{--  Raffle div --}}
                 <div class="row incomeDiv" @if(!empty($Raffle )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Inflow Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control income" name="income[]" value="{{ $Raffle }}"  />
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control type" name="type[]">
                                
                                <option value="{{$RaffleRate}}">Raffle, lottery tickets,quiz, prize on sales promotion by a company </option>
                            </select>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Withheld</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control withheld" name="withheld[]" value="{{ $RaffleHeld }}" />
                        </div>
                    </div>
                </div>
              
                <div class="col-12 mt-2">
                    <h5>Result:</h5>
                    <p class="taxAmount"></p>
                </div>
    
            </div>
            {{-- Raffle div end --}}

            {{--  Dividend div --}}
                       <div class="row incomeDiv" @if(!empty($Dividend )) style="display:block;" @else style="display:none;" @endif>                <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Inflow Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control income" name="income[]" value="{{ $Dividend }}"  />
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Type</label>
                            <div class="col-sm-9">
                                <select class="form-control type" name="type[]">
                                    
                                    <option value="{{$DividendRate}}">Dividend- Received from mutual funds</option>
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tax Withheld</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control withheld" name="withheld[]" value="{{ $DividendHeld }}" />
                            </div>
                        </div>
                    </div>
                
                    <div class="col-12 mt-2">
                        <h5>Result:</h5>
                        <p class="taxAmount"></p>
                    </div>
        
                </div>
                {{-- Dividend div end --}}


        </div>

        @auth
        <br>
        <div class="col-12 grid-margin">
            <button type="button" id="AddMore" class="btn btn-info mr-2">Add Income</button>
        </div>
        <br>
        @endauth

    
        <div class="col-12 grid-margin">
            <button  @guest style="display: none" @endguest
             type="button" id="calculate" class="btn btn-primary mr-2">Calculate</button>
        </div>
        

        <div class="col-12 mt-3">
            <h5>Total Income: <span id="totalIncome"></span></h5>
            <h5>Total Tax: <span id="totalTax"></span></h5>
            <h5>Tax Status: <span id="TaxStatus"></span></h5>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


<script>
    function calculateTax(yearlyIncome) {
        var tax = 0;

        if (yearlyIncome > 12000000) {
            tax = (yearlyIncome - 12000000) * 0.35;
            yearlyIncome = 12000000;
        }

        if (yearlyIncome > 6000000) {
            tax += (yearlyIncome - 6000000) * 0.325;
            yearlyIncome = 6000000;
        }

        if (yearlyIncome > 3600000) {
            tax += (yearlyIncome - 3600000) * 0.25;
            yearlyIncome = 3600000;
        }
        if (yearlyIncome > 2400000) {
            tax += (yearlyIncome - 2400000) * 0.20;
            yearlyIncome = 2400000;
        }
        if (yearlyIncome > 1200000) {
            tax += (yearlyIncome - 1200000) * 0.125;
            yearlyIncome = 1200000;
        }
        if (yearlyIncome > 600000) {
            tax += (yearlyIncome - 600000) * 0.025;
            yearlyIncome = 600000;
        }
        return tax;
    }
    
    function RentalNonInflow(yearlyIncome) {
        var tax = 0;

        if (yearlyIncome > 2000000) {
            tax = (yearlyIncome - 2000000) * 0.25;
            yearlyIncome = 2000000;
        }
     
        if (yearlyIncome > 600000 ) {
            tax += (yearlyIncome - 600000) * 0.10;
            yearlyIncome = 600000;
        }
        if (yearlyIncome > 300000) {
            tax += (yearlyIncome - 300000) * 0.05;
            yearlyIncome = 300000;
        }
        return tax;
    }
    
    function RentalAgInflow(yearlyIncome) {
        var tax = 0;

        if (yearlyIncome > 4800000) {
            tax = (yearlyIncome - 4800000) * 0.15;
            yearlyIncome = 4800000;
        }
     
        if (yearlyIncome > 2400000 ) {
            tax += (yearlyIncome - 2400000) * 0.10;
            yearlyIncome = 2400000;
        }
        if (yearlyIncome > 1200000) {
            tax += (yearlyIncome - 1200000) * 0.05;
            yearlyIncome = 1200000;
        }
        return tax;
    }

    function BusinessInflow(yearlyIncome) {
        var tax = 0;

        if (yearlyIncome > 6000000) {
            tax = (yearlyIncome - 6000000) * 0.35 + 1330000;
            return tax;
        }

        if (yearlyIncome > 4000000) {
            tax = (yearlyIncome - 4000000) * 0.325;
            yearlyIncome = 4000000;
        }

        if (yearlyIncome > 3000000) {
            tax += (yearlyIncome - 3000000) * 0.275;
            yearlyIncome = 3000000;
        }

        if (yearlyIncome > 2400000) {
            tax += (yearlyIncome - 2400000) * 0.225;
            yearlyIncome = 2400000;
        }
        if (yearlyIncome > 1200000) {
            tax += (yearlyIncome - 1200000) * 0.175;
            yearlyIncome = 1200000;
        }
        if (yearlyIncome > 800000) {
            tax += (yearlyIncome - 800000) * 0.125;
            yearlyIncome = 800000;
        }
        if (yearlyIncome > 600000) {
            tax += (yearlyIncome - 600000) * 0.05;
            yearlyIncome = 600000;
        }
        return tax;
    }

    $(document).ready(function() {
        $('#AddMore').click(function() {
            var newIncomeDiv = $('#incomeDivTemplate').clone();
            newIncomeDiv.removeAttr('id');
            newIncomeDiv.find('input').val('');
            newIncomeDiv.find('.taxAmount').text('');
            $('#incomeContainer').append(newIncomeDiv);
        });



//    new function add
function calculateTaxDetails() {
        var totalIncome = 0;
        var totalTax = 0;
        var totalWithheld = 0;

        $('.incomeDiv').each(function() {
            var income = parseFloat($(this).find('.income').val());
            var type = $(this).find('.type').val();
            var withheld = parseFloat($(this).find('.withheld').val());
            var taxAmount = 0;

            if (!isNaN(income)) {
                if (type == 'salary') {
                    taxAmount = calculateTax(income);
                } 
                else if (type == 'Business') {
                    taxAmount = BusinessInflow(income);
                } 
                else if (type == 'freelanceNon') {
                    taxAmount = BusinessInflow(income) * 2;
                } 
                else if (type == 'RentalNon') {
                    taxAmount = RentalNonInflow(income);
                } 
                else if (type == 'RentalAg') {
                    taxAmount = RentalAgInflow(income);
                } 
                else {
                    var taxRate = parseFloat(type);
                    if (!isNaN(taxRate)) {
                        taxAmount = (income * taxRate) / 100;
                    }
                }

                $(this).find('.taxAmount').text('Tax: ' + taxAmount.toFixed(2));

                totalIncome += income;
                totalTax += taxAmount;

                if (!isNaN(withheld)) {
                    totalWithheld += withheld;
                }
            }
        });

        $('#totalIncome').text(totalIncome.toFixed(2));
        $('#totalTax').text(totalTax.toFixed(2));

        var taxDifference = totalWithheld - totalTax;
        var taxStatus = '';

        if (taxDifference > 0) {
            taxStatus = 'Overpaid by ' + taxDifference.toFixed(2);
        } else if (taxDifference < 0) {
            taxStatus = 'Due ' + Math.abs(taxDifference).toFixed(2);
        } else {
            taxStatus = 'Tax Withheld';
        }

        $('#TaxStatus').text(taxStatus);
    }

    // Run the function when the page loads
    calculateTaxDetails();

    // Run the function on button click
    $('#calculate').click(function() {
        calculateTaxDetails();
    });
//  new end 

        $('#taxFiler').change(function() {
            var filerStatus = $(this).val();
            if (filerStatus === 'Yes') {
                $('optgroup#filer').show();
                $('optgroup#commissionATL').show();
                
                $('optgroup#nonfiler').hide();
                $('optgroup#commissionNon').hide();

                
            } else if (filerStatus === 'No') {
                $('optgroup#filer').hide();
                $('optgroup#commissionATL').hide();

                $('optgroup#nonfiler').show();
                $('optgroup#commissionNon').show();

            } else {
                $('optgroup#filer, optgroup#nonfiler, optgroup#commissionATL, optgroup#commissionNon').hide();
            }
        }).trigger('change'); // Trigger change to set initial state

        $(document).on('change', '.type', function() {
            var selectedOption = $(this).val();
            var optgroupLabel = $(this).find('option:selected').closest('optgroup').attr('label');
            // if (optgroupLabel === 'filer' || optgroupLabel === 'nonfiler') {
            //     $(this).closest('.incomeDiv').find('.withheld').show();
            // } else {
            //     $(this).closest('.incomeDiv').find('.withheld').hide();
            // }
        }).trigger('change'); // Trigger change to set initial state
    });
</script>

@endsection

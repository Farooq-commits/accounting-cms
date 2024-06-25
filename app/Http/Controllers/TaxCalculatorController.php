<?php

namespace App\Http\Controllers;
use App\Models\FbrTax;
use App\Models\Asset;
use App\Models\FbrBank;
use App\Models\FbrLoan;



use Illuminate\Http\Request;

class TaxCalculatorController extends Controller
{
    public function index(){
        return view('tax_calculator.index');
    }
    
    public function withholding(){
        return view('tax_calculator.withHold');
    }
    
    public function AOPnon(){
        return view('tax_calculator.AOPnon');
    }
    
    public function commission(){
        return view('tax_calculator.commission');
    }
    
    public function Freelancers(){
        return view('tax_calculator.Freelancers');
    }
    
    public function Provincial(){
        return view('tax_calculator.Provincial');
    }
    
    public function Immovable(){
        return view('tax_calculator.Immovable');
    }
    
    public function Luxury(){
        return view('tax_calculator.Luxury');
    }
    
    public function Super(){
        return view('tax_calculator.Super');
    }
    
    public function Sukuk(){
        return view('tax_calculator.Sukuk');
    }
    
    public function Profit(){
        return view('tax_calculator.Profit');
    }
    
    public function Royalties(){
        return view('tax_calculator.Royalties');
    }
    
    public function Capital(){
        return view('tax_calculator.Capital');
    }
    
    public function GST(){
        return view('tax_calculator.GST');
    }
    
    public function Prize(){
        return view('tax_calculator.Prize');
    }
    
    public function Dividend(){
        return view('tax_calculator.Dividend');
    }
    
    public function Services(){
        return view('tax_calculator.Services');
    }
    
    public function Combine(){
        return view('tax_calculator.Combine');
    }
    
    public function FBR(){
        return view('tax_calculator.FBR');
    }
    
    public function Transfer(Request $request){

        // $data = $request->all();
        // dd($data);

        $validatedData = $request->validate([
            // 'name' => 'string|max:255',
            // 'cnic' => 'string|max:255',
            // 'password' => 'string|max:255',
            // 'phone' => 'string|max:255',
            // 'email' => 'string|email|max:255',
            // 'occupation' => 'string|max:255',
            'TotalSalary' => 'numeric |nullable',
            'SalaryHeld' => 'numeric |nullable',
            'Commissions' => 'numeric |nullable',
            'CommissionsHeld' => 'numeric |nullable',
            'taxFiler' => 'string |nullable',
            'Freelance' => 'numeric |nullable',
            'FreelanceHeld' => 'numeric |nullable',
            'FreelancerType' => 'string |nullable',
            'Debt' => 'numeric |nullable',
            'DebtHeld' => 'numeric |nullable',
            'DebtType' => 'string |nullable',
            'Sukuk' => 'numeric |nullable',
            'SukukHeld' => 'numeric |nullable',
            'Prize' => 'numeric |nullable',
            'PrizeHeld' => 'numeric |nullable',
            'Raffle' => 'numeric |nullable',
            'RaffleHeld' => 'numeric |nullable',
            'Dividend' => 'numeric |nullable',
            'DividendHeld' => 'numeric |nullable',
            'Pension1' => 'numeric |nullable',
            'PensionHeld1' => 'numeric |nullable',
            'Bonds' => 'numeric |nullable',
            'BondsHeld' => 'numeric |nullable',
            'CommissionLife' => 'numeric |nullable',
            'CommissionLifeHeld' => 'numeric |nullable',
            'CommissionLifeType' => 'string |nullable',
            'CommissionNoLife' => 'numeric |nullable',
            'CommissionNoLifeHeld' => 'numeric |nullable',
            'CommissionAd' => 'numeric |nullable',
            'CommissionAdHeld' => 'numeric |nullable',
            'CommissionOther' => 'numeric |nullable',
            'CommissionOtherHeld' => 'numeric |nullable',
            'FreelancePak' => 'numeric |nullable',
            'FreelancePakHeld' => 'numeric |nullable',
            'FreelanceOut' => 'numeric |nullable',
            'FreelanceOutHeld' => 'numeric |nullable',
            'FreelanceOutType' => 'string |nullable',
            'RentalNo' => 'numeric |nullable',
            'RentalNoHeld' => 'numeric |nullable',
            'RentalAg' => 'numeric |nullable',
            'RentalAgHeld' => 'numeric |nullable',
            'AssetSale' => 'numeric |nullable',
            'AssetSaleHeld' => 'numeric |nullable',
            'AssetSaleType' => 'string |nullable',
            'ProfitInput' => 'numeric |nullable',
            'LossInput' => 'numeric |nullable',

            
            
            // Add validation for other fields as needed
        ]);

        $validatedData2 = $request->validate([
            'id' => 'required|integer|exists:fbr_taxes,id',
            'name' => 'nullable|string',
            'cnic' => 'nullable|string',
            'password' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|string',
            'TotalSalary' => 'nullable|numeric',
            'SalaryHeld' => 'nullable|numeric',
            'CommissionLife' => 'nullable|numeric',
            'CommissionLifeHeld' => 'nullable|numeric',
            'CommissionNoLife' => 'nullable|numeric',
            'CommissionNoLifeHeld' => 'nullable|numeric',
            'CommissionAd' => 'nullable|numeric',
            'CommissionAdHeld' => 'nullable|numeric',
            'CommissionOther' => 'nullable|numeric',
            'CommissionOtherHeld' => 'nullable|numeric',
            'FreelancePak' => 'nullable|numeric',
            'FreelancePakHeld' => 'nullable|numeric',
            'FreelanceOut' => 'nullable|numeric',
            'FreelanceOutHeld' => 'nullable|numeric',
            'Pension1' => 'nullable|numeric',
            'PensionHeld1' => 'nullable|numeric',
            'Bonds' => 'nullable|numeric',
            'BondsHeld' => 'nullable|numeric',
            'Dividend' => 'nullable|numeric',
            'DividendHeld' => 'nullable|numeric',
            'Debt' => 'nullable|numeric',
            'DebtHeld' => 'nullable|numeric',
            'AssetSale' => 'nullable|numeric',
            'AssetSaleHeld' => 'nullable|numeric',
            'RentalAg' => 'nullable|numeric',
            'RentalAgHeld' => 'nullable|numeric',
            'RentalNo' => 'nullable|numeric',
            'RentalNoHeld' => 'nullable|numeric',
            'AbroadFunds' => 'nullable|numeric',
        ]);

        $taxRecord = FbrTax::find($validatedData2['id']);

        $taxRecord->update([
            'name' => $validatedData2['name'],
            'cnic' => $validatedData2['cnic'],
            'fbr_password' => $validatedData2['password'],
            'cell_number' => $validatedData2['phone'],
            'email' => $validatedData2['email'],
            'total_annual_salary' => $validatedData2['TotalSalary'],
            'total_salary_tax_withheld' => $validatedData2['SalaryHeld'],
            'commission_life' => $validatedData2['CommissionLife'],
            'commission_life_held' => $validatedData2['CommissionLifeHeld'],
            'commission_non_life' => $validatedData2['CommissionNoLife'],
            'commission_non_life_held' => $validatedData2['CommissionNoLifeHeld'],
            'commission_ad' => $validatedData2['CommissionAd'],
            'commission_ad_held' => $validatedData2['CommissionAdHeld'],
            'commission_other' => $validatedData2['CommissionOther'],
            'commission_other_held' => $validatedData2['CommissionOtherHeld'],
            'freelance_pak' => $validatedData2['FreelancePak'],
            'freelance_pak_held' => $validatedData2['FreelancePakHeld'],
            'freelance_out' => $validatedData2['FreelanceOut'],
            'freelance_out_held' => $validatedData2['FreelanceOutHeld'],
            'pension1' => $validatedData2['Pension1'],
            'pension1_held' => $validatedData2['PensionHeld1'],
            'bonds' => $validatedData2['Bonds'],
            'bonds_held' => $validatedData2['BondsHeld'],
            'dividend' => $validatedData2['Dividend'],
            'dividend_held' => $validatedData2['DividendHeld'],
            'debt' => $validatedData2['Debt'],
            'debt_held' => $validatedData2['DebtHeld'],
            'asset_sale' => $validatedData2['AssetSale'],
            'asset_sale_held' => $validatedData2['AssetSaleHeld'],
            'rental_ag' => $validatedData2['RentalAg'],
            'rental_ag_held' => $validatedData2['RentalAgHeld'],
            'rental_no' => $validatedData2['RentalNo'],
            'rental_no_held' => $validatedData2['RentalNoHeld'],
            'funds_received_abroad' => $validatedData2['AbroadFunds'],
        ]);

           // Store the assets before 30-6-22
           $AssetsValue = $request->input('AssetsValue');
           $TimeLine = $request->input('TimeLine');
           $TypeofAsset = $request->input('TypeofAsset');
   
           for ($i = 0; $i < count($AssetsValue); $i++) {
            if (!empty($AssetsValue[$i])) {
               Asset::create([
                   'fbr_tax_id' => $validatedData2['id'],
                   'asset_value' => $AssetsValue[$i],
                //    'purchase_date' => $purchaseDates[$i],
                   'asset_type' => $TypeofAsset[$i],
                   'timeLine' => 'Assets before 30-6-22',
               ]);
            }
           }

             // Store the Assets Sold this year
             $AssetsValue2 = $request->input('AssetsValue2');
             $TimeLine2 = $request->input('TimeLine2');
             $TypeofAsset2 = $request->input('TypeofAsset2');
     
             for ($i = 0; $i < count($AssetsValue2); $i++) {
                if (!empty($AssetsValue2[$i])) {
                    Asset::create([
                        'fbr_tax_id' => $validatedData2['id'],
                        'asset_value' => $AssetsValue2[$i],
                        // 'purchase_date' => $purchaseDates[$i], 
                        'asset_type' => $TypeofAsset2[$i],
                        'timeLine' => 'Assets Sold this year',
                    ]);
                }
            }

            // Store the Bank Balance 1-7-22
             $Bank = $request->input('Bank');
             $DetailBank = $request->input('DetailBank');
             $IBAN1 = $request->input('IBAN1');
     
             for ($i = 0; $i < count($Bank); $i++) {
                if (!empty($Bank[$i])) {
                    FbrBank::create([
                        'fbr_tax_id' => $validatedData2['id'],
                        'Balance' => $Bank[$i],
                        'IBN' => $IBAN1[$i], 
                        'detail' => $DetailBank[$i],
                        'timeLine' => 'Bank Balance 1-7-22',
                    ]);
                }
            }

               // Store the Bank Balance 30-6-22
               $Bank2 = $request->input('Bank2');
               $DetailBank2 = $request->input('DetailBank2');
               $IBAN2 = $request->input('IBAN2');
       
               for ($i = 0; $i < count($Bank2); $i++) {
                  if (!empty($Bank2[$i])) {
                      FbrBank::create([
                          'fbr_tax_id' => $validatedData2['id'],
                          'Balance' => $Bank2[$i],
                          'IBN' => $IBAN2[$i], 
                          'detail' => $DetailBank2[$i],
                          'timeLine' => 'Bank Balance 30-6-22',
                      ]);
                  }
              }

        
        // Store the Loan From
        $Loan = $request->input('Loan');
        $LoanNic = $request->input('LoanNic');
        $LoanDetail = $request->input('LoanDetail');

        for ($i = 0; $i < count($Loan); $i++) {
         if (!empty($Loan[$i])) {
            FbrLoan::create([
                'fbr_tax_id' => $validatedData2['id'],
                'Amount' => $Loan[$i],
                'Detail' => $LoanDetail[$i],
                'NIC' => $LoanNic[$i],
                'type' => 'Loan From',
            ]);
         }
        }

             // Store the Loan to
             $Loan2 = $request->input('Loan2');
             $LoanNic2 = $request->input('LoanNic2');
             $LoanDetail2 = $request->input('LoanDetail2');
     
             for ($i = 0; $i < count($Loan2); $i++) {
              if (!empty($Loan2[$i])) {
                 FbrLoan::create([
                     'fbr_tax_id' => $validatedData2['id'],
                     'Amount' => $Loan2[$i],
                     'Detail' => $LoanDetail2[$i],
                     'NIC' => $LoanNic2[$i],
                     'type' => 'Loan To',
                 ]);
              }
             }


        $salary = $validatedData['TotalSalary'];
        $salaryHeld = $validatedData['SalaryHeld'];
        $Commissions = $validatedData['Commissions'];
        $CommissionsHeld = $validatedData['CommissionsHeld'];
        $taxFiler = $validatedData['taxFiler'];

        $Freelance = $validatedData['Freelance'];
        $FreelanceHeld = $validatedData['FreelanceHeld'];
        $FreelancerType = $validatedData['FreelancerType'];

        $Debt = $validatedData['Debt'];
        $DebtHeld = $validatedData['DebtHeld'];
        $DebtType = $validatedData['DebtType'];

        $Sukuk = $validatedData['Sukuk'];
        $SukukHeld = $validatedData['SukukHeld'];

        $Prize = $validatedData['Prize'];
        $PrizeHeld = $validatedData['PrizeHeld'];

        $Raffle = $validatedData['Raffle'];
        $RaffleHeld = $validatedData['RaffleHeld'];

        $Dividend = $validatedData['Dividend'];
        $DividendHeld = $validatedData['DividendHeld'];

        $Pension = $validatedData['Pension1'];
        $PensionHeld = $validatedData['PensionHeld1'];
        $PensionRate = 0;

        $Bonds = $validatedData['Bonds'];
        $BondsHeld = $validatedData['BondsHeld'];
        $BondsRate = 0;

        if ($taxFiler === 'Yes' && $Bonds < 1000000) {
            $BondsRate = 10;
        } elseif ($taxFiler === 'Yes' && $Bonds > 1000000) {
            $BondsRate = 12.50;
        } elseif ($taxFiler === 'No' && $Bonds < 1000000) {
            $BondsRate = 20;
        } elseif ($taxFiler === 'No' && $Bonds > 1000000) {
            $BondsRate = 25;
        }
        
        $CommissionLife = $validatedData['CommissionLife'];
        $CommissionLifeType = $validatedData['CommissionLifeType'];
        $CommissionLifeHeld = $validatedData['CommissionLifeHeld'];
        $CommissionLifeRate = 0;

        if ($taxFiler === 'Yes' && $CommissionLife < 500000) {
            $CommissionLifeRate = 8;
        } elseif ($taxFiler === 'Yes' && $CommissionLife >= 500000) {
            $CommissionLifeRate = 12;
        } elseif ($taxFiler === 'No' && $CommissionLife < 500000) {
            $CommissionLifeRate = 16;
        } elseif ($taxFiler === 'No' && $CommissionLife >= 500000) {
            $CommissionLifeRate = 24;
        }

        $CommissionNoLife = $validatedData['CommissionNoLife'];
        $CommissionNoLifeHeld = $validatedData['CommissionNoLifeHeld'];
        $CommissionNoLifeRate = 0;

        if ($taxFiler === 'Yes') {
            $CommissionNoLifeRate = 12;
        } elseif ($taxFiler === 'No' ) {
            $CommissionNoLifeRate = 24;
        }

        $CommissionAd = $validatedData['CommissionAd'];
        $CommissionAdHeld = $validatedData['CommissionAdHeld'];
        $CommissionAdRate = 0;

        if ($taxFiler === 'Yes') {
            $CommissionAdRate = 10;
        } elseif ($taxFiler === 'No' ) {
            $CommissionAdRate = 20;
        }

        $CommissionOther = $validatedData['CommissionOther'];
        $CommissionOtherHeld = $validatedData['CommissionOtherHeld'];
        $CommissionOtherRate = 0;
       
        if ($taxFiler === 'Yes') {
            $CommissionOtherRate = 12;
        } elseif ($taxFiler === 'No' ) {
            $CommissionOtherRate = 24;
        }

        $FreelancePak = $validatedData['FreelancePak'];
        $FreelancePakHeld = $validatedData['FreelancePakHeld'];
        $FreelancePakRate = "Business";

        $FreelanceOut = $validatedData['FreelanceOut'];
        $FreelanceOutHeld = $validatedData['FreelanceOutHeld'];
        $FreelanceOutType = $validatedData['FreelanceOutType'];
        $FreelanceOutRate = 0;

        if ($FreelancerType === 'Freelancer-Abroad PSEB Registered') {
            $FreelancerRate = 0.25;
        } elseif ($FreelancerType === 'Freelancer-Abroad PSEB Non Registered') {
            $FreelancerRate = 1;
        } elseif ($FreelancerType === 'Freelancer-Abroad Exempted') {
            $FreelancerRate = 0;
        }
       
        $RentalNo = $validatedData['RentalNo'];
        $RentalNoHeld = $validatedData['RentalNoHeld'];
        $RentalNoRate = 'RentalNon';

        $RentalAg = $validatedData['RentalAg'];
        $RentalAgHeld = $validatedData['RentalAgHeld'];
        $RentalAgRate = 'RentalAg';

        
        $AssetSale = $validatedData['AssetSale'];
        $AssetSaleHeld = $validatedData['AssetSaleHeld'];
        $AssetSaleType = $validatedData['AssetSaleType'];
        $AssetSaleRate = 0;

        $ProfitInput = $validatedData['ProfitInput'];
        $ProfitInputRate = 0;

        $LossInput = $validatedData['LossInput'];
        $LossInputRate = 0;


        $DividendRate = 0;

        if ($taxFiler === 'Yes') {
            $RaffleRate = 15;
        } 
        elseif ($taxFiler === 'No') {
            $RaffleRate = 30;
        } 


        $RaffleRate = 0;

        if ($taxFiler === 'Yes') {
            $RaffleRate = 20;
        } 
        elseif ($taxFiler === 'No') {
            $RaffleRate = 40;
        } 
        
        $PrizeRate = 0;

        if ($taxFiler === 'Yes') {
            $PrizeRate = 15;
        } 
        elseif ($taxFiler === 'No') {
            $PrizeRate = 30;
        } 


        $SukukRate = 0;

        if ($taxFiler === 'Yes' && $Sukuk < 1000000) {
            $SukukRate = 10;
        } elseif ($taxFiler === 'Yes' && $Sukuk > 1000000) {
            $SukukRate = 12.50;
        } elseif ($taxFiler === 'No' && $Sukuk < 1000000) {
            $SukukRate = 20;
        } elseif ($taxFiler === 'No' && $Sukuk > 1000000) {
            $SukukRate = 25;
        }


        $DebtRate = 0;

        if ($DebtType === 'Profit on Debt-National Saving Seheme or Post Office Savings Account (upto 5 Lack)-ATL') {
            $DebtRate = 10;
        } elseif ($DebtType === 'Profit on Debt-National Saving Seheme or Post Office Savings Account (upto 5 Lack)-Non ATL') {
            $DebtRate = 20;
        } elseif ($DebtType === 'Profit on Debt-National Saving Seheme or Post Office Savings Account (Exceeding 5 Lack)-ATL') {
            $DebtRate = 15;
        } elseif ($DebtType === 'Profit on Debt-National Saving Seheme or Post Office Savings Account (Exceeding 5 Lack)-Non ATL') {
            $DebtRate = 30;
        }

        $FreelancerRate = 0;

        if ($FreelancerType === 'Freelancer-Pakistan') {
            $FreelancerRate = "Business";
        } elseif ($FreelancerType === 'Freelancer-Abroad PSEB Registered') {
            $FreelancerRate = 0.25;
        } elseif ($FreelancerType === 'Freelancer-Abroad PSEB Non Registered') {
            $FreelancerRate = 1;
        } elseif ($FreelancerType === 'Freelancer-Abroad Exempted') {
            $FreelancerRate = 0;
        }


        $commissionRate = 0;

        if ($taxFiler === 'Yes' && $Commissions < 500000) {
            $commissionRate = 8;
        } elseif ($taxFiler === 'Yes' && $Commissions >= 500000) {
            $commissionRate = 12;
        } elseif ($taxFiler === 'No' && $Commissions < 500000) {
            $commissionRate = 16;
        } elseif ($taxFiler === 'No' && $Commissions >= 500000) {
            $commissionRate = 24;
        }



        return view('tax_calculator.combineWithData', compact('salary', 
        'salaryHeld', 'Commissions','CommissionsHeld','commissionRate'
        , 'Freelance', 'FreelanceHeld','FreelancerType', 'FreelancerRate'
        , 'Debt','DebtType','DebtRate', 'DebtHeld'
        , 'Sukuk', 'SukukRate', 'SukukHeld'
        , 'Raffle', 'RaffleRate', 'RaffleHeld'
        , 'Prize','PrizeRate','PrizeHeld'
        , 'Dividend','DividendRate','DividendHeld',
        'Pension','PensionHeld','PensionRate', 
        'Bonds','BondsRate','BondsHeld',
        'CommissionLife', 'CommissionLifeType', 'CommissionLifeHeld','CommissionLifeRate',
        'CommissionNoLife','CommissionNoLifeHeld','CommissionNoLifeRate',
        'CommissionAd','CommissionAdHeld','CommissionAdRate',
        'CommissionOther','CommissionOtherHeld','CommissionOtherRate',
        'FreelancePak','FreelancePakHeld','FreelancePakRate',
        'FreelanceOut','FreelanceOutHeld','FreelanceOutRate','FreelanceOutType',
        'RentalNo','RentalNoHeld','RentalNoRate',
        'RentalAg','RentalAgHeld','RentalAgRate',
        'AssetSale','AssetSaleHeld','AssetSaleType','AssetSaleRate',
        'ProfitInput','ProfitInputRate',
        'LossInput','LossInputRate'));
    }
}

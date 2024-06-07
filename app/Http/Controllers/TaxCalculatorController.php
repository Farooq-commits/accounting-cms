<?php

namespace App\Http\Controllers;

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
            
          
            // Add validation for other fields as needed
        ]);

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
        , 'Dividend','DividendRate','DividendHeld'));
    }

}

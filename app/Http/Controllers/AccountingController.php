<?php

namespace App\Http\Controllers;
use App\Models\Accounting;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionOut;



use Illuminate\Http\Request;

class AccountingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Accounting::all(); // You need to define a view to display the records

        return view('accounting.index', compact('data'));
    }

    // balance sheet
    public function balanceSheet(Request $request){

        if ($request->has('dateFrom') && $request->has('dateTo')) {
            // Get the date range from the request
            $dateFrom = $request->input('dateFrom');
            $dateTo = $request->input('dateTo');

            // new 
            $Ass = Transaction::where('main', 'Assets')
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

            $LibN = Transaction::where('main', 'Liabilities')
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

            $EquityN = Transaction::where('main', 'Equity')
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

            $Expense = Transaction::where('main', 'Expense')
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

            $Income = Transaction::where('main', 'Income')
            ->whereBetween('Date', [$dateFrom, $dateTo])
            ->get();

        } 
        else {

              // New
              $Ass = Transaction::where('main', 'Assets')
              ->get();

              $LibN = Transaction::where('main', 'Liabilities')
              ->get();

              $EquityN = Transaction::where('main', 'Equity')
              ->get();

              $Expense = Transaction::where('main', 'Expense')
              ->get();

              $Income = Transaction::where('main', 'Income')
              ->get();
        }

        // new approch
        // assets 
        $fixtotaldr = $Ass->where('sub', 'Fixed Assets')->sum('Debit');
        $fixtotalcr = $Ass->where('sub', 'Fixed Assets')->sum('Credit');
        $fixNew = $fixtotaldr - $fixtotalcr;

        $otherAssDR = $Ass->where('sub', 'Other Assets')->sum('Debit');
        $otherAssCR = $Ass->where('sub', 'Other Assets')->sum('Credit');
        $otherAssT = $otherAssDR - $otherAssCR;

        $cashAssDR = $Ass->where('sub', 'Cash/Bank')->sum('Debit');
        $cashAssCR = $Ass->where('sub', 'Cash/Bank')->sum('Credit');
        $cashAssT = $cashAssDR - $cashAssCR;

        $currentAssDR = $Ass->where('sub', 'Current Assets')->sum('Debit');
        $currentAssCR = $Ass->where('sub', 'Current Assets')->sum('Credit');
        $currentAssT = $currentAssDR - $currentAssCR;

        $totalAssets = $otherAssT+ $fixNew + $cashAssT +  $currentAssT;
        // assets end

        // lib 
        $currentLibDR = $LibN->where('sub', 'Current Liabilities')->sum('Debit');
        $currentLibCR = $LibN->where('sub', 'Current Liabilities')->sum('Credit');
        $currentLibT = $currentLibCR - $currentLibDR;

        $longLibDR = $LibN->where('sub', 'Long Term Liabilities')->sum('Debit');
        $longLibCR = $LibN->where('sub', 'Long Term Liabilities')->sum('Credit');
        $longLibT = $longLibCR - $longLibDR;

        $totalLib = $longLibT + $currentLibT;

        // equity
        $capitalEqDR = $EquityN->where('sub', 'Capital')->sum('Debit');
        $capitalEqCR = $EquityN->where('sub', 'Capital')->sum('Credit');
        $capitalEqT = $capitalEqCR - $capitalEqDR;

        $retainEqDR = $EquityN->where('sub', 'Retained Earning')->sum('Debit');
        $retainEqCR = $EquityN->where('sub', 'Retained Earning')->sum('Credit');
        $retainEqT = $retainEqCR - $retainEqDR;
        
        
        // for retain proft
        $IncoemDr = $Income->sum('Debit');
        $IncoemCr = $Income->sum('Credit');
        $IncoemT = $IncoemCr - $IncoemDr;

        $ExpenseDr = $Expense->sum('Debit');
        $ExpenseCr = $Expense->sum('Credit');
        $ExpenseT = $ExpenseDr - $ExpenseCr;

        $retainLeft = $IncoemT - $ExpenseT;


        $totalEquity = $capitalEqT + $retainEqT + $retainLeft;

        return view('accounting.balance-sheet', compact(
        'fixNew','currentAssT','otherAssT','cashAssT','totalAssets',
        'longLibT','currentLibT','totalLib',
        'totalEquity','retainLeft','retainEqT','capitalEqT'));
    }

    // profit and loss 
    public function profit(Request $request){

        if ($request->has('dateFrom') && $request->has('dateTo')) {
            // Get the date range from the request
            $dateFrom = $request->input('dateFrom');
            $dateTo = $request->input('dateTo');

            // new 
            $Income = Account::where('Account', 'Income')
            ->whereBetween('StartingDate', [$dateFrom, $dateTo])
            ->get();

            $Expense = Account::where('Account', 'Expense')
            ->whereBetween('StartingDate', [$dateFrom, $dateTo])
            ->get();
          
     
        } else {

              // New
              $Income = Account::where('Account', 'Income')
                ->get();

              $Expense = Account::where('Account', 'Expense')
                ->get();
            
        }

        $IncoemDr = $Income->sum('Debit');
        $IncoemCr = $Income->sum('Credit');
        $IncoemT = $IncoemCr - $IncoemDr;

        $ExpenseDr = $Expense->sum('Debit');
        $ExpenseCr = $Expense->sum('Credit');
        $ExpenseT = $ExpenseDr - $ExpenseCr;

        $retainLeft = $IncoemT - $ExpenseT;


        return view('accounting.profit',compact('retainLeft','ExpenseT','IncoemT'));
    }

    public function summary()
    {

       
        $data = Account::where('Account', 'Assets')->get();
        // $cash = $data->where('Category', 'Cash');
        // sub type
        $cashBank = $data->where('Type', 'Cash/Bank')->sortBy('Category');
        $fixAssets = $data->where('Type', 'Fixed Assets')->sortBy('Category');
        $otherAssets = $data->where('Type', 'Other Assets')->sortBy('Category');
        $receivableAssets = $data->where('Type', 'Accounts Receivable')->sortBy('Category');
        $currentAssets = $data->where('Type', 'Current Assets')->sortBy('Category');



        // liability section
        $liability = Account::where('Account', 'Liabilities')->get();
        $Accountslib = $liability->where('Type', 'Accounts Payable')->sortBy('Category');
        $Cardlib = $liability->where('Type', 'Credit Cards')->sortBy('Category');
        $Otherlib = $liability->where('Type', 'Current Liabilities')->sortBy('Category');
        $Longlib = $liability->where('Type', 'Long Term Liabilities')->sortBy('Category');

        $equity = Account::where('Account', 'Equity')->get()->sortBy('Category');

        // income boy 
        $income = Account::where('Account', 'Income')->get()->sortBy('Category');

        // income category
        $commissionIncome = $income->where('Category', 'Insurance Commission');
        $tax = $income->where('Category', 'Tax Prep/Filing Fee');
        $ea = $income->where('Category', 'EA Service Fee');
        $incorporation = $income->where('Category', 'Incorporating Fee');
        $payroll = $income->where('Category', 'Payroll Fee');
        $book = $income->where('Category', 'Bookkeeping Fee');
        $consult = $income->where('Category', 'Consultation Fee');
        $website = $income->where('Category', 'Website/App Fee');
        $web = $income->where('Category', 'Web Maintenance Fee');
        $domain = $income->where('Category', 'Domain Fee');
        $hosting = $income->where('Category', 'Hosting Fee');
        $it = $income->where('Category', 'IT Consult Fee');
        $seo = $income->where('Category', 'SEO Fees');
        $smm = $income->where('Category', 'SMM Fee');
        $ppc = $income->where('Category', 'PPC FEE');
        $graphic = $income->where('Category', 'Graphic Designing Fee');
        $content = $income->where('Category', 'Content Fee');
        $dividends = $income->where('Category', 'Dividends Received');
        $interest = $income->where('Category', 'Interest Earned');
        $rent = $income->where('Category', 'Rent Received');
        $royal = $income->where('Category', 'Royalties Received');
        $capital = $income->where('Category', 'Capital Gain');
        $otherIcome = $income->where('Category', 'Other Income');


        $expense = Account::where('Account', 'Expense')->get()->sortBy('Category');

        // expense categories

        // new cat in expense
        $Car = $expense->where('Category',  'Car and truck');
        $Legal = $expense->where('Category',  'Legal and professional services');
        $Vehicles1 = $expense->where('Category',  'Vehicles, machinery, and equipment');
        $Otherbus = $expense->where('Category',  'Other business property');
        $Deductible = $expense->where('Category',  'Deductible meals');


        $officer = $expense->where('Category', "Officer's Compensation");
        $charitable = $expense->where('Category',  'Charitable Contributions');
        $badDebits = $expense->where('Category',  'Bad Debts');
        $future = $expense->where('Category',  'Reserved for Future Use');
        $ad = $expense->where('Category',  'Advertising');
        $vehicle = $expense->where('Category',  'Vehicle');
        $commission = $expense->where('Category',  'Commission & Fees');
        $contract = $expense->where('Category',  'Contract Labor');
        $deplet = $expense->where('Category',  'Depletion');
        $depreciation = $expense->where('Category',  'Depreciation');
        $employee = $expense->where('Category',  'Employee Benefits');
        $insurance = $expense->where('Category',  'Insurance');
        $interestEx = $expense->where('Category',  'Interest');
        $mortgage = $expense->where('Category',  'Mortgage');
        $professional = $expense->where('Category',  'Professional Fees');
        $office = $expense->where('Category',  'Office Expense');
        $pension = $expense->where('Category',  'Pension & Profit Sharing');
        $rentEX = $expense->where('Category',  'Rent / Lease: Equipment');
        $rentPro = $expense->where('Category',  'Rent / Lease: Property');
        $repair = $expense->where('Category',  'Repair / Maintenance');
        $supplies = $expense->where('Category',  'Supplies Non Inventory');
        $taxes = $expense->where('Category',  'Taxes / Licenses');
        $travel = $expense->where('Category',  'Travel');
        $meals = $expense->where('Category',  'Meals');
        $utilities = $expense->where('Category',  'Utilities');
        $salary = $expense->where('Category',  'Salary & Wages');
        $otherEx = $expense->where('Category',  'Other Expenses');









        return view('accounting.ledger-summary', compact('cashBank','fixAssets','otherAssets',
        'receivableAssets','currentAssets','Accountslib','Cardlib','Otherlib','Longlib',
        'equity','income','expense',
        // income category
        'otherIcome','capital','royal','rent','interest','dividends','content','graphic',
        'ppc','smm','seo','it','hosting','domain','web','website','consult','book',
        'payroll','incorporation',"ea",'tax','commissionIncome',
        // expense category
        'officer','charitable','badDebits','future','ad','vehicle','commission','contract',
        'deplet','depreciation','employee','insurance','interestEx','mortgage','professional',
        'office','pension','rentEX','rentPro','repair','supplies','taxes','travel','meals',
        'utilities','salary','otherEx'
        ,'Car','Legal','Vehicles1','Otherbus','Deductible'
    ));
    }

// for cash flow 
public function cashFlow(){
        // New
        $Income = Account::where('Account', 'Income')
          ->get();

        $Expense = Account::where('Account', 'Expense')
          ->get();
      
        $IncoemDr = $Income->sum('Debit');
        $IncoemCr = $Income->sum('Credit');
        $IncoemT = $IncoemCr - $IncoemDr;

        $ExpenseDr = $Expense->sum('Debit');
        $ExpenseCr = $Expense->sum('Credit');
        $ExpenseT = $ExpenseDr - $ExpenseCr;

        $retainLeft = $IncoemT - $ExpenseT;

    $cashBank = Account::where('Type', 'Cash/Bank')
    ->orWhere('Type', 'Current Assets')
    ->get()
    ->sortBy('Category');
    $accountPay = Account::where('Type', 'Current Liabilities')->get()->sortBy('Category');
    $fixAss = Account::where('Type', 'Fixed Assets')->get()->sortBy('Category');
    $capital = Account::where('Type', 'Capital')->get()->sortBy('Category');
    $starting = Account::where('Type', 'Cash/Bank')->get()->sum('StartingBalance');





    return view('accounting.cashFlow',compact('cashBank','accountPay','retainLeft','fixAss',
    'starting','capital'));
}


    public function income()
    {
         $data = Accounting::all(); 

        return view('accounting.income', compact('data'));
    }

    public function expense()
    {
         $data = Accounting::all(); 

        return view('accounting.expense', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = Account::all();
        $item = $data;
        return view('accounting.create', compact('data','item'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate and store the newly created accounting record
        $validatedData = $request->validate([
            'date' => 'required|date',
            'Debit' => 'required|numeric',
            'Credit' => 'required|numeric',
            'Description' => 'nullable',
            'acr_id' => 'required|exists:accounts,id',
            'adr_id' => 'required|exists:accounts,id',
        ]);
    
        // Get the related account details for acr_id and adr_id
        $accountCr = Account::findOrFail($request->acr_id);
        $accountDr = Account::findOrFail($request->adr_id);
    
        // Set the additional fields in the validated data
        $validatedData['AccountCr'] = $accountCr->name;
        $validatedData['acr_main'] = $accountCr->Account;
        $validatedData['acr_sub'] = $accountCr->Type;
        $validatedData['acr_cat'] = $accountCr->Category;
    
        $validatedData['AccountDr'] = $accountDr->name;
        $validatedData['adr_main'] = $accountDr->Account;
        $validatedData['adr_sub'] = $accountDr->Type;
        $validatedData['adr_cat'] = $accountDr->Category;
    
        // Create the accounting record
        $accountingRecord = Accounting::create($validatedData);
    
        // Update the debit and credit values in the accounts table
        $accountDr->increment('Debit', $request->Debit);
        $accountCr->increment('Credit', $request->Credit);
    
        return redirect()->route('accounting.index')
            ->with('message', 'Created successfully !!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $accountingRecord = Accounting::findOrFail($id); // Find the accounting record by ID
    
            $accountingRecord->delete(); // Delete the accounting record
    
            return redirect()->route('accounting.index')
                ->with('message', 'Accounting record deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('accounting.index')
                ->with('error', 'Failed to delete accounting record');
        }
    }
    
}

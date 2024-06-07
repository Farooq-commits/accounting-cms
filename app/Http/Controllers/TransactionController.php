<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionOut;
use App\Models\Vendor;
use App\Models\Account;



use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Transaction::all();
        // $dataOut = TransactionOut::all();

        
        return view('accounting/transaction.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $vendors = Vendor::all();
        
        $comeIn = Account::where('Account', 'Income')
        // ->orWhere('Account', 'Assets')
        ->get();

        $comeOut = Account::where('Account', 'Expense')
        // ->orWhere('Account', 'Liabilities')
        ->get();
    
        return view('accounting/transaction.create', 
        compact('customers','vendors','comeIn','comeOut'));
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'Date_in' => 'nullable|date',
            'Date_out' => 'nullable|date',
            'customer_id' => 'nullable|exists:customers,cus_id',
            'for_what_money_in' => 'nullable|string',
            'amount_in_now' => 'nullable|numeric',
            'amount_later_in' => 'nullable|numeric',
            'vendor_id' => 'nullable|exists:vendors,id',
            'for_what_money_out' => 'nullable|string',
            'amount_now_out' => 'nullable|numeric',
            'amount_later_out' => 'nullable|numeric',
        ]);

        // check if money in 
        if($request->type=="Money In"){
               

                // 1st entry income account
                $moneyIn = new Transaction();
                $totalIN = $request->AmountLater_in + $request->Amount_in;

                $moneyIn->type = $request->type;
                $moneyIn->Date = $request->Date_in;
                $moneyIn->customer_id = $request->customer_id;
                $moneyIn->account_id = $request->ForWhat_in;
                $moneyIn->Debit = 0;
                $moneyIn->Credit = $totalIN;
                // for account details 
                $accountCr = Account::findOrFail($request->ForWhat_in);

                $moneyIn->account_name = $accountCr->name;
                $moneyIn->main = $accountCr->Account;
                $moneyIn->sub = $accountCr->Type;
                $moneyIn->cat = $accountCr->Category;
                // update account balance by now + later 
                $accountCr->increment('Credit', $totalIN);
                $accountCr->increment('Balance', $totalIN);

                $moneyIn->save();
                // 1st end 

                // 2nd entry for bank 
                $BankIN = new Transaction();
                $BankIN->type = $request->type;
                $BankIN->Date = $request->Date_in;
                $BankIN->customer_id = $request->customer_id;
                $BankIN->Debit = $request->Amount_in;
                $BankIN->Credit = 0;
                // account details
                $bankDr = Account::where('Code', 109)->firstOrFail();
                $BankIN->account_name = $bankDr->name;
                $BankIN->account_id = $bankDr->id;
                $BankIN->main = $bankDr->Account;
                $BankIN->sub = $bankDr->Type;
                $BankIN->cat = $bankDr->Category;

                $bankDr->increment('Debit', $request->Amount_in);
                $bankDr->increment('Balance', $request->Amount_in);
                $BankIN->save();
                // 2nd end

                // 3rd customer account for debit (create if not exists)

                $cusBoy = Customer::findOrFail($request->customer_id);
                $customerEmail = $cusBoy->email;
                // Check if the account already exists for the customer
                $existingAccount = Account::where('name', $customerEmail)->first();
                // customer transaction
                $cusIN = new Transaction();
                $cusIN->type = $request->type;
                $cusIN->Date = $request->Date_in;
                $cusIN->customer_id = $request->customer_id;
                $cusIN->Debit = $request->AmountLater_in;
                $cusIN->Credit = 0;


                if ($existingAccount) {
                    // If the account exists, increment the debit
                    // trans info 
                    $cusIN->account_name = $existingAccount->name;
                    $cusIN->account_id = $existingAccount->id;
                    $cusIN->main = $existingAccount->Account;
                    $cusIN->sub = $existingAccount->Type;
                    $cusIN->cat = $existingAccount->Category;

                    $existingAccount->increment('Debit', $request->AmountLater_in);
                    $existingAccount->increment('Balance', $request->AmountLater_in);

                } 
                else {
                   
                    // If the account doesn't exist, create a new one
                    $ledgerCus = new Account();
                    $ledgerCus->name = $customerEmail;
                    $ledgerCus->Account = "Assets";
                    // $ledgerCus->Code = $request->ForWhat_in + 22;
                    $ledgerCus->Type = "Current Assets";
                    $ledgerCus->Category = "Account Receivable";
                    $ledgerCus->StartingDate = $request->Date_in;
                    $ledgerCus->StartingBalance = 0;
                    $ledgerCus->Balance = $request->AmountLater_in;
                    $ledgerCus->Credit = 0;
                    $ledgerCus->Debit = $request->AmountLater_in;
                    $ledgerCus->save();

                    // pass id here 
                    $cusIN->account_name = $ledgerCus->name;
                    $cusIN->account_id = $ledgerCus->id;
                    $cusIN->main = $ledgerCus->Account;
                    $cusIN->sub = $ledgerCus->Type;
                    $cusIN->cat = $ledgerCus->Category;
                }
                $cusIN->save();
                // 3rd end

            return redirect()->route('transaction.index')->with('message', 'Transaction created successfully');

        }
        // for money out logic 
        else{

              // 1st entry expense  account debit
              $moneyOut = new Transaction();
              $totalOUT = $request->AmountLater_out + $request->AmountNow_out;

              $moneyOut->type = $request->type;
              $moneyOut->Date = $request->Date_out;
              $moneyOut->vendor_id = $request->vendor_id;
              $moneyOut->account_id = $request->ForWhat_out;
              $moneyOut->Debit = $totalOUT;
              $moneyOut->Credit = 0;
              // for account details 
              $accountDR = Account::findOrFail($request->ForWhat_out);

              $moneyOut->account_name = $accountDR->name;
              $moneyOut->main = $accountDR->Account;
              $moneyOut->sub = $accountDR->Type;
              $moneyOut->cat = $accountDR->Category;
              // update account balance by now + later 
              $accountDR->increment('Debit', $totalOUT);
              $accountDR->increment('Balance', $totalOUT);

              $moneyOut->save();
              // 1st end 

                // 2nd entry for bank credit
                $BankOUT = new Transaction();
                $BankOUT->type = $request->type;
                $BankOUT->Date = $request->Date_out;
                $BankOUT->vendor_id = $request->vendor_id;
                $BankOUT->Debit = 0;
                $BankOUT->Credit = $request->AmountNow_out;
                // account details
                $bankCR = Account::where('Code', 109)->firstOrFail();
                $BankOUT->account_name = $bankCR->name;
                $BankOUT->account_id = $bankCR->id;
                $BankOUT->main = $bankCR->Account;
                $BankOUT->sub = $bankCR->Type;
                $BankOUT->cat = $bankCR->Category;

                $bankCR->increment('Credit', $request->AmountNow_out);
                $bankCR->decrement('Balance', $request->AmountNow_out);
                $BankOUT->save();
                // 2nd end

                   // 3rd Vendor account for Credit (create if not exists)

                   $vendorBoy = Vendor::findOrFail($request->vendor_id);
                   $vendorEmail = $vendorBoy->email;
                   // Check if the account already exists for the customer
                   $existingAccountVR = Account::where('name', $vendorEmail)->first();
                   // customer transaction
                   $VendorOUT = new Transaction();
                   $VendorOUT->type = $request->type;
                   $VendorOUT->Date = $request->Date_out;
                   $VendorOUT->vendor_id = $request->vendor_id;
                   $VendorOUT->Debit = 0;
                   $VendorOUT->Credit = $request->AmountLater_out;
   
   
                   if ($existingAccountVR) {
                       // If the account exists, increment the debit
                       // trans info 
                       $VendorOUT->account_name = $existingAccountVR->name;
                       $VendorOUT->account_id = $existingAccountVR->id;
                       $VendorOUT->main = $existingAccountVR->Account;
                       $VendorOUT->sub = $existingAccountVR->Type;
                       $VendorOUT->cat = $existingAccountVR->Category;
   
                       $existingAccountVR->increment('Credit', $request->AmountLater_out);
                       $existingAccountVR->increment('Balance', $request->AmountLater_out);
   
                   } 
                   else {
                      
                       // If the account doesn't exist, create a new one
                       $vendorNew = new Account();
                       $vendorNew->name = $vendorEmail;
                       $vendorNew->Account = "Liabilities";
                       // $ledgerCus->Code = $request->ForWhat_in + 22;
                       $vendorNew->Type = "Current Liabilities";
                       $vendorNew->Category = "Accounts Payable";
                       $vendorNew->StartingDate = $request->Date_out;
                       $vendorNew->StartingBalance = 0;
                       $vendorNew->Balance = $request->AmountLater_out;
                       $vendorNew->Credit =  $request->AmountLater_out;
                       $vendorNew->Debit =0;
                       $vendorNew->save();
   
                       // pass id here 
                       $VendorOUT->account_name = $vendorNew->name;
                       $VendorOUT->account_id = $vendorNew->id;
                       $VendorOUT->main = $vendorNew->Account;
                       $VendorOUT->sub = $vendorNew->Type;
                       $VendorOUT->cat = $vendorNew->Category;
                   }
                   $VendorOUT->save();
                   // 3rd end
     
            return redirect()->route('transaction.index')->with('message', 'Transaction created successfully');

            
        }

    

        // Redirect to the index page or wherever you want to redirect after successful creation
        return redirect()->route('transaction.index')->with('success', 'Transaction created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Delete the transaction
        $transaction->delete();
    
        // Redirect to the index page or wherever you want to redirect after deletion
        return redirect()->route('transaction.index')->with('success', 'Transaction deleted successfully');
    }
    
}

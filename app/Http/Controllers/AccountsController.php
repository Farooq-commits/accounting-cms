<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Accounting;
use App\Models\Transaction;
use App\Models\TransactionOut;



use Illuminate\Http\Request;

class AccountsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Account::all(); 
        return view('accounts.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('accounts.create');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
        $validatedData = $request->validate([
            'name' => 'required|string',
            'Code' => 'nullable|integer|unique:accounts,Code',
            'Account' => 'required|in:Assets,Liabilities,Equity,Income,Expense',
            'Type' => 'required|string',
            // 'Description' => 'nullable|string',
            'Category' => 'required|string',
            'StartingDate' => 'nullable|date',
            'Balance' => 'nullable|numeric',
            'StartingBalance' => 'required|numeric',

            // 'ClosingBalance' => 'nullable|numeric',
            // 'Date' => 'nullable|date',
            'Debit' => 'nullable|numeric',
            'Credit' => 'nullable|numeric',
        ]);

        $account = Account::create([
            'name' => $request->input('name'),
            'Account' => $request->input('Account'),
            'Code' => $request->input('Code'),
            'Type' => $request->input('Type'),
            'Category' => $request->input('Category'),
            'StartingDate' => $request->input('StartingDate'),
            'Balance' => $request->input('StartingBalance'),
            'StartingBalance' => $request->input('StartingBalance'),
           
            'Credit' => 0,
            'Debit' => 0,
        ]);

          // Determine transaction type based on the account type
    $transactionType = '';

    switch ($account->Account) {
        case 'Assets':
        case 'Expense':
            $transactionType = 'Starting';
            break;
        case 'Liabilities':
        case 'Equity':
        case 'Income':
            $transactionType = 'starting';
            break;
    }

    $transaction = Transaction::create([
        'type' => $transactionType,
        'Date' => $request->input('StartingDate'),
        'account_id' => $account->id,
        // if condition
        'Debit' => 0,
        'Credit' => 0,

        'account_name' => $account->name,
        'main' => $account->Account,
        'sub' => $account->Type,
        'cat' => $account->Category,
    ]);

      // Update the account's credit or debit based on the transaction type
      if ($transactionType == 'starting') {
        $account->increment('Credit', $request->input('StartingBalance'));
        $transaction->increment('Credit', $request->input('StartingBalance'));

    } else {
        $account->increment('Debit', $request->input('StartingBalance'));
        $transaction->increment('Debit', $request->input('StartingBalance'));

    }

       // Save the account and transaction
       $account->save();
       $transaction->save();

        return redirect()->route('summary')
        ->with('message', 'Account created successfully!');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    
         $account = Account::find($id); 
        //  dd($account);  ->orWhere('bank_id', $id)
         $entries = Transaction::where('account_id', $id)->get();

        return view('accounts.show',compact('account','entries'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function edit(Account $account)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Account $account)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Account  $account
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $account = Account::findOrFail($id);
            $account->delete();

            return redirect()->route('summary')->with('message', 'Account deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('summary')->with('error', 'Error deleting account: ' . $e->getMessage());
        }
    }
}

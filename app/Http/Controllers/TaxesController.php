<?php

namespace App\Http\Controllers;


use App\Models\Taxes;
use App\Models\Account;
use App\Models\Customer;
use App\Models\PhysicalAddress;



use Illuminate\Http\Request;

class TaxesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Taxes::all();
        return view('taxes.index',compact('data'));
    }

               


    public function individual(Request $request){

        $customers = Customer::all();
          // Check if a customer is selected in the form
        $selectedCustomerId = $request->input('customer_id');
        $selectedCustomer = Customer::find($selectedCustomerId);
        $address = PhysicalAddress::where('customer_id',$selectedCustomerId)->get();

        // expense 
        $Expense = Account::where('Account', 'Expense')->get();
        // expense cat
        $Advertising = $Expense->where('Category', 'Advertising')->sum('Balance');
        $Commission = $Expense->where('Category', 'Commission & Fees')->sum('Balance');
        $Contract = $Expense->where('Category', 'Contract Labor')->sum('Balance');
        $Depletion = $Expense->where('Category', 'Depletion')->sum('Balance');
        $Depreciation = $Expense->where('Category', 'Depreciation')->sum('Balance');
        $Employee = $Expense->where('Category', 'Employee Benefits')->sum('Balance');
        $Insurance = $Expense->where('Category', 'Insurance')->sum('Balance');
        $Interest = $Expense->where('Category', 'Interest')->sum('Balance');
        $Mortgage = $Expense->where('Category', 'Mortgage')->sum('Balance');
        $Office = $Expense->where('Category', 'Office Expense')->sum('Balance');
        $Pension = $Expense->where('Category', 'Pension & Profit Sharing')->sum('Balance');
        $Repair = $Expense->where('Category', 'Repair / Maintenance')->sum('Balance');
        $Taxes = $Expense->where('Category', 'Taxes / Licenses')->sum('Balance');
        $Travel = $Expense->where('Category', 'Travel')->sum('Balance');
        $Utilities = $Expense->where('Category', 'Utilities')->sum('Balance');
        $Wages = $Expense->where('Category', 'Salary & Wages')->sum('Balance');
        $OtherExpenses = $Expense->where('Category', 'Other Expenses')->sum('Balance');

        $Car = $Expense->where('Category', 'Car and truck')->sum('Balance');
        $Legal = $Expense->where('Category', 'Legal and professional services')->sum('Balance');
        $Vehicles1 = $Expense->where('Category', 'Vehicles, machinery, and equipment')->sum('Balance');
        $Otherbus = $Expense->where('Category', 'Other business property')->sum('Balance');
        $Deductible = $Expense->where('Category', 'Deductible meals')->sum('Balance');
        $Meals = $Expense->where('Category', 'Meals')->sum('Balance');

        if ($selectedCustomer) {
             // If a customer is selected, get the details
            return view('taxes.individual' ,compact('Advertising',
            'Commission','Contract','Depletion','Depreciation','Employee','Insurance',
            'Interest','Mortgage','Office','Pension','Repair','Taxes','Travel',
            'Utilities','Wages','OtherExpenses',
            'Car','Legal','Vehicles1','Otherbus','Deductible','Meals', 'customers','selectedCustomer','address'));
        } 
        else {
            // If no customer is selected, return the view with only the expense data
            return view('taxes.individual' ,compact('Advertising',
            'Commission','Contract','Depletion','Depreciation','Employee','Insurance',
            'Interest','Mortgage','Office','Pension','Repair','Taxes','Travel',
            'Utilities','Wages','OtherExpenses',
            'Car','Legal','Vehicles1','Otherbus','Deductible','Meals', 'customers'));
         }
       
    }

    public function Employment(){

        return view('taxes.Employment');
    }

    public function Adjustments(){

        return view('taxes.Adjustments');
    }

    public function IndividualReturn(){

        return view('taxes.individualReturn');
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('taxes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'amount' => 'nullable|numeric',
        ]);

        Taxes::create($validatedData);

        return redirect()->route('taxes.index')->with('success', 'Tax added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Taxes $taxes)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Taxes $taxes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Taxes $taxes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Taxes $tax)
    {
    $tax->delete();

    return redirect()->route('taxes.index')->with('success', 'Tax deleted successfully');
    }
}

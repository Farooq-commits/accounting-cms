<?php

namespace App\Http\Controllers;
use App\Models\FbrTax;
use App\Models\Asset;
use App\Models\FbrBank;



use Illuminate\Http\Request;

class TaxFormController extends Controller
{
    

    public function create(){
        return view('tax_forms.taxForm');
    }
    
    public function taxDetail($id){
        // $taxForm = FbrTax::findOrFail($id);
        $taxForm = FbrTax::with('fbrBank', 'assets', 'fbrLoans')->findOrFail($id);

        return view('tax_forms.taxDetailsShow',compact('taxForm'));
    }

    public function indexTax() {
        $taxForms = FbrTax::all();
        return view('tax_forms.taxIndex', compact('taxForms'));
    }

    public function destroy($id) {
        $taxForm = FbrTax::findOrFail($id);
        $taxForm->delete();
        return redirect()->route('taxForm.indexTax')->with('success', 'Record deleted successfully');
    }

    public function taxFormStore(Request $request)
    {
        // dd($request);
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'nullable|string|max:255',
            'cell_number' => 'nullable|string|max:255',
            'fbr_password' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'cnic' => 'nullable|string|max:255',
            'total_annual_salary' => 'nullable|numeric',
            'total_salary_tax_withheld' => 'nullable|numeric',
            'annual_pension_one_source' => 'nullable|numeric',
            'pension_another_source' => 'nullable|numeric',
            'pension_tax_withheld' => 'nullable|numeric',
            'total_annual_commissions_life' => 'nullable|numeric',
            'tax_withheld_life' => 'nullable|numeric',
            'total_annual_commissions_non_life' => 'nullable|numeric',
            'tax_withheld_non_life' => 'nullable|numeric',
            'total_annual_commissions_advertising' => 'nullable|numeric',
            'tax_withheld_advertising' => 'nullable|numeric',
            'total_annual_commissions_other' => 'nullable|numeric',
            'tax_withheld_other' => 'nullable|numeric',
            // 'freelancer_button' => 'nullable|boolean',
            'total_income_pakistan' => 'nullable|numeric',
            'total_foreign_income' => 'nullable|numeric',
            'agricultural_rental_income' => 'nullable|numeric',
            'tax_withheld_agricultural_rental' => 'nullable|numeric',
            'other_rental_income' => 'nullable|numeric',
            'tax_withheld_other_rental' => 'nullable|numeric',
            'bank_name' => 'nullable|string|max:255',
            'bank_address' => 'nullable|string|max:255',
            'iban' => 'nullable|string|max:255',
            'total_amount_profit_bank' => 'nullable|numeric',
            'tax_withheld_bank' => 'nullable|numeric',
            'another_bank_name' => 'nullable|string|max:255',
            'another_bank_address' => 'nullable|string|max:255',
            'another_iban' => 'nullable|string|max:255',
            'total_amount_profit_another_bank' => 'nullable|numeric',
            'tax_withheld_another_bank' => 'nullable|numeric',
            'total_amount_dividend' => 'nullable|numeric',
            'tax_withheld_dividend' => 'nullable|numeric',
            'type_of_asset_sold' => 'nullable|string|max:255',
            'date_of_purchase' => 'nullable|date',
            'date_of_sale' => 'nullable|date',
            'amount_of_profit' => 'nullable|numeric',
            'amount_of_loss' => 'nullable|numeric',
            'tax_withheld_asset_sale' => 'nullable|numeric',
            'name_of_bond' => 'nullable|string|max:255',
            'total_amount_profit_bonds' => 'nullable|numeric',
            'tax_withheld_bonds' => 'nullable|numeric',
            'beginning_value' => 'nullable|numeric',
            'beginning_balance' => 'nullable|numeric',
            'end_balance' => 'nullable|numeric',
            'funds_received_abroad' => 'nullable|numeric',
            // Validation rules for the asset arrays
            'asset_type' => 'required|array',
            'purchase_date' => 'required|array',
            'asset_value' => 'required|array',
            'asset_type.*' => 'nullable|string',
            'purchase_date.*' => 'nullable|date',
            'asset_value.*' => 'nullable|numeric',
        ]);

        // Create a new instance of your model and fill it with validated data
        $model = new FbrTax($validatedData);
        $model->save();

        // Store the assets data
        $assetTypes = $request->input('asset_type');
        $purchaseDates = $request->input('purchase_date');
        $assetValues = $request->input('asset_value');

        for ($i = 0; $i < count($assetTypes); $i++) {
            if (!empty($assetValues[$i])) {
            Asset::create([
                'fbr_tax_id' => $model->id,
                'asset_value' => $assetValues[$i],
                'purchase_date' => $purchaseDates[$i],
                'asset_type' => $assetTypes[$i],
                'timeLine' => 'Bought this Tax Year',
            ]);
            }
        }

        $data = FbrTax::find($model->id);
        $data2 = $request->all();
        return view('tax_forms.TaxForm2', compact('data','data2')); // Replace with your desired route
    }

    

    
    public function Employee(){
        return view('tax_forms.employee');
    }
    
    public function Accounting(){
        return view('tax_forms.Accounting');
    }
    
    public function Website(){
        return view('tax_forms.Website');
    }




}

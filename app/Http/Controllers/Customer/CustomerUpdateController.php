<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\PaymentDetail;
use App\Models\DriverDetail;
use App\Models\DatesAndAmount;
use App\Models\PhysicalAddress;
use App\Models\MailingAddress;
use App\Models\WorkBussinessAddress;
use App\Models\PremiumCalculation;
use App\Http\Requests\CustomerFormRequest;
use App\Models\InsuredItem;
use App\Models\LienInfo;




class CustomerUpdateController extends Controller
{
    // echo $request->method();
    // echo $request->path();
    // echo $request->url();
    // echo Route::currentRuteName();
    // die();
    public function customerEdit(Request $request, $id){
        $customer = Customer::findOrFail($id);
        if ($customer) {
            $customer->first();
        }
        $url = 'customer-update' . "/" . $id;
        $method = 'POST';
        $btnText = "Update";
        return view('customer.customer-all-update.customer-edit',compact('customer','url','method','btnText'));
    }

    public function customerUpdate(Request $request,$id){
        $customer = Customer::findOrFail($id);
        if ($customer) {
            $update = $customer->update([
            'cus_or_lead' => $request->input('cus_or_lead'),
            'account_name' => $request->input('account_name'),
            'eft' => $request->input('eft'),
            'cus_type' => $request->input('cus_type'),
            'status' => $request->input('status'),
            'referral_src' => $request->input('refferal_src'),
            ]);
            if ($update) {
                return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    public function paymentDetailEdit($id){
        $paymentDetail = PaymentDetail::findOrFail($id);
        if ($paymentDetail) {
            $paymentDetail->first();
        }
        return view('customer.customer-all-update.payment-detail-edit',compact('paymentDetail'));
    }

    public function paymentDetailUpdate(Request $request,$id){
        $payment = PaymentDetail::findOrFail($id);
        if ($payment) {
            $update = $payment->update([
                'typ_of_pay' => $request->input('pay_type'),
                'carrier_name' => $request->input('carrier_name'),
                'policy_num' => $request->input('policy_no'),
                'due_amount' => $request->input('due_amount'),
                'due_date' => $request->input('due_date'),
                'paid_date' => $request->input('paid_date'),
                'mode_of_pay' => $request->input('mode_of_pay'),
                'received_by' => $request->input('received_by'),
                'new_due_amount' => $request->input('new_due_amount'),
                'new_due_date' => $request->input('new_due_date'),
            ]);
            if ($update) {
                return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    public function physicalAddressEdit($id){
        $physicalAddress = PhysicalAddress::findOrFail($id);
        if ($physicalAddress) {
            $physicalAddress->first();
        }
        return view('customer.customer-all-update.physical-address-edit',compact('physicalAddress'));
    }

    public function physicalAddressUpdate(Request $request,$id){
        $physicalAddress = PhysicalAddress::findOrFail($id);
        if ($physicalAddress) {
            $physicalAddressData = [
                'type_of_address' => $request->input('type_of_address'),
                'pa_street_address' => $request->input('pa_street_address'),
                'pa_city' => $request->input('pa_city'),
                'pa_country' => $request->input('pa_country'),
                'pa_state' => $request->input('pa_state'),
                'pa_zip_code' => $request->input('pa_zip_code'),
                'pa_rent_or_own' => $request->input('pa_rent_or_own'),
            ];
            $update = $physicalAddress->update($physicalAddressData);
            if ($update) {
                return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    public function mailingAddressEdit($id){
        $mailingAddress = MailingAddress::findOrFail($id);
        if ($mailingAddress) {
            $mailingAddress->first();
        }
        return view('customer.customer-all-update.mailing-address-edit',compact('mailingAddress'));
    }

    public function mailingAddressUpdate(Request $request,$id){
        $mailingAddress = MailingAddress::findOrFail($id);
        if ($mailingAddress) {
            $mailingAddressData = [
                'ma_street_address' => $request->input('ma_street_address'),
                'ma_city' => $request->input('ma_city'),
                'ma_country' => $request->input('ma_country'),
                'ma_state' => $request->input('ma_state'),
                'ma_zip_code' => $request->input('ma_zip_code'),
                'ma_rent_or_own' => $request->input('ma_rent_or_own'),
            ];
            $update = $mailingAddress->update($mailingAddressData);
            if ($update) {
                return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    public function workBusinessAddressEdit($id){
        $workBussinessAddress = WorkBussinessAddress::findOrFail($id);
        if ($workBussinessAddress) {
            $workBussinessAddress->first();
        }
        return view('customer.customer-all-update.work-business-address-edit',compact('workBussinessAddress'));
    }

    public function workBusinessAddressUpdate(Request $request,$id){
        $workBusinessAddress = WorkBussinessAddress::findOrFail($id);
        if ($workBusinessAddress) {
            $workBussinessAddressData = [
                'wb_street_address' => $request->input('wb_street_address'),
                'wb_city' => $request->input('wb_city'),
                'wb_country' => $request->input('wb_country'),
                'wb_state' => $request->input('wb_state'),
                'wb_zip_code' => $request->input('wb_zip_code'),
                'wb_rent_or_own' => $request->input('wb_rent_or_own'),
            ];
            $update = $workBusinessAddress->update($workBussinessAddressData);
            if ($update) {
                return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    public function dateAmountEdit($id){
        $datesAndAmount = DatesAndAmount::findOrFail($id);
        if ($datesAndAmount) {
            $datesAndAmount->first();
        }
        return view('customer.customer-all-update.date-amount-edit',compact('datesAndAmount'));
    }

    public function dateAmountUpdate(Request $request,$id){
        $dateAndAmount = DatesAndAmount::findOrFail($id);
        if ($dateAndAmount) {
            $datesAndAmount = [
                'effective_date' => $request->input('effective_date'),
                'expiry_date' => $request->input('expiry_date'),
                'reminder_date' => $request->input('reminder_date'),
                'canc_notice_date' => $request->input('canc_notice_date'),
                'due_date' => $request->input('da_due_date'),
                'date_paid' => $request->input('da_date_paid'),
                'next_amount_due' => $request->input('next_amount_due'),
                'new_amount_due' => $request->input('new_amount_due'),
            ];
            $update = $dateAndAmount->update($datesAndAmount);
            if ($update) {
                return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    public function driverDetailEdit($id){
        $driverDetail = DriverDetail::findOrFail($id);
        if ($driverDetail) {
            $driverDetail->first();
        }
        return view('customer.customer-all-update.driver-detail-edit',compact('driverDetail'));
    }

    public function driverDetailUpdate(Request $request,$id){
        $driverDetail = DriverDetail::findOrFail($id);
        if ($driverDetail) {
            $driverSave = [
                'driver_name' => $request->input('driver_name'),
                'relationship' => $request->input('relationship'),
                'f_name' => $request->input('f_name'),
                'm_name' => $request->input('m_name'),
                'l_name' => $request->input('l_name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'gender' => $request->input('gender'),
                'dob' => $request->input('dob'),
                'ss_no' => $request->input('ss_no'),
                'id_no' => $request->input('id_no'),
                'id_type' => $request->input('id_type'),
                'employer_or_bsn_name' => $request->input('emp_or_bsn_name'),
                'type_of_bsn_or_work' => $request->input('type_of_bsn_or_work'),
                'ein' => $request->input('ein_no'),
                'bsn_or_work_phone' => $request->input('bsn_work_phone'),
            ];
            $update = $driverDetail->update($driverSave);
            if ($update) {
                return redirect(route('customer.show',$driverDetail->customer_id))->with('success',"record updated successfully...!");
            }else {
                return redirect()->back()->with('failed','record not updated...!');
            }
        }
    }

    // for insured 
    public function customerInsuredEdit($id){
        $data = InsuredItem::findOrFail($id);
        if ($data) {
            $data->first();
        }
        return view('customer.customer-all-update.insured-edit',compact('data'));
    }

    public function customerInsuredUpdate(Request $request, $id)
{
    // Validate the form data
    $validatedData = $request->validate([
        'insured_item_no' => 'required|integer',
        'ins_com' => 'required|string|max:100',
        'policy_no' => 'required|string|max:100',
        'type' => 'required|string|max:50',
        'year' => 'required|string|max:20',
        'make' => 'required|string|max:100',
        'model' => 'required|string|max:20',
        'vin_no' => 'required|string|max:100',
        'liability_limit' => 'required|string|max:100',
        'comp_deductible' => 'required|string|max:100',
        'collison_deductible' => 'required|string|max:100',
        'um_uim_bi_limit' => 'required|string|max:100',
        'um_uim_pd' => 'required|string|max:100',
        'rent_amount' => 'required|integer',
        'towing_amount' => 'required|integer',
        'gap' => 'required|string|max:50',
        'pip_amount' => 'required|integer',
        'med_amount' => 'required|integer',
        'plan' => 'required|string|max:100',
    ]);

    // Update the "Insured Items" data based on the $id
    $data = InsuredItem::find($id);
    if ($data) {
        $data->update($validatedData);

        // Redirect to a success page or do something else
        return redirect(route('customer.show',$id))->with('success',"record updated successfully...!");
    } else {
        // Handle the case where the record with $id is not found
        return redirect()->back()->with('failed','record not updated...!');
    }
}

// for Lien
public function customerLienEdit($id){
    $data = LienInfo::findOrFail($id);
    if ($data) {
        $data->first();
    }
    return view('customer.customer-all-update.lien-edit',compact('data'));
}

public function customerLienUpdate(Request $request, $id)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'item_no' => 'required|string',
            'account' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip' => 'required|string',
            'contact_name' => 'required|string',
            'phone_no' => 'required|string',
            'email' => 'required|email',
        ]);

        // Find the "Lien Information" record based on the $id
        $data = LienInfo::find($id);

        if ($data) {
            // Update the "Lien Information" data
            $data->update($validatedData);

            // Redirect to a success page or do something else
            return redirect(route('customer.show',$data->customer_id))->with('message',"record updated successfully...!");
        } else {
            // Handle the case where the record with $id is not found
            return redirect()->back()->with('message','record not updated...!');
        }
    }

    // for Premium
public function customerPremiumEdit($id){
    $data = PremiumCalculation::findOrFail($id);
    if ($data) {
        $data->first();
    }
    return view('customer.customer-all-update.premium-edit',compact('data'));
}

public function customerPremiumUpdate(Request $request, $id)
{
    // Validate the form data
    $validatedData = $request->validate([
        'base_premium' => 'required|string',
        'crime_prevention_fee' => 'required|numeric',
        'policy_fee' => 'required|numeric',
        'late_fee' => 'required|numeric',
        'reinstatement_fee' => 'required|numeric',
        'installment_fee' => 'required|numeric',
        'credit_card_fee' => 'required|numeric',
        'misc_fee' => 'required|numeric',
        'other_fees' => 'required|numeric',
        'agency_fee' => 'required|numeric',
        'total_premium' => 'required|numeric',
    ]);

    // Find the "Premium Calculation" record based on the $id
    $data = PremiumCalculation::find($id);

    if ($data) {
        // Update the "Premium Calculation" data
        $data->update($validatedData);

        // Redirect to a success page or do something else
        return redirect(route('customer.show',$id))->with('message',"record updated successfully...!");
    } else {
        // Handle the case where the record with $id is not found
        return redirect()->back()->with('message','record not updated...!');
    }
}

}

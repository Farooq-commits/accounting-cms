<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table>
    <thead>
    <tr>

       <!-- customer table -->
        <th>ID</th>
        <th>Customer or Lead</th>
        <th>Email</th>
        <th>Account Name</th>
        <th>EFT</th>
        <th>Customer Type</th>
        <th>Referral Source</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Updated At</th>

        <!-- payment details -->
        <th>Type of Payment</th>
        <th>Carrier Name</th>
        <th>Policy Number</th>
        <th>Due Amount</th>
        <th>Due Date</th>
        <th>Paid Date</th>
        <th>Mode of Payment</th>
        <th>Received By</th>
        <th>New Due Amount</th>
        <th>Total Premium</th>
        <th>Base Premium</th>
        <th>Type</th>
        <th>Amount Paid</th>
        <th>New Due Date</th>

        <!-- address  -->
        <th>Type of Address</th>
        <th>Street Address</th>
        <th>City</th>
        <th>Country</th>
        <th>State</th>
        <th>Zip Code</th>
        <th>Rent or Own</th>

    </tr>
    </thead>
    <tbody>
    @foreach($customers as $customer)
        <tr>
            <!-- customer table -->
            <td>{{ $customer->cus_id }}</td>
            <td>{{ $customer->cus_or_lead }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->account_name }}</td>
            <td>{{ $customer->eft }}</td>
            <td>{{ $customer->cus_type }}</td>
            <td>{{ $customer->referral_src }}</td>
            <td>{{ $customer->status }}</td>
            <td>{{ $customer->created_at }}</td>
            <td>{{ $customer->updated_at }}</td>

        @if($customer->payment_detail)
        <td>{{ $customer->payment_detail->first()->typ_of_pay }}</td>
        <td>{{ $customer->payment_detail->first()->carrier_name }}</td>
        <td>{{ $customer->payment_detail->first()->policy_num }}</td>
        <td>{{ $customer->payment_detail->first()->due_amount }}</td>
        <td>{{ $customer->payment_detail->first()->due_date }}</td>
        <td>{{ $customer->payment_detail->first()->paid_date }}</td>
        <td>{{ $customer->payment_detail->first()->mode_of_pay }}</td>
        <td>{{ $customer->payment_detail->first()->received_by }}</td>
        <td>{{ $customer->payment_detail->first()->new_due_amount }}</td>
        <td>{{ $customer->payment_detail->first()->total_premium }}</td>
        <td>{{ $customer->payment_detail->first()->base_premium }}</td>
        <td>{{ $customer->payment_detail->first()->type }}</td>
        <td>{{ $customer->payment_detail->first()->Amount_Paid }}</td>
        <td>{{ $customer->payment_detail->first()->new_due_date }}</td>
    @else
        <td>No Payment Details</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    @endif
    
    <!-- address -->
    @if($customer->physical_address->isNotEmpty())
        <td>{{ $customer->physical_address->first()->type_of_address }}</td>
        <td>{{ $customer->physical_address->first()->pa_street_address }}</td>
        <td>{{ $customer->physical_address->first()->pa_city }}</td>
        <td>{{ $customer->physical_address->first()->pa_country }}</td>
        <td>{{ $customer->physical_address->first()->pa_state }}</td>
        <td>{{ $customer->physical_address->first()->pa_zip_code }}</td>
        <td>{{ $customer->physical_address->first()->pa_rent_or_own }}</td>
    @else
        <td>No  Addresses</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    @endif


        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Welcome to Our Platform</title>
    <style>
        /* Inline styles for simplicity, consider using CSS classes for larger templates */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f1f1f1;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 200px;
        }

        .message {
            padding: 20px;
            background-color: #ffffff;
        }

        .message p {
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }

        .social-icons {
            margin-top: 10px;
        }

        .social-icons img {
            width: 30px;
            margin: 0 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="https://indus-bpo.com/wp-content/uploads/2024/05/logof.png" alt="Company Logo">
        </div>

        <div class="message">
            <p>Dear {{ $mailData['name'] }},</p>
            <p>Thank you for providing your details to Indus BPO. </p>
            <p>Below are the main details your from submitted with:</p>
        
            <ul>
                <li><strong>TextYear:</strong> {{ $mailData['TextYear'] }}</li>
                <li><strong>Name:</strong> {{ $mailData['name'] }}</li>
                <li><strong>Email:</strong> {{ $mailData['email'] }}</li>
                <li><strong>Phone Number:</strong> {{ $mailData['cell_number'] }}</li>
                <li><strong>CNIC:</strong> {{ $mailData['cnic'] }}</li>
                <li><strong>Total Annual Salary:</strong> {{ $mailData['total_annual_salary'] }}</li>
                <li><strong>Total Salary Tax Withheld:</strong> {{ $mailData['total_salary_tax_withheld'] }}</li>
                <li><strong>Annual Pension (One Source):</strong> {{ $mailData['annual_pension_one_source'] }}</li>
                <li><strong>Pension (Another Source):</strong> {{ $mailData['pension_another_source'] }}</li>
                <li><strong>Pension Tax Withheld:</strong> {{ $mailData['pension_tax_withheld'] }}</li>
                <li><strong>Total Annual Commissions (Life):</strong> {{ $mailData['total_annual_commissions_life'] }}</li>
                <li><strong>Tax Withheld (Life):</strong> {{ $mailData['tax_withheld_life'] }}</li>
                <li><strong>Total Annual Commissions (Non-Life):</strong> {{ $mailData['total_annual_commissions_non_life'] }}</li>
                <li><strong>Tax Withheld (Non-Life):</strong> {{ $mailData['tax_withheld_non_life'] }}</li>
                <li><strong>Total Annual Commissions (Advertising):</strong> {{ $mailData['total_annual_commissions_advertising'] }}</li>
                <li><strong>Tax Withheld (Advertising):</strong> {{ $mailData['tax_withheld_advertising'] }}</li>
                <li><strong>Total Annual Commissions (Other):</strong> {{ $mailData['total_annual_commissions_other'] }}</li>
                <li><strong>Tax Withheld (Other):</strong> {{ $mailData['tax_withheld_other'] }}</li>
                <li><strong>Total Income (Pakistan):</strong> {{ $mailData['total_income_pakistan'] }}</li>
                <li><strong>Total Foreign Income:</strong> {{ $mailData['total_foreign_income'] }}</li>
                <li><strong>Agricultural Rental Income:</strong> {{ $mailData['agricultural_rental_income'] }}</li>
                <li><strong>Tax Withheld (Agricultural Rental):</strong> {{ $mailData['tax_withheld_agricultural_rental'] }}</li>
                <li><strong>Other Rental Income:</strong> {{ $mailData['other_rental_income'] }}</li>
                <li><strong>Tax Withheld (Other Rental):</strong> {{ $mailData['tax_withheld_other_rental'] }}</li>
                <li><strong>Bank Name:</strong> {{ $mailData['bank_name'] }}</li>
                <li><strong>Bank Address:</strong> {{ $mailData['bank_address'] }}</li>
                <li><strong>IBAN:</strong> {{ $mailData['iban'] }}</li>
                <li><strong>Total Amount Profit (Bank):</strong> {{ $mailData['total_amount_profit_bank'] }}</li>
                <li><strong>Tax Withheld (Bank):</strong> {{ $mailData['tax_withheld_bank'] }}</li>
                <li><strong>Another Bank Name:</strong> {{ $mailData['another_bank_name'] }}</li>
                <li><strong>Another Bank Address:</strong> {{ $mailData['another_bank_address'] }}</li>
                <li><strong>Another IBAN:</strong> {{ $mailData['another_iban'] }}</li>
                <li><strong>Total Amount Profit (Another Bank):</strong> {{ $mailData['total_amount_profit_another_bank'] }}</li>
                <li><strong>Tax Withheld (Another Bank):</strong> {{ $mailData['tax_withheld_another_bank'] }}</li>
                <li><strong>Total Amount Dividend:</strong> {{ $mailData['total_amount_dividend'] }}</li>
                <li><strong>Tax Withheld (Dividend):</strong> {{ $mailData['tax_withheld_dividend'] }}</li>
                <li><strong>Type of Asset Sold:</strong> {{ $mailData['type_of_asset_sold'] }}</li>
                <li><strong>Date of Purchase:</strong> {{ $mailData['date_of_purchase'] }}</li>
                <li><strong>Date of Sale:</strong> {{ $mailData['date_of_sale'] }}</li>
                <li><strong>Amount of Profit:</strong> {{ $mailData['amount_of_profit'] }}</li>
                <li><strong>Amount of Loss:</strong> {{ $mailData['amount_of_loss'] }}</li>
                <li><strong>Tax Withheld (Asset Sale):</strong> {{ $mailData['tax_withheld_asset_sale'] }}</li>
                <li><strong>Name of Bond:</strong> {{ $mailData['name_of_bond'] }}</li>
                <li><strong>Total Amount Profit (Bonds):</strong> {{ $mailData['total_amount_profit_bonds'] }}</li>
                <li><strong>Tax Withheld (Bonds):</strong> {{ $mailData['tax_withheld_bonds'] }}</li>
                <li><strong>Beginning Value:</strong> {{ $mailData['beginning_value'] }}</li>
                <li><strong>Beginning Balance:</strong> {{ $mailData['beginning_balance'] }}</li>
                <li><strong>End Balance:</strong> {{ $mailData['end_balance'] }}</li>
                <li><strong>Funds Received Abroad:</strong> {{ $mailData['funds_received_abroad'] }}</li>
                <li><strong>Asset Type:</strong> {{ implode(', ', $mailData['asset_type'] ?? []) }}</li>
                <li><strong>Purchase Date:</strong> {{ implode(', ', $mailData['purchase_date'] ?? []) }}</li>
                <li><strong>Asset Value:</strong> {{ implode(', ', $mailData['asset_value'] ?? []) }}</li>
                {{-- <li><strong>Tax Filer:</strong> {{ $mailData['taxFiler'] }}</li> --}}
                {{-- <li><strong>Know Password :</strong> {{ $mailData['passAsk'] }}</li>
                <li><strong>Type:</strong> {{ $mailData['type'] }}</li>
                <li><strong>Form:</strong> {{ $mailData['form'] }}</li>
                <li><strong>Measurement Unit:</strong> {{ $mailData['measurement_unit'] }}</li>
                <li><strong>Total Area:</strong> {{ $mailData['total_area'] }}</li>
                <li><strong>Unit No:</strong> {{ $mailData['unit_no'] }}</li>
                <li><strong>Complex Street:</strong> {{ $mailData['complex_street'] }}</li>
                <li><strong>Area Locality:</strong> {{ $mailData['area_locality'] }}</li>
                <li><strong>City:</strong> {{ $mailData['city'] }}</li>
                <li><strong>District:</strong> {{ $mailData['district'] }}</li>
                <li><strong>Capacity:</strong> {{ $mailData['capacity'] }}</li>
                <li><strong>Share Percentage:</strong> {{ $mailData['share_percentage'] }}</li> --}}
            </ul>
            <p>
                These numbers are provided by you. Your tax return is being filed with FBR based on these numbers. 
                You indemnify <strong>Indus BPO Private Limited </strong> from any and all liabilities arising due to the authenticity of these numbers. 
                If we have any questions or need additional information we will contact you on the contact information provided.
            </p>
            <p>If you did not submit this form, please contact us at +92 313 294 6419.</p>
        
            <p> <strong> Thank you for choosing Indus BPO Private Limited. </strong> </p>
        </div>

        <div class="footer">
            <p>Follow us on:</p>
            <div class="social-icons">
                <a href="https://www.facebook.com/IndusBPO"><img src="https://i.pinimg.com/736x/42/75/49/427549f6f22470ff93ca714479d180c2.jpg" alt="Facebook"></a>
                <a href="https://www.youtube.com/@indus-bpo-Pakistan"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRy07E1xBxHdzePAzFFa27PkpfIPhf7oFXzxw&s" alt="Youtube"></a>
                <a href="https://www.linkedin.com/company/indus-bpo/"><img src="https://cdn1.iconfinder.com/data/icons/logotypes/32/circle-linkedin-512.png" alt="LinkedIn"></a>
                <a href="https://www.linkedin.com/company/indus-bpo/"><img src="https://images.vexels.com/media/users/3/137380/isolated/lists/1b2ca367caa7eff8b45c09ec09b44c16-instagram-icon-logo.png" alt="Instagram"></a>

            </div>
        </div>
    </div>
</body>

</html>

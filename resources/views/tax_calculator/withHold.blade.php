@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title"> Payroll Withholding Calculator.</h4>
            <p class="card-description">Calculate your tax</p>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Monthly Income</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="MonthlyIncome" id="MonthlyIncome" />
                        </div>
                    </div>
                </div>

                <div class="result mt-3" style="display: none;">
                    <h5>Result:</h5>
                    <p id="yearlyIncome"></p>
                    <p id="taxAmountYearly"></p>
                    <p id="taxAmount"></p>

                </div>
            </div>

        </div>

        <br>
        <div class="col-12 grid-margin">
            <button type="button" id="calculate" class="btn btn-primary mr-2">Calculate</button>
        </div>

        <script>
            document.getElementById('calculate').addEventListener('click', function () {
                var monthlyIncome = parseFloat(document.getElementById('MonthlyIncome').value);
                if (isNaN(monthlyIncome) || monthlyIncome <= 0) {
                    alert('Please enter a valid monthly income.');
                    return;
                }

                var yearlyIncome = monthlyIncome * 12;
                var tax = calculateTax(yearlyIncome);

                document.getElementById('yearlyIncome').innerText = 'Yearly Income: ' + yearlyIncome.toFixed(2);
                document.getElementById('taxAmountYearly').innerText = 'Annual Withholding Tax: ' + tax.toFixed(2);
                var monthlyTax = tax / 12;
                document.getElementById('taxAmount').innerText = 'Monthly Payroll Withholding Tax: ' + monthlyTax.toFixed(2);
                document.querySelector('.result').style.display = 'block';
            });

            function calculateTax(yearlyIncome) {
            var tax = 0;

            if (yearlyIncome > 12000000) {
                tax = (yearlyIncome - 12000000) * 0.35;
                yearlyIncome = 12000000;
            }

            if (yearlyIncome > 6000000) {
                tax += (yearlyIncome - 6000000) * 0.325;
                yearlyIncome = 6000000;
            }

            if (yearlyIncome > 3600000) {
                tax += (yearlyIncome - 3600000) * 0.25;
                yearlyIncome = 3600000;
            }
            if (yearlyIncome > 2400000) {
                tax += (yearlyIncome - 2400000) * 0.20;
                yearlyIncome = 2400000;
            }
            if (yearlyIncome > 1200000) {
                tax += (yearlyIncome - 1200000) * 0.125;
                yearlyIncome = 1200000;
            }
            if (yearlyIncome > 600000) {
                tax += (yearlyIncome - 600000) * 0.025;
                yearlyIncome = 600000;
            }
            return tax;
        }

        </script>

    </div>
</div>

@endsection

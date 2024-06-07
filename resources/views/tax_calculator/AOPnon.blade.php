@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title">Business Person Tax Calculator</h4>
            <p class="card-description">Calculate your tax</p>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Yearly Income</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="MonthlyIncome" id="MonthlyIncome" />
                        </div>
                    </div>
                </div>

                <div class="result mt-3" style="display: none;">
                    <h5>Result:</h5>
                    <p id="yearlyIncome"></p>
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

                var yearlyIncome = monthlyIncome;
                var tax = calculateTax(yearlyIncome);

               // document.getElementById('yearlyIncome').innerText = 'Yearly Income: ' + yearlyIncome.toFixed(2);
                document.getElementById('taxAmount').innerText = 'Tax: ' + tax.toFixed(2);
                document.querySelector('.result').style.display = 'block';
            });

            function calculateTax(yearlyIncome) {
            var tax = 0;

            if (yearlyIncome > 6000000) {
                tax = (yearlyIncome - 6000000) * 0.35 + 1,330,000;
                // yearlyIncome = 6000000;
                return tax;
            }

            if (yearlyIncome > 4000000) {
                tax = (yearlyIncome - 4000000) * 0.325;
                yearlyIncome = 4000000;
            }

            if (yearlyIncome > 3000000) {
                tax += (yearlyIncome - 3000000) * 0.275;
                yearlyIncome = 3000000;
            }

            if (yearlyIncome > 2400000) {
                tax += (yearlyIncome - 2400000) * 0.225;
                yearlyIncome = 2400000;
            }
            if (yearlyIncome > 1200000) {
                tax += (yearlyIncome - 1200000) * 0.175;
                yearlyIncome = 1200000;
            }
            if (yearlyIncome > 800000) {
                tax += (yearlyIncome - 800000) * 0.125;
                yearlyIncome = 800000;
            }
            if (yearlyIncome > 600000) {
                tax += (yearlyIncome - 600000) * 0.05;
                yearlyIncome = 600000;
            }
            return tax;
        }

        </script>

    </div>
</div>

@endsection

@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title">Super Tax Calculator</h4>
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
                    <p id="taxAmount"></p>
                    <p id="yearlyIncome"></p>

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

               document.getElementById('yearlyIncome').innerText = 'Where the income exceeds Rs. 300 million:  a) For persons engaged, whether partly or wholly, in the business of airlines, automobiles, beverages, cement, chemicals, cigarette and tobacco, fertilizer, iron and steel, LNG terminal, oil marketing, oil refining, petroleum and gas exploration and production, pharmaceuticals, sugar and textiles b)In case of banking companies ';
                document.getElementById('taxAmount').innerText = 'Tax: ' + tax.toFixed(2);
                document.querySelector('.result').style.display = 'block';
            });

            function calculateTax(yearlyIncome) {
            var tax = 0;

            if (yearlyIncome < 150000000) {
                tax = 0;
            }
            else if(yearlyIncome > 150000000 && yearlyIncome <= 200000000  ) {
                tax = yearlyIncome * 0.01;
            }
            else if(yearlyIncome > 200000000 && yearlyIncome <= 250000000  ) {
                tax = yearlyIncome * 0.02;
            }
            else if(yearlyIncome > 250000000 && yearlyIncome <= 300000000  ) {
                tax = yearlyIncome * 0.03;
            }
           
            else if(yearlyIncome > 300000000   ) {
                tax = yearlyIncome * 0.10;
            }

           

          
            return tax;
        }

        </script>

    </div>
</div>

@endsection

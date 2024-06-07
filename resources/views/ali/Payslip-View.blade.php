@extends('admin_frontend.master')
@section('content')


<div class="content-wrapper">

  <!-- Body start  -->


     
      

<!-- form start -->
<div class="col-lg-24 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Pay Slip</h4>
            <p class="card-description">Details</p>

            <form action="{{ url('Employee/Freelancer/ContractorInfo')}}" method="POST">
                @csrf
                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                <br>

                <!-- First Card -->

                {{-- <div class="form-group row">
                    <label for="Payslip" class="col-sm-2 col-form-label">Payslip</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="Payslip">
                    </div>
                </div> --}}

                <div class="form-group row">
                    <label for="CompanyName" class="col-sm-2 col-form-label">Company Name</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->Company_Name}}" name="CompanyName">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="CompanyNTN" class="col-sm-2 col-form-label">Company NTN</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->CNIC_NTN}}" name="CompanyNTN">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="CompanyEmail" class="col-sm-2 col-form-label">Company Email</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" value="{{$teamMember->Email}}" name="CompanyEmail">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="CompanyPhone" class="col-sm-2 col-form-label">Company Phone</label>
                    <div class="col-sm-8">
                        <input type="tel" class="form-control" value="{{$teamMember->Cell}}" name="CompanyPhone">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Employee Details</h4>
            <p class="card-description">Employee Information</p>

                <!-- Second Card -->
                <div class="form-group row">
                    <label for="EmployeeName" class="col-sm-2 col-form-label">Employee Name</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->First_Name}}" name="EmployeeName">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeID" class="col-sm-2 col-form-label">Employee ID</label>
                    <div class="col-sm-8">
                        <input type="text" value="{{$teamMember->EmployeeID}}" class="form-control" name="EmployeeID">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeCNIC" class="col-sm-2 col-form-label">Employee CNIC</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->CNIC_NTN}}" name="EmployeeCNIC">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeJobDept" class="col-sm-2 col-form-label">Employee Job Dept</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->EmployeeJobDept}}"  name="EmployeeJobDept">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeePhoneNumber" class="col-sm-2 col-form-label">Employee Phone Number</label>
                    <div class="col-sm-8">
                        <input type="tel" class="form-control" value="{{$teamMember->Cell}}" name="EmployeePhoneNumber">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeEmail" class="col-sm-2 col-form-label">Employee Email</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" value="{{$teamMember->Email}}" name="EmployeeEmail">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeBankName" class="col-sm-2 col-form-label">Employee Bank Name</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->EmployeeBankName}}" name="EmployeeBankName">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeAccount" class="col-sm-2 col-form-label">Employee Account #</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->EmployeeAccount}}" name="EmployeeAccountNumber">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployeeIBAN" class="col-sm-2 col-form-label">Employee IBAN</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->EmployeeIBAN}}" name="EmployeeIBAN">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="EmployedSince" class="col-sm-2 col-form-label">Employed Since</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" value="{{$teamMember->start_date}}" name="EmployedSince">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Salary Details</h4>
            <p class="card-description">Salary Information</p>

            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div style="overflow-x: auto;">
                                    <table class="table" style="min-width: 600px;">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th></th>
                                                {{-- <th></th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><label for="GrossSalary">Payslip #</label></td>
                                                <td><input value="{{ $payRun->Duration }}" type="text" class="form-control" name="PayslipNumber"></td>
                                                {{-- <td>YTD</td> --}}
                                            </tr>

                                            <tr>
                                                <td><label for="Deductions">Gross Salary</label></td>
                                                <td><input type="text" value="{{ $payRun->gross_salary }}" class="form-control" name="GrossSalary"></td>
                                                {{-- <td><input type="text" value="" class="form-control" name="GrossSalaryYTD"></td> --}}
                                            </tr>
                                            <tr>
                                                <td><label for="Deductions">Deductions</label></td>
                                                <td><input type="text" value="{{ $payRun->other_deductions }}" class="form-control" name="Deductions"></td>
                                                {{-- <td><input type="text" value="" class="form-control" name="DeductionsYTD"></td> --}}
                                            </tr>
                                            <tr>
                                                <td><label for="IncomeTax">Tax Withheld</label></td>
                                                <td><input type="text" value="{{ $payRun->income_tax }}" id="MonthlyIncomeTax" class="form-control" name="IncomeTax"></td>
                                                {{-- <td><input type="text" value="" class="form-control" name="IncomeTaxYTD"></td> --}}
                                            </tr>
                                            <tr>
                                                <td><label for="NetPay">Net Pay</label></td>
                                                <td><input type="text" value="{{ $payRun->net_pay_out_w }}" id="NetPay" class="form-control" name="NetPay"></td>
                                                {{-- <td><input type="text" value="" class="form-control" name="NetPayYTD"></td> --}}
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




                  <!-- Submit Button -->
            {{-- <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary btn-sm mr-2">Apply Now</button>
            </div> --}}

        </div>
    </div>
</div>

{{-- <div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
            <h4 class="card-title">Salary Tax Calculator</h4>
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

                var monthlyIncomeTax = tax / 12;
                var netPay = monthlyIncome - monthlyIncomeTax;

                document.getElementById('yearlyIncome').innerText = 'Yearly Income: ' + yearlyIncome.toFixed(2);
                document.getElementById('taxAmount').innerText = 'Tax: ' + tax.toFixed(2);
                document.querySelector('.result').style.display = 'block';

                document.getElementById('MonthlyIncomeTax').value = monthlyIncomeTax.toFixed(2);
                document.getElementById('NetPay').value = netPay.toFixed(2);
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
</div> --}}

                    
                </div>
            </div>
        </div>

       
        
        




            
@endsection



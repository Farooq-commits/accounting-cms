@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title">Sukuk WTH Calculator </h4>
            <p class="card-description">Calculate your tax</p>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Total Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="TotalAmount" id="TotalAmount" />
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Tax Filer </label>
                        <div class="col-sm-9">
                            <select class="form-control" id="tax" name="tax">
                                <option selected value="Select Option">Select Option</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option1" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property1" name="Property1">
                                <option value="25">company</option>
                                <option value="10">Individual or an association of person (Return less than 1 million)</option>
                                <option value="12.5">Individual or an association of person (Return more than 1 million)</option>

                                {{-- <option value="12">Other</option> --}}

                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="option2" >
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Type</label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Property2" name="Property2">
                                <option value="50">company</option>
                                <option value="20">Individual or an association of person (Return less than 1 million)</option>
                                <option value="25">Individual or an association of person (Return more than 1 million)</option>


                            </select>
                        </div>
                    </div>
                </div>

              

                <div class="result mt-3" style="display: none;">
                    <h5>Result:</h5>
                    <p id="taxAmount"></p>
                </div>
            </div>

        </div>

        <br>
        <div class="col-12 grid-margin">
            <button type="button" id="calculate" class="btn btn-primary mr-2">Calculate</button>
        </div>



    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
        $(document).ready(function() {
            $('#calculate').click(function() {
                var totalAmount = parseFloat($('#TotalAmount').val());
                var taxFilerStatus = $('#tax').val();
                var commissionPercentage = 0;

                if (taxFilerStatus === 'Yes') {
                    commissionPercentage = parseFloat($('#Property1').val());
                } else if (taxFilerStatus === 'No') {
                    commissionPercentage = parseFloat($('#Property2').val());
                }


                if (!isNaN(totalAmount) && !isNaN(commissionPercentage)) {
                    var commissionAmount = (totalAmount * commissionPercentage) / 100;
                    var taxAmount = commissionAmount * 0; // Assuming 10% tax, change this value if needed
                    var totalTaxableAmount = commissionAmount + taxAmount;

                    $('#taxAmount').text('Tax: ' + totalTaxableAmount.toFixed(2));
                    $('.result').show();
                } else {
                    alert('Please enter valid numbers.');
                }
            });
        });
</script>

<script>
    $(document).ready(function(){
        // Hide the option groups initially
        $('#option1, #option2').hide();
        
        // Listen for changes on the Tax Filer select element
        $('#tax').change(function(){
            var selectedValue = $(this).val();
            if(selectedValue === 'Yes') {
                $('#option1').show();
                $('#option2').hide();
            } else {
                $('#option1').hide();
                $('#option2').show();
            }
        });
    });
</script>


@endsection

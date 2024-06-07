@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <h4 class="card-title">Capital Gains WHT Calculators </h4>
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
                        <label class="col-sm-3 col-form-label">Capital Gains </label>
                        <div class="col-sm-9">
                            <select class="form-control" id="Commission" name="Commission">
                                <option value="0">Capital Gains on Immovable Property u/s 37(1A) | FBR Code : 64220050</option>
                                <option value="0">Capital Gains on Immovable Property u/s 37(3A) where holding period does not exceed 1 year | FBR Code : 64220058</option>
                                <option value="0">Capital Gains on Immovable Property u/s 37(3A) where holding period exceed 1 year but does not exceed 2 years | FBR Code : 64220059</option>
                                <option value="0">Capital Gains on Immovable Property u/s 37(3A) where holding period exceed 2 years but does not exceed 3 years | FBR Code : 64330058 </option>
                                <option value="0">Capital Gains on Immovable Property u/s 37(3A) where holding period exceed 3 years but does not exceed 4 years | FBR Code : 64330059</option>
                                <option value="0">Capital Gains on Immovable Property u/s 37(3A) where holding period exceeds 4 years | FBR Code : 64220060</option>
                                <option value="0">Capital Gains on Securities u/s 37A @0% | FBR Code : 64220151</option>
                                <option value="5">Capital Gains on Securities u/s 37A @5% (PMEX/Cash Settled Securities) | FBR Code : 64220153</option>
                                <option value="7.5">Capital Gains on Securities u/s 37A @7.5% | FBR Code : 64220157</option>
                                <option value="10">Capital Gains on Securities u/s 37A @10% | FBR Code : 64220158</option>
                                <option value="12.5">Capital Gains on Securities u/s 37A @12.5% | FBR Code : 64220155</option>
                                <option value="15">Capital Gains on Securities u/s 37A @15% | FBR Code : 64220156</option>
                            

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
                var commissionPercentage = parseFloat($('#Commission').val());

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


@endsection

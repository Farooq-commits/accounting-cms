@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">GROUP HEALTH INSURANCE FORMAT</h4>
             <p class="card-description">Client Name : </p>




<div class="row">

    <div class="col-md-12 mt-4" class="table-responsive" style="overflow-x: auto;">
        <table class="table" id="group-insurance-table">
            <thead>
                <tr>
                    <th>S. #</th>
                    <th>Name</th>
                    <th>Father's Name/ Husband's Name</th>
                    <th>CNIC #</th>
                    <th>Date of Birth</th>
                    <th>Spouse</th>
                    <th>Employees</th>
                    <th>Kids</th>
                    <th>Total Head Count</th>
                    <th>DOB or Ages</th>
                    <th>Kids under 18</th>
                    <th>Kids Ages</th>
                    <th>Category / Limit</th>
                    <th>Maternity (Y/N)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><input type="text" class="form-control" name="name_1"></td>
                    <td><input type="text" class="form-control" name="father_husband_name_1"></td>
                    <td><input type="text" class="form-control" name="cnic_1"></td>
                    <td><input type="text" class="form-control" name="dob_1"></td>
                    <td><input type="text" class="form-control" name="spouse_1"></td>
                    <td><input type="text" class="form-control" name="employees_1"></td>
                    <td><input type="text" class="form-control" name="kids_1"></td>
                    <td><input type="text" class="form-control" name="total_head_count_1" readonly></td>
                    <td><input type="text" class="form-control" name="dob_ages_1"></td>
                    <td><input type="text" class="form-control" name="kids_under_18_1"></td>
                    <td><input type="text" class="form-control" name="kids_ages_1"></td>
                    <td><input type="text" class="form-control" name="category_limit_1"></td>
                    <td><input type="text" class="form-control" name="maternity_1"></td>
                </tr>
            </tbody>
        </table>
        <button type="button" style="margin-top: 10px; margin-bottom: 10px;" class="btn btn-primary" onclick="addRow()">Add Row</button>
    </div>
    <textarea class="form-control mt-4" rows="4" id="summary" placeholder="Group Health Insurance Summary"></textarea>
    
    
    <button style="margin-top: 10px;" type="button" class="btn btn-primary" >Submit</button>
    

    

       
      

</div>



{{-- row div end --}}



</form>
</div>
</div>

<script>
   function addRow() {
    var table = document.getElementById("group-insurance-table").getElementsByTagName('tbody')[0];
    var rowCount = table.rows.length;
    var row = table.insertRow(rowCount);
    row.innerHTML = '<td>' + rowCount + '</td>' +
                    '<td><input type="text" class="form-control" name="name_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="father_husband_name_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="cnic_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="dob_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="spouse_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="employees_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="kids_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="total_head_count_' + rowCount + '" readonly></td>' +
                    '<td><input type="text" class="form-control" name="dob_ages_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="kids_under_18_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="kids_ages_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="category_limit_' + rowCount + '"></td>' +
                    '<td><input type="text" class="form-control" name="maternity_' + rowCount + '"></td>';

    updateTotalHeadCount();
}

function updateTotalHeadCount() {
    var totalHeadCount = 0;
    var table = document.getElementById("group-insurance-table").getElementsByTagName('tbody')[0];
    for (var i = 0; i < table.rows.length; i++) {
        totalHeadCount += parseInt(table.rows[i].querySelector('[name^="employees_"]').value) || 0;
        totalHeadCount += parseInt(table.rows[i].querySelector('[name^="kids_"]').value) || 0;
    }
    document.getElementById("summary").value = "Total Head Count: " + totalHeadCount;
}

document.addEventListener('input', function(event) {
    if (event.target.matches('[name^="employees_"]') || event.target.matches('[name^="kids_"]')) {
        updateTotalHeadCount();
    }
});


</script>

@endsection

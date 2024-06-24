@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Bio Data Proposal form</h4>
             {{-- <p class="card-description">Business </p> --}}




<div class="row">



    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">CNIC NO</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="cnic_no">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Father Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="father_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Mother Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="mother_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date of Birth</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="date_of_birth">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Place of Birth</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="place_of_birth">
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Address</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="address">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Nature of Work</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="nature_of_work">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Office Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="office_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Office Address</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="office_address">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Name of Nominee</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="nominee_name">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">CNIC #</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="nominee_cnic">
            </div>
        </div>

    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Relation</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="relation_1">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Age</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="age_1">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Guardian Name</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="guardian_name_1">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">CNIC #</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="cnic_1">
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        {{-- <div class="form-group row">
            <label class="col-sm-6 col-form-label">Relation</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="relation_2">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Age</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="age_2">
            </div>
        </div> --}}
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Monthly Income</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="monthly_income_2">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">How Long Have You Know</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="how_long_known_2">
            </div>
        </div>
    </div>
    


    <div class="col-md-12">
        <h4>MEASUREMENT:</h4>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Height (FT.) </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="height_ft">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Weight</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="weight">
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Chest Insp.</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="chest_insp">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Chest Exp.</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="chest_exp">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Abdomen</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="abdomen">
            </div>
        </div>
    </div>
    


    <div class="col-md-12">
        <h4>FEMALE SECTION:</h4>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date of Last Delivery</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="date_last_delivery">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Date of L.M.P</label>
            <div class="col-sm-6">
                <input type="date" class="form-control" name="date_lmp">
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Qualification</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="qualification">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Any Other Operation</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="any_other_operation">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Defective Eyesight, Loss of Limbs etc</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="defective_eyesight">
            </div>
        </div>
    </div>
    
    <div class="col-md-12">
        <h4>Table:</h4>
    </div>
    

<div class="table-responsive" style="overflow-x: auto;">
    <table class="table">
        <thead>
            <tr>
                <th></th>
                <th colspan="2" style="text-align: center;">Living</th>
                <th colspan="3" style="text-align: center;">Death</th>
            </tr>
            <tr>
                <th style="text-align: center;">Family History</th>
                <th style="text-align: center;">Ages</th>
                <th style="text-align: center;">State of Health</th>
                <th style="text-align: center;">Year of Death</th>
                <th style="text-align: center;">Age of Death</th>
                <th style="text-align: center;">Cause of Death</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">Father</td>
                <td><input type="text" class="form-control" name="father_age"></td>
                <td><input type="text" class="form-control" name="father_health"></td>
                <td><input type="text" class="form-control" name="father_year_of_death"></td>
                <td><input type="text" class="form-control" name="father_age_of_death"></td>
                <td><input type="text" class="form-control" name="father_cause_of_death"></td>
            </tr>
            <tr>
                <td style="text-align: center;">Mother</td>
                <td><input type="text" class="form-control" name="mother_age"></td>
                <td><input type="text" class="form-control" name="mother_health"></td>
                <td><input type="text" class="form-control" name="mother_year_of_death"></td>
                <td><input type="text" class="form-control" name="mother_age_of_death"></td>
                <td><input type="text" class="form-control" name="mother_cause_of_death"></td>
            </tr>
            <tr>
                <td style="text-align: center;">No. of Brother</td>
                <td><input type="text" class="form-control" name="num_brothers"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
            </tr>
            <tr>
                <td style="text-align: center;">No. of Sister</td>
                <td><input type="text" class="form-control" name="num_sisters"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
            </tr>
            <tr>
                <td style="text-align: center;">Wife/Husband</td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_health"></td>
                <td><input type="text" class="form-control" name="spouse_year_of_death"></td>
                <td><input type="text" class="form-control" name="spouse_age_of_death"></td>
                <td><input type="text" class="form-control" name="spouse_cause_of_death"></td>
            </tr>
            <tr>
                <td style="text-align: center;">No. of sons</td>
                <td><input type="text" class="form-control" name="num_sons"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
            </tr>
            <tr>
                <td style="text-align: center;">No. of Daughters</td>
                <td><input type="text" class="form-control" name="num_daughters"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
                <td><input type="text" class="form-control" name="spouse_age"></td>
            </tr>
        </tbody>
    </table>
</div>


 

    

    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Sum Assured</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="sum_assured">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Premium</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="premium">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Term/Table</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="term_table">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Proposal </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="proposal_cash_cheque">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">(Cash)(Cheque) </label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="proposal_cash_cheque">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Balance</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="balance">
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mt-4">
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Mode</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="mode">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">FIB</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="fib">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">AIB</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="aib">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Telephone No</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="telephone_no">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-6 col-form-label">Signature</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" name="signature">
            </div>
        </div>
    </div>
    

    

       
      

</div>



{{-- row div end --}}



</form>
</div>
</div>

@endsection

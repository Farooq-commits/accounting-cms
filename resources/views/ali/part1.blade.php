@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Auto Part 1</h4>
             <p class="card-description">Principal Name Insured</p>


<div class="row">


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">First Name </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Middle Intial </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Last Name</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Suffix</label>
            <div class="col-sm-9">
                <select class="form-control" required name="gender">
                    <option value="Male">Jr</option>
                    <option value="Female">Sr</option>
                    <option value="Other">I</option>
                    <option value="Other">II</option>
                    <option value="Other">III</option>
                    <option value="Other">IV</option>

                </select>
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Date of Birth</label>
            <div class="col-sm-9">
                <input type="date" class="form-control" name="dob" required />
            </div>
        </div>
    </div>


    {{-- Contact Info --}}
    <br><br>
    <p class="card-description">Contact Information</p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Customer Email
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Phone Number
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <br><br>
    <p class="card-description">Address</p>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Address
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">City
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Sate 
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Zip Code
            </label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="first_name" required />
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is this your Primary residence?
            </label>
            <div class="col-sm-9">
                <select class="form-control" required name="gender">
                    <option value="Male">Yes</option>
                    <option value="Female">No</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Is this your Primary residence?
            </label>
            <div class="col-sm-9">
                <select class="form-control" required name="gender">
                    <option value="Male">Yes</option>
                    <option value="Female">No</option>
                </select>
            </div>
        </div>
    </div>

    

</div>
{{-- row div end --}}



</form>
</div>
</div>

@endsection

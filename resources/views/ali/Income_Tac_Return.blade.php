@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->

      <!-- header -->

     
      

<!-- form start -->
<div class="col-lg-24 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Income Tax Return</h4>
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
                <div class="form-group row">
                    <label for="Payslip" class="col-sm-2 col-form-label">Emloyee Name</label>
                    <div class="col-sm-8">
                        <input type="text" value="{{$teamMember->First_Name}}" class="form-control" name="Payslip">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="CompanyName" class="col-sm-2 col-form-label">Employee CNIC</label>
                    <div class="col-sm-8">
                        <input type="text" value="{{$teamMember->CNIC_NTN}}" class="form-control"  name="CompanyName">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="CompanyNTN" class="col-sm-2 col-form-label">Salary With Holding Tax</label>
                    <div class="col-sm-8">
                        <input type="text" value="{{$teamMember->TotalOvetime}}" class="form-control"  name="CompanyNTN">
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

                    
                    </form>
                    

                    
                </div>
            </div>
        </div>

    
        
        




            
@endsection



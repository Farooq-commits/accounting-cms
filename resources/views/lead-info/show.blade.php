@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">


    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Lead Info </h4>
         <p class="card-description">Lead Details</p>

          <br>

        
          <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="affiliate" class="font-weight-bold">Affiliate</label>
                    <p>{{ $lead->affiliate }}</p>
                </div>
                <div class="form-group">
                    <label for="cnic" class="font-weight-bold">CNIC</label>
                    <p>{{ $lead->cnic }}</p>
                </div>
                <div class="form-group">
                    <label for="ntn" class="font-weight-bold">NTN</label>
                    <p>{{ $lead->ntn }}</p>
                </div>
                <div class="form-group">
                    <label for="phone" class="font-weight-bold">Phone</label>
                    <p>{{ $lead->phone }}</p>
                </div>
                <div class="form-group">
                    <label for="email" class="font-weight-bold">Email</label>
                    <p>{{ $lead->email }}</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="contact_name" class="font-weight-bold">Contact Name</label>
                    <p>{{ $lead->contact_name }}</p>
                </div>
                <div class="form-group">
                    <label for="iris_username" class="font-weight-bold">IRIS Username</label>
                    <p>{{ $lead->iris_username }}</p>
                </div>
                <div class="form-group">
                    <label for="iris_password" class="font-weight-bold">IRIS Password</label>
                    <p>{{ $lead->iris_password }}</p>
                </div>
                <div class="form-group">
                    <label for="pta_username" class="font-weight-bold">PTA Username</label>
                    <p>{{ $lead->pta_username }}</p>
                </div>
                <div class="form-group">
                    <label for="pta_password" class="font-weight-bold">PTA Password</label>
                    <p>{{ $lead->pta_password }}</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="business_name" class="font-weight-bold">Business Name</label>
                    <p>{{ $lead->business_name }}</p>
                </div>
                <div class="form-group">
                    <label for="business_phone" class="font-weight-bold">Business Phone</label>
                    <p>{{ $lead->business_phone }}</p>
                </div>
                <div class="form-group">
                    <label for="work_type" class="font-weight-bold">Work Type</label>
                    <p>{{ $lead->work_type }}</p>
                </div>
                <div class="form-group">
                    <label for="secp_username" class="font-weight-bold">SECP Username</label>
                    <p>{{ $lead->secp_username }}</p>
                </div>
                <div class="form-group">
                    <label for="secp_password" class="font-weight-bold">SECP Password</label>
                    <p>{{ $lead->secp_password }}</p>
                </div>
            </div>
        </div>
    
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="pseb_username" class="font-weight-bold">PSEB Username</label>
                    <p>{{ $lead->pseb_username }}</p>
                </div>
                <div class="form-group">
                    <label for="pseb_password" class="font-weight-bold">PSEB Password</label>
                    <p>{{ $lead->pseb_password }}</p>
                </div>
                <div class="form-group">
                    <label for="lead_date" class="font-weight-bold">Lead Date</label>
                    <p>{{ $lead->lead_date }}</p>
                </div>
                <div class="form-group">
                    <label for="lead_source" class="font-weight-bold">Lead Source</label>
                    <p>{{ $lead->lead_source }}</p>
                </div>
                <div class="form-group">
                    <label for="follow_up_datetime" class="font-weight-bold">Follow-up DateTime</label>
                    <p>{{ $lead->follow_up_datetime }}</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="follow_up_type" class="font-weight-bold">Follow-up Type</label>
                    <p>{{ $lead->follow_up_type }}</p>
                </div>
                <div class="form-group">
                    <label for="retainer_payment" class="font-weight-bold">Retainer Payment</label>
                    <p>{{ $lead->retainer_payment }}</p>
                </div>
                <div class="form-group">
                    <label for="payment_date" class="font-weight-bold">Payment Date</label>
                    <p>{{ $lead->payment_date }}</p>
                </div>
                <div class="form-group">
                    <label for="invoice_date" class="font-weight-bold">Invoice Date</label>
                    <p>{{ $lead->invoice_date }}</p>
                </div>
                <div class="form-group">
                    <label for="balance_due" class="font-weight-bold">Balance Due</label>
                    <p>{{ $lead->balance_due }}</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label for="balance_due_date" class="font-weight-bold">Balance Due Date</label>
                    <p>{{ $lead->balance_due_date }}</p>
                </div>
            </div>
        </div>
          
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}


</div></div>

<div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Services </h4>
         <p class="card-description"></p>

         <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="card-title">Name</th>
                        <th class="card-title">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lead->services as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->amount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


 </div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

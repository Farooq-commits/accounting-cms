@extends('admin_frontend.master')
@section('content')

<style>
    .box-card {
        border: 1px solid #ddd; /* Add border */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Add shadow */
        margin-bottom: 20px; /* Adjust margin */
    }

    .box-card:hover {
        /* background-color: #f8f9fa;  */
        /* Change background color on hover */
    }
</style>

<br>
<div class="content-wrapper">
    <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">

            <div class="row">
                <!-- Box Div 1: Vehicle -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Vehicle</h5>
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle" type="button" id="vehicleDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Select Type
                                </button>
                                <div class="dropdown-menu" aria-labelledby="vehicleDropdown">
                                    <a class="dropdown-item" href="#">Boat</a>
                                    <a class="dropdown-item" href="#">Commercial</a>
                                    <a class="dropdown-item" href="#">Individual</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Box Div 2: Property -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Property</h5>
                            <!-- Add content specific to Property quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 3: Business -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Business</h5>
                            <!-- Add content specific to Business quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 4: Life Insurance -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Life Insurance</h5>
                            <!-- Add content specific to Life Insurance quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 5: Medicare -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Medicare</h5>
                            <!-- Add content specific to Medicare quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 6: Obama Care -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Obama Care</h5>
                            <!-- Add content specific to Obama Care quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 7: Tax -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Tax</h5>
                            <!-- Add content specific to Tax quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 8: Payroll -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Payroll</h5>
                            <!-- Add content specific to Payroll quote here -->
                        </div>
                    </div>
                </div>

                <!-- Box Div 9: Accounting -->
                <div class="col-md-4 mb-4">
                    <div class="card box-card">
                        <div class="card-body">
                            <h5 class="card-title">Accounting</h5>
                            <!-- Add content specific to Accounting quote here -->
                        </div>
                    </div>
                </div>
                
        </div>

</div></div></div>

@endsection
{{-- <script src="https://cdn.botpress.cloud/webchat/v1/inject.js"></script>
<script src="https://mediafiles.botpress.cloud/bc5b5872-6c0f-40e2-8fe0-5be014f23277/webchat/config.js" defer></script> --}}
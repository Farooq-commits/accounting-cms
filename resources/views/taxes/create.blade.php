@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('taxes')}}" method="POST" enctype="multipart/form-data">
  @csrf

                    <!-- ==========  taxes start =============== -->
            <div class="card my-2" id="cloneILPContainer">
            <div class="card-body">

                    <h4 class="card-title">Add New Tax</h4>
                    <p class="card-description"></p>
                    <!-- row -->
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Name</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="name" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Amount</label>
                                <div class="col-sm-9">
                                    <input type="number" class="form-control" name="amount" />
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- row end -->

                    <div class="col-12 grid-margin">
                        <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
                     
                     </div>

                    </div> {{-- card body --}}
            </div> {{-- card close --}}






</form>
</div>

@endsection

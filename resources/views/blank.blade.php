@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
{{-- <form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf --}}

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">DashBoard </h4>
         <p class="card-description"></p>


         {{-- due task card --}}
    <div class="row ">
     
              <h4 class="card-title">Task Over Due</h4>
              <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                      
                      <th> Client Name </th>
                      <th> Email </th>
                      <th> ToDo  </th>
                      <th> Reminder </th>
                      <th> Action </th>
                     
                    </tr>
                  </thead>
                  <tbody>


              
                  </tbody>
                </table>
              </div>
            </div>
         
  
  {{-- due task card end  --}}
   
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}



</div></div>

{{-- </form> --}}




<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

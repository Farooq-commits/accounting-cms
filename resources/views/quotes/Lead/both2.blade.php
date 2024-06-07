@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
<form action="{{ url('Lead/family/2')}}" method="Post" enctype="multipart/form-data">
@csrf

    <!-- ========== INSURED start =============== -->
    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title"> PART 2</h4>
         {{-- <p class="card-description">PART 2</p> --}}
         <p class="card-description">Personal Vehicle  INFORMATION</p>
         
         {{-- personal vechile --}}

         <div class="row">
            
            <div class="col-md-6">
                <div class="form-group">

                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="PersonalVehicle"> Personal Vehicle (s) </label>
                  </div>

                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="PersonalProperty"> Personal Property </label>
                  </div>
                 
                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="IndividualFamily"> Individual and Family Life </label>
                  </div>
                  
                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="IndividualTax"> Individual Income tax Return </label>
                  </div>
                  
                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="ACA"> ACA (Obama Care) </label>
                  </div>
                  
                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="medicare"> Medicare </label>
                  </div>
                  
                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="EstatePlanning"> Estate planning </label>
                  </div>
                  
                  <div class="form-check">
                    <label class="form-check-label">
                      <input type="checkbox" class="form-check-input" name="ReTIRementPlanning"> Retirement planning </label>
                  </div>
                  
                

                </div>
              </div>
         </div>

         {{-- personal vehicle end --}}


      <br>
       <p class="card-description">Commericial Vehicle  INFORMATION</p>


             {{-- commercial info --}}
             <div class="row">
            
                <div class="col-md-6">
                    <div class="form-group">
    
                        <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="commercialVehicle"> Commercial Vehicle(s) </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="commercialProperty"> Commercial Property </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="otherBusinessInsurance"> Other Business Insurance </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="suretyBonds"> Surety Bonds </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="bookkeeping"> Bookkeeping </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="payroll"> Payroll </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="employeeBenefits"> Employee Benefits </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="businessTaxReturn"> Business Tax Return </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="businessIncorporatingServices"> Business Incorporating Services </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="seoOptimizedWebsites"> SEO Optimized Websites </label>
                          </div>
                          
                          <div class="form-check">
                            <label class="form-check-label">
                              <label for="seo">SEO</label>
                              <input type="checkbox" class="form-check-input" name="seo" id="seo"> </label>
                          </div>
                          
                
                
            </div></div></div>
    
             {{-- commercial info end --}}
    



<br>
<div class="col-12 grid-margin">
   <button type="submit" class="btn btn-primary mr-2" >Next Step </button> 

</div>

</form>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

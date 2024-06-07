@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('Vehicle/quotes/2')}}" method="Get" enctype="multipart/form-data">
    @csrf
    
        <!-- ========== INSURED start =============== -->
        <div class="card my-2" id="cloneILPContainer">
        <div class="card-body">
    
            <h4 class="card-title">Auto Part 2</h4>
             <p class="card-description">Auto</p>




<div class="row">

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bodily Injury & Property Damage:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="bodily_injury_property_damage">
                    <option value="30/60/25">30/60/25</option>
                    <option value="50/100/25">50/100/25</option>
                    <option value="50/100/50">50/100/50</option>
                    <option value="100/300/25">100/300/25</option>
                    <option value="100/300/50">100/300/50</option>
                    <option value="100/300/100">100/300/100</option>
                    <option value="250/500/25">250/500/25</option>
                    <option value="250/500/50">250/500/50</option>
                    <option value="250/500/100">250/500/100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Motorist Bodily Injury:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="uninsured_underinsured_bodily_injury">
                    <option value="None">None</option>
                    <option value="30/60">30/60</option>
                    <option value="50/100">50/100</option>
                    <option value="100/300">100/300</option>
                    <option value="250/500">250/500</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Property Damage:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="uninsured_underinsured_property_damage">
                    <option value="None">None</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Medical Payment:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="medical_payment">
                    <option value="None">None</option>
                    <option value="500 per person">500 per person</option>
                    <option value="1,000 per person">1,000 per person</option>
                    <option value="2,000 per person">2,000 per person</option>
                    <option value="5,000 per person">5,000 per person</option>
                    <option value="10,000 per person">10,000 per person</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Personal Injury Protection:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="personal_injury_protection">
                    <option value="None">None</option>
                    <option value="2,500">2,500</option>
                    <option value="5,000">5,000</option>
                    <option value="10,000">10,000</option>
                </select>
            </div>
        </div>
    </div>
    

    <h4 class="card-title">Motorcycle Part 2</h4>
    <p class="card-description">Motorcycle</p>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bodily Injury & Property Damage:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="bodily_injury_property_damage">
                    <option value="30/60/25">30/60/25</option>
                    <option value="50/100/25">50/100/25</option>
                    <option value="50/100/50">50/100/50</option>
                    <option value="100/300/25">100/300/25</option>
                    <option value="100/300/50">100/300/50</option>
                    <option value="100/300/100">100/300/100</option>
                    <option value="250/500/25">250/500/25</option>
                    <option value="250/500/50">250/500/50</option>
                    <option value="250/500/100">250/500/100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Motorist Bodily Injury:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="uninsured_underinsured_bodily_injury">
                    <option value="None">None</option>
                    <option value="30/60">30/60</option>
                    <option value="50/100">50/100</option>
                    <option value="100/300">100/300</option>
                    <option value="250/500">250/500</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Property Damage:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="uninsured_underinsured_property_damage">
                    <option value="None">None</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Medical Payment:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="medical_payment">
                    <option value="None">None</option>
                    <option value="500 per person">500 per person</option>
                    <option value="1,000 per person">1,000 per person</option>
                    <option value="2,000 per person">2,000 per person</option>
                    <option value="5,000 per person">5,000 per person</option>
                    <option value="10,000 per person">10,000 per person</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Personal Injury Protection:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="personal_injury_protection">
                    <option value="None">None</option>
                    <option value="2,500">2,500</option>
                    <option value="5,000">5,000</option>
                    <option value="10,000">10,000</option>
                </select>
            </div>
        </div>
    </div>
    

    <h4 class="card-title">Boat Part 2</h4>
    <p class="card-description">Boat</p>


    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bodily Injury & Property Damage:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="bodily_injury_property_damage">
                    <option value="30/60/25">30/60/25</option>
                    <option value="50/100/25">50/100/25</option>
                    <option value="50/100/50">50/100/50</option>
                    <option value="100/300/25">100/300/25</option>
                    <option value="100/300/50">100/300/50</option>
                    <option value="100/300/100">100/300/100</option>
                    <option value="250/500/25">250/500/25</option>
                    <option value="250/500/50">250/500/50</option>
                    <option value="250/500/100">250/500/100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fishing Equipment:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="fishing_equipment" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Personal Effects:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="personal_effects">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bodily Injury & Personal Effects:</label>
            <div class="col-sm-9">
                <input type="text" class="form-control" name="bodily_injury_personal_effects" required />
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Medical Payment:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="medical_payment">
                    <option value="None">None</option>
                    <option value="500 per person">500 per person</option>
                    <option value="1,000 per person">1,000 per person</option>
                    <option value="2,000 per person">2,000 per person</option>
                    <option value="5,000 per person">5,000 per person</option>
                    <option value="10,000 per person">10,000 per person</option>
                </select>
            </div>
        </div>
    </div>
    

    <h4 class="card-title">Motor Home Part 2</h4>
    <p class="card-description">Motor Home</p>
    
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Bodily Injury & Property Damage:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="bodily_injury_property_damage">
                    <option value="30/60/25">30/60/25</option>
                    <option value="50/100/25">50/100/25</option>
                    <option value="50/100/50">50/100/50</option>
                    <option value="100/300/25">100/300/25</option>
                    <option value="100/300/50">100/300/50</option>
                    <option value="100/300/100">100/300/100</option>
                    <option value="250/500/25">250/500/25</option>
                    <option value="250/500/50">250/500/50</option>
                    <option value="250/500/100">250/500/100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Motorist Bodily Injury:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="uninsured_underinsured_bodily_injury">
                    <option value="None">None</option>
                    <option value="30/60">30/60</option>
                    <option value="50/100">50/100</option>
                    <option value="100/300">100/300</option>
                    <option value="250/500">250/500</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Uninsured/Underinsured Property Damage:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="uninsured_underinsured_property_damage">
                    <option value="None">None</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="100 CSL">100 CSL</option>
                    <option value="200 CSL">200 CSL</option>
                    <option value="500 CSL">500 CSL</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Physical Damage:</label>
            <div class="col-sm-9">
                <select class="form-control" required name="physical_damage">
                    <option value="None">None</option>
                    <option value="Liability Only">Liability Only</option>
                    <option value="Actual Cash Value">Actual Cash Value</option>
                    <option value="Agreed Value">Agreed Value</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Medical Payment:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="medical_payment">
                    <option value="None">None</option>
                    <option value="500 per person">500 per person</option>
                    <option value="1,000 per person">1,000 per person</option>
                    <option value="2,000 per person">2,000 per person</option>
                    <option value="5,000 per person">5,000 per person</option>
                    <option value="10,000 per person">10,000 per person</option>
                </select>
            </div>
        </div>
    </div>
    

    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">Personal Injury Protection:*</label>
            <div class="col-sm-9">
                <select class="form-control" required name="personal_injury_protection">
                    <option value="None">None</option>
                    <option value="2,500">2,500</option>
                    <option value="5,000">5,000</option>
                    <option value="10,000">10,000</option>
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

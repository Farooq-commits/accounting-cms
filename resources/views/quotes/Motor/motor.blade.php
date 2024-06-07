
 
        <h3>Motor Additional Question</h3> <br>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="registeredForOnRoadUse" class="col-sm-3 col-form-label formbold-form-label">Is this vehicle registered for on road use?</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="registeredForOnRoadUse" id="registeredForOnRoadUse">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="ccSize" class="col-sm-3 col-form-label formbold-form-label">CC Size</label>
                    <div class="col-sm-9">
                        <input type="text" name="ccSize" id="ccSize" class="form-control formbold-form-input">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="offRoadUse" class="col-sm-3 col-form-label formbold-form-label">Off Road Use</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="offRoadUse" id="offRoadUse">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="modifiedFeatures" class="col-sm-3 col-form-label formbold-form-label">Modified frame, turbo or nitrous kit, snorkel, lift kit</label>
                    <div class="col-sm-9">
                        <input type="text" name="modifiedFeatures" id="modifiedFeatures" class="form-control formbold-form-input">
                    </div>
                </div>
            </div>


        </div>
        
      
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="antiLockBrakes" class="col-sm-3 col-form-label formbold-form-label">Anti-lock Brakes</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="antiLockBrakes" id="antiLockBrakes">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
        
            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="isTrike" class="col-sm-3 col-form-label formbold-form-label">Is this vehicle a trike?</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="isTrike" id="isTrike">
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="motorcycleType" class="col-sm-3 col-form-label formbold-form-label">Motorcycle Types</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="motorcycleType" id="motorcycleType">
                            <option value="Motorcycle/Trike">Motorcycle/Trike</option>
                            <option value="ATV">ATV</option>
                            <option value="DirtBike">Dirt Bike</option>
                            <option value="Moped/Scooter">Moped/Scooter</option>
                            <option value="GolfCart">Golf Cart</option>
                            <option value="AutoCycle">Auto Cycle</option>
                            <option value="CompactTractor">Compact Tractor</option>
                            <option value="Segway">Segway</option>
                            <option value="EBike">E-Bike</option>
                        </select>
                    </div>
                </div>
            </div>
        
            <div class="col-md-6">
                <div class="form-group row formbold-mb-3">
                    <label for="primaryUse" class="col-sm-3 col-form-label formbold-form-label">Primary Use?</label>
                    <div class="col-sm-9">
                        <select class="form-control formbold-form-input" name="primaryUse" id="primaryUse">
                            <option value="Pleasure">Pleasure</option>
                            <option value="Commute">Commute</option>
                            <option value="Other">Other</option>
                            <option value="OffRoad">Off Road</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>
        
        
        
        
        <div id="offRoadDetails" style="display: none;">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row formbold-mb-3">
                        <label for="offRoadUse" class="col-sm-3 col-form-label formbold-form-label">Off Road Use</label>
                        <div class="col-sm-9">
                            <select class="form-control formbold-form-input" name="offRoadUse" id="offRoadUse">
                                <option value="TrailRiding">Trail Riding</option>
                                <option value="Hunting">Hunting</option>
                                <option value="Camping">Camping</option>
                                <option value="Fishing">Fishing</option>
                                <option value="OtherRecreation">Other Recreation</option>
                                <option value="Household/HobbyFarming">Household/Hobby Farming</option>
                                <option value="OtherOffRoad">Other</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            

        </div>
        
        {{-- golf qus --}}
        <div id="golfCartDetails" style="display: none;">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row formbold-mb-3">
                        <label for="maxSpeed" class="col-sm-3 col-form-label formbold-form-label">Max Speed</label>
                        <div class="col-sm-9">
                            <select class="form-control formbold-form-input" name="maxSpeed" id="maxSpeed">
                                <option value="Greater20MPH">>20 MPH</option>
                                <option value="LessThan20MPH"><20 MPH</option>
                            </select>
                        </div>
                    </div>
                </div>
            
                <div class="col-md-6">
                    <div class="form-group row formbold-mb-3">
                        <label for="onRoadUse" class="col-sm-3 col-form-label formbold-form-label">Registered for on-road use?</label>
                        <div class="col-sm-9">
                            <select class="form-control formbold-form-input" name="onRoadUse" id="onRoadUse">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            

        </div>
        
        
 
  
<script>
    $(document).ready(function () {
        $("#primaryUse").on("change", function () {
            if ($(this).val() === "OffRoad") {
                $("#offRoadDetails").show();
            } else {
                $("#offRoadDetails").hide();
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $("#motorcycleType").on("change", function () {
            if ($(this).val() === "GolfCart") {
                $("#golfCartDetails").show();
            } else {
                $("#golfCartDetails").hide();
            }
        });
    });
</script>
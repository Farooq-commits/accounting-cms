<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Insurance Management System</title>
     <!-- boot css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{asset('assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/css/vendor.bundle.base.css')}}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{asset('assets/vendors/jvectormap/jquery-jvectormap.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/owl-carousel-2/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/owl-carousel-2/owl.theme.default.min.css')}}">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/mystyle.css')}}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets/images/ins_logo.jpg')}}" />
    {{-- jquery  --}}
    <!-- Add this before your </head> tag -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
      <nav style="display:block" class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
          <a class="sidebar-brand brand-logo" href="{{url('dashboard')}}"><img src="{{asset('assets/images/ins_logo.jpg')}}" alt="logo" /></a>
          <a class="sidebar-brand brand-logo-mini" href="{{url('dashboard')}}"><img src="{{asset('assets/images/ins_logo.jpg')}}" alt="logo" /></a>
        </div>
                @php
                $isAuth = auth()->check() && in_array(auth()->user()->type, ['Admin', 'Employee', 'Customer']);
            @endphp

@if($isAuth)

        <ul style="display:block" id="navlist" class="nav">
          <li class="nav-item profile">
            <div class="profile-desc">
              <div class="profile-pic">
                <div class="count-indicator">
                  <img class="img-xs rounded-circle " src="{{ asset('assets/images/faces/face15.jpg') }}" alt="">
                  
                  <span class="count bg-success"></span>
                </div>

                  
                <div class="profile-name">
                  @if(auth()->check())
                <h5 class="mb-0 font-weight-normal">{{ auth()->user()->name }}</h5>
                <span>{{ auth()->user()->type }}</span>
            @else
                <!-- Handle the case where the user is not authenticated -->
                <p>Guest</p>
           
                 
                </div>
                @endif

              </div>
              <a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>
              <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list" aria-labelledby="profile-dropdown">
                <div class="dropdown-divider"></div>
                <div class="dropdown-divider"></div>
                <a href="{{url('record/todo')}}" class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-dark rounded-circle">
                      <i class="mdi mdi-calendar-today text-success"></i>
                    </div>
                  </div>
                  <div class="preview-item-content">
                    <p class="preview-subject ellipsis mb-1 text-small">To-do list</p>
                  </div>
                </a>
              </div>
            </div>
          </li>
          <li class="nav-item nav-category">
            <!-- <span class="nav-link">Navigation</span> -->
          </li>
          
          @endif
         
          @php
          $isAuth = auth()->check() && in_array(auth()->user()->type, ['Admin', 'Employee', 'Customer']);
      @endphp
      
      @if ($isAuth)
          <li class="nav-item menu-items">
              <a class="nav-link" href="{{ url('dashboard') }}">
                  <span class="menu-icon">
                      <i class="mdi mdi-speedometer"></i>
                  </span>
                  <span class="menu-title">Dashboard</span>
              </a>
          </li>
      @endif
      
          


          <!-- check for admin -->

          @if(Auth::check()) <!-- Check if a user is logged in -->
            @if(Auth::user()->type == 'Admin')
                <!-- User is an admin, hide the div -->
               <!-- user management start -->
          <li class="nav-item menu-items">

            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <span class="menu-icon">
                
              
              <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Users Management</span>
              
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('permissions.create') }}">Add Module</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('permissions.index') }}">Module List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('roles.create') }}">Add Roles</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('roles.index') }}">Roles List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('users.create') }}">Add Users</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('users.index') }}">Users List</a></li>
              </ul>
            </div>
            </li>
            <!-- user management end -->
            @else
            <div id="new_div1" style="display: none;">
                    not admin
                </div>
            @endif
        @endif

      

        {{-- lead quotes --}}
        @can('Lead Management')
    
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#lead-management" aria-expanded="false" aria-controls="lead-management">
              <span class="menu-icon">
                  <i class="mdi mdi-folder"></i> <!-- Icon for Lead Management -->
              </span>
              <span class="menu-title">Lead Management</span>
              <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="lead-management">
              <ul class="nav flex-column sub-menu">
                 
                <li class="nav-item">
                  <a class="nav-link" href="{{ URL::to('') }}">SEO </a>

                  <ul class="nav flex-column sub-menu" style="margin-left: -35px;">

                    <li class="nav-item">
                      <a class="nav-link" href="{{ URL::to('Seo/Website') }}">Web SEO</a>
                    </li>

                </ul>
                </li>

                  <li class="nav-item">
                      <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/Auto') }}">Personal Form</a>

                      <ul class="nav flex-column sub-menu" style="margin-left: -40px;">

                        <li class="nav-item" >
                          <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/') }}">Personal Vehicles</a>
                          <ul class="nav flex-column sub-menu" style="margin-left: -35px;">
                              <li class="nav-item">
                                <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/Boat/part/1') }}">Boat</a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/TravelTrailer/part/1') }}">Travel Trailer </a>
                              </li>
                              <li class="nav-item">
                                <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/MotorHome/part/1') }}">Motor Home</a>
                              </li>

                            <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/MotorCycle/part/1') }}">Motor Cycle</a>
                            </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/PersonalVehicles/Auto/part/1') }}">Auto</a>
                          </li>

                          </ul>
                      </li>

                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Obamacare/first') }}">Obamacare</a>
                      </li>

                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('medicare/first') }}">Medicare</a>
                    </li>

                      </ul>
                  </li>
                  <br>
                  <li class="nav-item" >
                      <a class="nav-link" href="{{ URL::to('#') }}">Commercial Forms</a>
                      <ul class="nav flex-column sub-menu" style="margin-left: -40px;">

                      

                        {{-- commercial vehicle sub --}}

                        <li class="nav-item" >
                          <a class="nav-link" href="{{ URL::to('#') }}">Commercial Vehicles</a>
                          <ul class="nav flex-column sub-menu" style="margin-left: -35px;">
                              
                              <li class="nav-item">
                                <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/DumpTruck/part/1') }}">Dump Truck</a>
                              </li>

                              <li class="nav-item">
                                <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/FlatbedTruck/part/1') }}">Flatbed Truck</a>
                              </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/GarbageTruck/part/1') }}">Garbage Truck</a>
                            </li>

                            <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/GarbageTruckFrontLoader/part/1') }}">Garbage Truck Front <br> Loader</a>
                            </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/GarbageTruckRollOn/part/1') }}">Garbage Truck <br> Roll-On</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/Hearse/part/1') }}">Hearse</a>
                          </li>
                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/IceCreamTruck/part/1') }}">Ice Cream Truck</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/Limousine/part/1') }}">Limousine</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/LuxurySUV/part/1') }}">Luxury SUV</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/MiniVan/part/1') }}">Mini Van</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/MotorHome/part/1') }}">Motor Home</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/PassengerVan/part/1') }}">Passenger Van</a>
                        </li>

                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/PickupTruck/part/1') }}">Pickup Truck</a>
                        </li>

                     <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/PumpTruckCement/part/1') }}">Pump Truck Cement</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/RefrigeratedBoxTruck/part/1') }}">Refrigerated Box <br> Truck</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/SportUtilityVehicle/part/1') }}">Sport Utility Vehicle</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/StakeBodyTruck/part/1') }}">Stake Body Truck</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/StreetSweeper/part/1') }}">Street Sweeper</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/TankTruck/part/1') }}">Tank Truck</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/TowTruckWrecker/part/1') }}">Tow Truck Wrecker</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/TruckTractor/part/1') }}">Truck Tractor</a>
                      </li>


                       
                          </ul>
                      </li>

                        {{-- commercial vehicle end --}}

                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('#') }}"></a>
                        </li>

                        <li class="nav-item">
                          <a class="nav-link" href="{{ URL::to('#') }}">Commercial Trailers</a>
                          <ul class="nav flex-column sub-menu" style="margin-left: -35px;">
                              

                            <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/AgricultureTruck/part/1') }}">Agriculture Truck</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/BoomTruck/part/1') }}">Boom Truck</a>
                            </li>                  
                            <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/BoxTruck/part/1') }}">Box Truck</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/BucketTruck/part/1') }}">Bucket Truck</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/Bus/part/1') }}">Bus</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CarLuxury/part/1') }}">Luxury Car</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CarPassenger/part/1') }}">Passenger Car</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CarSports/part/1') }}">Sports Car</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CarCarrierRollback/part/1') }}">Car Carrier Rollback</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CargoVan/part/1') }}">Cargo Van</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CateringLunchTruck/part/1') }}">Catering Lunch Truck</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/CementMixer/part/1') }}">Cement Mixer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialVehicle/DeliveryStepVan/part/1') }}">Delivery Step Van</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/AutoHauler/part/1') }}">Auto Hauler</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/BottomDump/part/1') }}">Bottom Dump</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/BulkCommodity/part/1') }}">Bulk Commodity</a>
                          </li>
                          <!-- ... (continue the list for other Commercial Trailer routes) -->
                          <!-- Commercial Trailer Routes (Continued) -->
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/ConcessionTrailer/part/1') }}">Concession Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/DryFreightTrailer/part/1') }}">Dry Freight Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/DumpBodyTrailer/part/1') }}">Dump Body Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/FlatbedTrailer/part/1') }}">Flatbed Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/GooseneckTrailer/part/1') }}">Gooseneck Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/HorseTrailer/part/1') }}">Horse Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/LivestockTrailer/part/1') }}">Livestock Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/LoggingTrailer/part/1') }}">Logging Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/LowBoyTrailer/part/1') }}">Low Boy Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/PoleTrailer/part/1') }}">Pole Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/RefrigeratedDryFreight/part/1') }}">Refrigerated Dry Freight</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/TankTrailer/part/1') }}">Tank Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/TiltTrailer/part/1') }}">Tilt Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/TravelTrailer/part/1') }}">Travel Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/UtilityTrailer/part/1') }}">Utility Trailer</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="{{ URL::to('Quote/CommercialTrailer/WedgeTrailer/part/1') }}">Wedge Trailer</a>
                          </li>
                         


                          </ul>
                      </li>

                        {{-- <p>extra will fix</p> --}}

                      <!-- Commercial Vehicle Routes -->



<!-- Commercial Trailer Routes -->


                      </ul>
                  </li>
              </ul>
          </div>
      </li>
      
    
        @endcan
        {{-- lead end --}}
          
        @can('insurance')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth32" aria-expanded="false" aria-controls="auth32">
            <span class="menu-icon">
              <i class="mdi mdi-security"></i>
            </span>
            <span class="menu-title">Insurance</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth32">
            <ul class="nav flex-column sub-menu">
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Brokerage') }}"> Guaranteed ADvantage - Brokerage </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Life') }}"> Term Life Answers - Drop Ticket </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/FullApplication') }}"> Term Life Answers - Full Application </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Express') }}"> Term Life Express </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Accum') }}"> AccumUL-Answers DropTicket </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Accum_application') }}"> AccumUl Answers- Full Application </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Children') }}"> Children's Whole Life </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Living') }}"> living promise Final Expense </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('insurance/Icome') }}"> Income Advantage IUL-Drop Ticket </a></li>

            </ul>
          </div>
        </li>
        @endcan

        @can('tax form')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth3266" aria-expanded="false" aria-controls="auth3266">
            <span class="menu-icon">
              <i class="mdi mdi-book"></i>
            </span>
            <span class="menu-title">Tax Forms</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth3266">
            <ul class="nav flex-column sub-menu">
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Form') }}"> Tax Form </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Form/lists') }}"> Tax Form List </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Employee/Benefits') }}"> Employee Benefits  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Employee/Benefits/list') }}"> Employee Benefits List  </a></li>

              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Accounting/Form') }}"> Accounting Form  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Accounting/list') }}"> Accounting Form List  </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Website/Form') }}"> Website Form  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Website/Form/List') }}"> Website Form List </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Seo/Website') }}"> Web SEO </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Seo/list') }}"> Web SEO List </a></li>

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/IndividualTaxForm/FBRTaxFilerInformation') }}"> Individual Tax Form </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/SoleProprietor') }}"> Sole Proprietor </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('SoleProprietor/list') }}"> Sole Proprietor List </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Business/Form') }}"> Business Registration </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Business/list') }}"> Business Registration List </a></li>
              

              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/Partnership') }}"> Partnership </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/AOP') }}"> AOP </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/SECP') }}"> SECP </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BioDataProposalform/BioData') }}"> Bio Data Proposal </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Group-Health-Insurance') }}"> Group Health Insurance </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('NonMedicalProposal/NonMedical') }}"> Non Medical </a></li>
      
              <li class="nav-item"><a class="nav-link" href="{{ URL::to('Chamber/Federal') }}">Federal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ URL::to('Chamber/Karachi') }}">Karachi</a></li>
                  <li class="nav-item">
                    <a class="nav-link" href="{{ URL::to('Chamber/Lahore') }}">Lahore</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ URL::to('Chamber/Pishawar') }}">Pishawar</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ URL::to('Chamber/Quetta') }}">Quetta</a>
            </li>

            <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Freelancer/Registration') }}"> Freelancer </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('PSEB') }}"> Call Centre </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('PSEB/Company') }}"> Company </a></li>
              
            </ul>
          </div>
        </li>
        @endcan

        @can('calculator')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth1234" aria-expanded="false" aria-controls="auth1234">
            <span class="menu-icon">
              <i class="mdi mdi-security"></i>
            </span>
            <span class="menu-title">Tax</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth1234">
            <ul class="nav flex-column sub-menu">

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator') }}"> Salary Tax Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/withholding') }}">  Payroll Withholding Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/AOP-non') }}">  Business Person Tax Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/Commission') }}"> Commission Withholding  Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/Freelancers') }}"> Freelancers Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Provincial') }}"> Provincial Sales Tax Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Immovable') }}"> WHT Sale/Purchase of Immovable Property Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Luxury') }}"> Luxury Good Sales Tax Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Super') }}"> Super Tax Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Sukuk') }}"> Sukuk WTH Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Profit') }}"> Profit on Debt Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Royalties') }}"> Royalties WTH Calculator   </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Capital') }}"> Capital Gains WHT Calculators   </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/GST') }}"> GST Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Prize') }}"> Prize bonds, lottery tickets WHT Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Dividend') }}"> Dividend WHT calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Services') }}"> Services Tax calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Combine') }}"> Combine Tax calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/FBR') }}"> FBR Tax Form </a></li>

              


              




            </ul>
          </div>
        </li>
        @endcan

        @can('team')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth321" aria-expanded="false" aria-controls="auth321">
            <span class="menu-icon">
              <i class="mdi mdi-security"></i>
            </span>
            <span class="menu-title">Team Management</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth321">
            <ul class="nav flex-column sub-menu">
              @php
              $teamMemberId = \App\Models\AddTeam_Member::where('user_id', auth()->user()->id)->value('id');
          @endphp
              {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Time-Sheet/1') }}"> Time Sheet </a></li> --}}
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('AddTeamMember/create') }}"> Add Team Member </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('AddTeamMember/view') }}"> Team Member List </a></li>
              {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Task-History-done') }}"> Task History </a></li> --}}
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Master-Pay') }}"> Master Pay Sheet </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Master-Time-Sheet', $teamMemberId) }}"> Master Time Sheet </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Employee/Freelancer/ContractorInfo/View') }}">Employee/Freelancer/<br>Contractor Info </a></li>

              {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Pay-Sheet/1') }}"> Pay Sheet </a></li> --}}
            </ul>
          </div>
        </li>
        @endcan

        @can('project')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth123" aria-expanded="false" aria-controls="auth123">
            <span class="menu-icon">
              <i class="mdi mdi-security"></i>
            </span>
            <span class="menu-title">Project Management</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth123">
            <ul class="nav flex-column sub-menu">

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Project/Add') }}"> Project Add </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Project') }}"> Projects List </a></li>

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Project/task/add') }}"> Task Add </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('task/distribution/') }}">Task Tracking </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('task/history/') }}">Task History Master </a></li>

            </ul>
          </div>
        </li>
        @endcan

        @can('task')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth122" aria-expanded="false" aria-controls="auth122">
            <span class="menu-icon">
              <i class="mdi mdi-security"></i>
            </span>
            <span class="menu-title">Task Management</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth122">
            <ul class="nav flex-column sub-menu">
              @php
              $teamMemberId = \App\Models\AddTeam_Member::where('user_id', auth()->user()->id)->value('id');
              @endphp
              
              @if ($teamMemberId)
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::to('task/sheet', $teamMemberId) }}"> Task Sheet </a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('task/sheet-history', $teamMemberId) }}"> Task History </a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Time-Sheet', $teamMemberId) }}"> Time Sheet </a></li>
                  {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Pay-Sheet', $teamMemberId) }}"> Pay Sheet </a></li> --}}
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team-Member/Pay-Sheet2', $teamMemberId) }}"> Pay Sheet </a></li>
                  {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Pay-Run', $teamMemberId) }}"> Pay Run </a></li> --}}
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Pay-Run2', $teamMemberId) }}"> Pay Run </a></li>
              @else
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::to('MemberError') }}"> Task Sheet </a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::to('MemberError') }}"> Task History </a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::to('MemberError') }}"> Time Sheet </a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::to('MemberError') }}"> Pay Sheet </a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::to('MemberError') }}"> Pay Run </a></li>
              @endif
              {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('ViewTeamMember', $teamMemberId) }}"> Info Sheet </a></li> --}}

            </ul>
          </div>
        </li>
        @endcan



          @can('agency')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <span class="menu-icon">
                <i class="mdi mdi-security"></i>
              </span>
              <span class="menu-title">Agency</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('agency/create') }}"> Add Agency </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('agency') }}"> Agency List </a></li>
              </ul>
            </div>
          </li>
          @endcan

          @can('lead info')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#auth3991" aria-expanded="false" aria-controls="auth3991">
              <span class="menu-icon">
                <i class="mdi mdi-security"></i>
              </span>
              <span class="menu-title">Lead Info</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth3991">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Lead/Info') }}"> Add Lead </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Lead/Info/list') }}"> Lead List </a></li>
              </ul>
            </div>
          </li>
          @endcan

          @can('agent')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#auth_1" aria-expanded="false" aria-controls="auth_1">
              <span class="menu-icon">
                <i class="mdi mdi-account"></i>
              </span>
              <span class="menu-title">Agents</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth_1">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('agent.create')}}"> Add Agents </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('agent') }}"> Agents List </a></li>
              
              </ul>
            </div>
          </li>
          @endcan
          @can('customer')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic_1" aria-expanded="false" aria-controls="ui-basic_1">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Customers</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic_1">
              <ul class="nav flex-column sub-menu">
                <!-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('customer/create') }}">Add Customers</a></li> -->
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('new/customer') }}">Add Customers</a></li>

                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('customer') }}">Customers List</a></li>
                <!-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('new/customer') }}">new customer</a></li> -->

                <!-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('customer-import/create') }}">Import</a></li> -->
                <!-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('customer-import') }}">Export</a></li> -->


              </ul>
            </div>
          </li>
          @endcan
          @can('product')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic-3" aria-expanded="false" aria-controls="ui-basic-3">
              <span class="menu-icon">
                <i class="mdi mdi-archive"></i>
              </span>
              <span class="menu-title">Insured Items</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic-3">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('product/create') }}">Add vehicle</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('product') }}">vehicle List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('drivers/create') }}">Add Driver</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('drivers') }}"> Driver List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('liens/create') }}">Add Liens</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('liens') }}"> Liens List</a></li>
              </ul>
            </div>
          </li>
        @endcan
        
        @can('vendor')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic-4" aria-expanded="false" aria-controls="ui-basic-4">
              <span class="menu-icon">
                <i class="mdi mdi-cart"></i>
              </span>
              <span class="menu-title">Vendors</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic-4">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('vendor/create') }}">Add Vendors</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('vendor') }}">Vendors List</a></li>
              </ul>
            </div>
          </li>
        @endcan
        
        @can('carrier')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic-5" aria-expanded="false" aria-controls="ui-basic-5">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Carrier</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic-5">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('carrier/create') }}">Add Carriers</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('carrier') }}">Carriers List</a></li>
              </ul>
            </div>
          </li>
        @endcan
        

          @can('accounting')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic-15" aria-expanded="false" aria-controls="ui-basic-15">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Accounting</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic-15">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('transaction/create') }}">Add Transaction</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('transaction') }}">Transaction List</a></li>


                {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('accounting/create') }}">Add Journal</a></li> --}}
                {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('accounting') }}">Journal List</a></li> --}}
                {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('accounts') }}">Ledger Account List</a></li> --}}
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('accounts/create') }}">Add Ledger Account</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('summary') }}">Ledger Summary</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('profit') }}">Profit & Loss </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('balance') }}">Balance Sheet</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('cash/flow') }}">Cash/Flow</a></li>


                {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('income') }}">Income</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('expense') }}">Expense</a></li> --}}


              </ul>
            </div>
          </li>
          @endcan

          {{-- taxes --}}
          @can('taxes')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic-99" aria-expanded="false" aria-controls="ui-basic-99">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Taxes</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic-99">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes/create') }}">Add Taxes</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Taxes List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Franchise Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Sales Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Payroll Tax </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('individual') }}">Individual Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Self-Employment') }}">Self-employment/ Freelancer Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Partnership Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">LLC Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">S Corp Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">C Corp Income tax</a></li>
                
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('income-Adjustments') }}">SCHEDULE 1</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Individual-return') }}">Individual-return </a></li>


              </ul>
            </div>
          </li>
          @endcan
      
          @can('employee')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic_x" aria-expanded="false" aria-controls="ui-basic_x">
              <span class="menu-icon">
                <i class="mdi mdi-account-circle"></i>
              </span>
              <span class="menu-title">Team</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic_x">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('employee/create') }}">Add Team Member</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('AddTeamMember/create') }}">Add Team Member 2</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('AddTeamMember/view') }}">Team Member List New</a></li>
                
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('HR/Employee') }}">Add Employee</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('HR/EmployeeTwo') }}">Employee View</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('employee') }}">Team Member List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('employee_work/create') }}">Add Work Detail</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Team/Member') }}">Add Team Member New</a></li>
              </ul>
            </div>
          </li>
          @endcan
          

          @can('payment')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic_payment" aria-expanded="false" aria-controls="ui-basic_x">
              <span class="menu-icon">
                <i class="mdi mdi-account-circle"></i>
              </span>
              {{-- edit payment as customer --}}
              <span class="menu-title">Customer</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic_payment">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('payment/create') }}">Add Customer</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('payment') }}">Customer List</a></li>

              </ul>
            </div>
          </li>
          @endcan

{{-- record div --}}
{{-- <li class="nav-item menu-items">
  <a class="nav-link" data-toggle="collapse" href="#ui-basic_x" aria-expanded="false" aria-controls="ui-basic_x">
    <span class="menu-icon">
      <i class="mdi mdi-account-circle"></i>
    </span>
    <span class="menu-title">Record</span>
    <i class="menu-arrow"></i>
  </a>
  <div class="collapse" id="ui-basic_x">
    <ul class="nav flex-column sub-menu">
      <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('record/create') }}">Add Record</a></li>
      <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('record') }}">Record List</a></li>
    </ul>
  </div>
</li> --}}
{{-- record div end  --}}

          @can('policy')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic_policy" aria-expanded="false" aria-controls="ui-basic_x">
              <span class="menu-icon">
                <i class="mdi mdi-cash"></i>
              </span>
              <span class="menu-title">Records</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic_policy">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('policy/create') }}">Add Record</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('policy') }}">Records List</a></li>
              </ul>
            </div>
          </li>
          @endcan

          @can('settings')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#auth1235" aria-expanded="false" aria-controls="auth1235">
              <span class="menu-icon">
                <i class="mdi mdi-security"></i>
              </span>
              <span class="menu-title">Settngs</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth1235">
              <ul class="nav flex-column sub-menu">
  
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Settings/email') }}"> Email Alerts </a></li>  

              </ul>
            </div>
          </li>
          @endcan


          {{-- new Reminder --}}
          @if ($isAuth)
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic_reminder" aria-expanded="false" aria-controls="ui-basic_x">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Reminder</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic_reminder">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('reminder/create') }}">Add Reminder</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{url('record/remainder')}}">Reminder List</a></li>
              </ul>
            </div>
          </li>

            {{-- new task --}}
            <li class="nav-item menu-items">
              <a class="nav-link" data-toggle="collapse" href="#ui-basic_task" aria-expanded="false" aria-controls="ui-basic_x">
                <span class="menu-icon">
                  <i class="mdi mdi-calendar-today"></i>
                </span>
                <span class="menu-title">Task Todo</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-basic_task">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('todo/create') }}">Add Task</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{url('record/todo')}}">Task List</a></li>
                </ul>
              </div>
            </li> 
          @endif
          
     
          
          
        </ul>
      </nav>
      <!-- partial -->
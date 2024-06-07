@extends('admin_frontend.master')
@section('content')




{{-- row div start --}}


<div class="content-wrapper">

    <h4 class="card-title">Employee/Freelancer/ContractorInfo Details</h4>
    


<div class="card my-2" >

    <div class="card">
        <div class="card-body">
            {{-- <p class="card-description">Skills</p> --}}

             <div class="row">
                {{-- <div class="col-md-4 mb-4">
                    <input type="checkbox" value="on" {{$Employee->HR_Manager ? 'checked'  : '' }}  name="HR_Manager" class="form-controll"> <span style="margin-left : 10px;">Tax-Accountant</span>
                </div> --}}
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->VideoAnimation ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Video Animation</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Corporate_Law ? 'checked'  : '' }} name="Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Corporate Law</span> </td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Tax_Accountant ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Tax Accountant</span></td>
                </div>
            </div> 

            <div class="row">
                {{-- <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Quickbooks ? 'checked'  : '' }} name="Wordpress" class="form-controll"> <span style="margin-left : 10px;">Wordpress</span></td>
                </div> --}}
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Videographer ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">Videographer</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->MySQL ? 'checked'  : '' }} name="PHP_Laravel" class="form-controll"> <span style="margin-left : 10px;">MySQL</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Python_Django ? 'checked'  : '' }} name="MySQL" class="form-controll"> <span style="margin-left : 10px;">Python Django</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->MERN ? 'checked'  : '' }} name="On_Page_SEO" class="form-controll"> <span style="margin-left : 10px;">MERN</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->MEAN ? 'checked'  : '' }} name="Off_Page_SEO" class="form-controll"> <span style="margin-left : 10px;">MEAN</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1"  {{$Employee->GraphicDesigner ? 'checked'  : '' }} name="Technical_SEO" class="form-controll"> <span style="margin-left : 10px;">Graphic Designer</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->VirtualAssitant ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">Virtual Assitant</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->CustomerSupport ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Customer Support Insurance</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Sales ? 'checked'  : '' }} name="Content_Writer" class="form-controll"> <span style="margin-left : 10px;">Sales</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Telemarketing ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">Telemarketing</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Life_Insurance ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Life Insurance</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Non_Life_Insurance ? 'checked'  : '' }} name="Content_Writer" class="form-controll"> <span style="margin-left : 10px;">Non Life Insurance</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->WordPress ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">WordPress</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->PHP_Laravel ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">PHP Laravel</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->OnpageSEO ? 'checked'  : '' }} name="Content_Writer" class="form-controll"> <span style="margin-left : 10px;">Onpage SEO</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->OffPageSEO ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">OffPage SEO</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->TechnicalSEO ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Technical SEO</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->ContentWriter ? 'checked'  : '' }} name="Content_Writer" class="form-controll"> <span style="margin-left : 10px;">Content Writer</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->SocialMedia ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">Social Media</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Model ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Model</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$Employee->Actress ? 'checked'  : '' }} name="Content_Writer" class="form-controll"> <span style="margin-left : 10px;">Actor/Actress</span></td>
                </div>
            </div>

            {{-- <div class="row">
                
            </div>  --}}
            
            
        </div>
    </div>
    
    
</div>

<div class="card my-2" >

    <div class="card">
        <div class="card-body">
            <p class="card-description">Details</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Start Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->StartingDate}} </span> 
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Full Name :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->full_name}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Business Name :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->business_name}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>CNIC / NTN :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->cnic_number}} </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Phone Number :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->PhoneNumber}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Website :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->Website}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Linkedin ID :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->LinkedinID}} </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Email :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->Email}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Fiverr ID :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->FiverrID}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Facebook ID :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->FacebookID}} </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Project type :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->project_type}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Minimum Hourly Rate :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->MinimumHourlyRate}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Minimum Daily Rate :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->MinimumDailyRate}} </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Minimum Monthly Salary :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->MinimumMonthlySalary}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Company Name :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->CompanyName}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Salary :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->Salary}} </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Ending Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->EndingDate}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Manager Phone Number :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->ManagerPhoneNumber}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>About yourself :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->about_yourself}} </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Job Title :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->JobTitle}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Starting Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->StartingDate}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Reason for leaving :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->Reasonforleaving}} </span>
                </div>
            </div>

            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Other job Experience :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->other_job_experience}} </span>
                </div>

                @if ($Employee->other_job_experience === 'Yes')

                <div class="col-md-4 mb-4">
                    <label>Other job Experience :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->JobTitle1}} </span>
                </div>

                <div class="col-md-4 mb-4">
                    <label>Salary :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->Salary1}} </span>
                </div>

                @else
                                    
                @endif
            </div>
            
            <div class="row">
               
                    <div class="col-md-4 mb-4">
                        <label>Starting Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->StartingDate1}} </span>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label>Ending Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->EndingDate1}} </span>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label>Reason For Leaving :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->ReasonForLeaving1}} </span>
                    </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Manager Phone Number :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->ManagerPhoneNumber1}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Other Job Experience :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->other_job_experience_01}} </span>
                </div>

                @if ($Employee->other_job_experience_01 === 'Yes')

                <div class="col-md-4 mb-4">
                    <label>Company Name :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->CompanyName2}} </span>
                </div>
                @else               
                @endif
            </div>
            
            <div class="row">
                @if ($Employee->other_job_experience_01 === 'Yes')
    
                <div class="col-md-4 mb-4">
                    <label>Job Title :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->JobTitle2}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Salary :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->Salary2}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Starting Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->StartingDate2}} </span>
                </div>
                @else               
                @endif
            </div>
            
            <div class="row">
                @if ($Employee->other_job_experience_01 === 'Yes')
    
                <div class="col-md-4 mb-4">
                    <label>Ending Date :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->EndingDate2}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Reason For Leaving :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->ReasonForLeaving2}} </span>
                </div>
                <div class="col-md-4 mb-4">
                    <label>Manager Phone Number :</label> <span style="font-size: 13px; font-weight: 300;"> {{$Employee->ManagerPhoneNumber2}} </span>
                </div>
                @else               
                @endif
            </div>
            
           
            
        </div>
    </div>
    
    
</div>

</div>


@endsection
{{-- row div end --}}
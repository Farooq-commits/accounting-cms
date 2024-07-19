@extends('admin_frontend.master')
@section('content')




{{-- row div start --}}


<div class="content-wrapper">

    <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td> <a href="{{url('task/sheet', $id)}}"><button type="button" class="btn btn-primary">Task Sheet</button></a></td>
                    <td><a href="{{url('Team-Member/Time-Sheet2', $id)}}" ><button type="button" class="btn btn-primary">Time Sheet</button></a></td>
                    <td><a href="{{url('Team-Member/Pay-Sheet',$id)}}"><button type="button" class="btn btn-primary">Pay Sheet</button></a></td>
                    <td> <a href="{{url('task/sheet-history',$id)}}"><button type="button" class="btn btn-primary">Task History</button></a></td>
                    <td><a href=""><button type="button" class="btn btn-primary">Reminder</button></a></td>
                </tr>
            </tbody>
        </table>
    </div>
    <br>

    <h4 class="card-title">Team Member Details</h4>
    
<div class="card my-2" >

    <div class="card">
        <div class="card-body">

            <div style="text-align: right;">
                <a href="{{ url('Payslip-View', $teamMember->id) }}" style="display: inline-block; margin-right: 10px;">
                    <button type="button" class="btn btn-primary">Generate Payslip</button>
                </a>
                <a href="{{ url('Income-Tax-Return', $teamMember->id) }}" style="display: inline-block;">
                    <button type="button" class="btn btn-primary">Income Tax Return</button>
                </a>
            </div>
            
                        
            <p class="card-description">Member Type & Salary</p>
            <div class="row">

                {{-- <div class="col-md-4 mb-4">
                    <label>Status :</label> {{$Pay_Period->selectPeriod}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Salary Type :</label> {{$Pay_Period->Pay_Period}}
                </div> --}}
                <div class="col-md-4 mb-4">
                    <label>Start Date :</label> {{$teamMember->start_date}}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>First Name :</label> {{$teamMember->First_Name}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Middle Name :</label> {{$teamMember->Middle_Name}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Surname :</label> {{$teamMember->Surname}}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Company Name (if any) :</label> {{$teamMember->Company_Name}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>CNIC / NTN :</label> {{$teamMember->CNIC_NTN}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Cell :</label> {{$teamMember->Cell}}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Email :</label> {{$teamMember->Email}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Address Line 1 :</label> {{$teamMember->Address_Line_1}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Address Line 2 :</label> {{$teamMember->Address_Line_2}}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>City :</label> {{$teamMember->City}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Province :</label> {{$teamMember->Province}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Notes :</label> {{$teamMember->Notes}}
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Employee ID :</label> {{$teamMember->EmployeeID}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Employee Job Dept :</label> {{$teamMember->EmployeeJobDept}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Employee Bank Name :</label> {{$teamMember->EmployeeBankName}}
                </div>
            </div>
            
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Employee Account # :</label> {{$teamMember->EmployeeAccount}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Employee IBAN :</label> {{$teamMember->EmployeeIBAN}}
                </div>
            </div>
            
        </div>
    </div>
    
    
</div>

<div class="card my-2" >

    <div class="card">
        <div class="card-body">
            <p class="card-description">Skills</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <input type="checkbox" value="1" {{$teamMember->Tax_Accountant ? 'checked'  : '' }}  name="Tax_Accountant" class="form-controll"> <span style="margin-left : 10px;">Tax-Accountant</span>
                </div>

                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->Life_Insurance ? 'checked'  : '' }} name="Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Life Insurance</span> </td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->Non_Life_Insurance ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Non-Life Insurance </span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->Wordpress ? 'checked'  : '' }} name="Wordpress" class="form-controll"> <span style="margin-left : 10px;">Wordpress</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->PHP_Laravel ? 'checked'  : '' }} name="PHP_Laravel" class="form-controll"> <span style="margin-left : 10px;">PHP Laravel</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->MySQL ? 'checked'  : '' }} name="MySQL" class="form-controll"> <span style="margin-left : 10px;">MySQL</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->On_Page_SEO ? 'checked'  : '' }} name="On_Page_SEO" class="form-controll"> <span style="margin-left : 10px;">On Page SEO</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->Off_Page_SEO ? 'checked'  : '' }} name="Off_Page_SEO" class="form-controll"> <span style="margin-left : 10px;">Off Page SEO</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1"  {{$teamMember->Technical_SEO ? 'checked'  : '' }} name="Technical_SEO" class="form-controll"> <span style="margin-left : 10px;">Technical SEO</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->PPC ? 'checked'  : '' }} name="PPC" class="form-controll"> <span style="margin-left : 10px;">PPC</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->Non_Life_Insurance ? 'checked'  : '' }} name="Non_Life_Insurance" class="form-controll"> <span style="margin-left : 10px;">Non-Life Insurance</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input type="checkbox" value="1" {{$teamMember->Content_Writer ? 'checked'  : '' }} name="Content_Writer" class="form-controll"> <span style="margin-left : 10px;">Content Writer</span></td>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <td><input class="form-controll" type="checkbox" value="1" {{$teamMember->Social_Media ? 'checked'  : '' }} name="Social_Media"><span style="margin-left : 10px;">Social Media</span></td>
                </div>
                <div class="col-md-4 mb-4">
                    <td><input class="form-controll" type="checkbox" value="1" {{$teamMember->Graphic_Designer ? 'checked'  : '' }} name="Graphic_Designer"><span style="margin-left : 10px;">Graphic Designer</span></td>
                </div>

                <div class="col-md-4 mb-4">
                    <input type="checkbox" value="1" {{$teamMember->Extra3 ? 'checked'  : '' }}  name="Extra3" class="form-controll"> <span style="margin-left : 10px;">Corporate Law</span>
                </div>
            
                
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <input type="checkbox" value="1" {{$teamMember->Extra2 ? 'checked'  : '' }}  name="Extra2" class="form-controll"> <span style="margin-left : 10px;">Employee Benefits</span>
                </div>
            </div>
            
        </div>
    </div>
    
    
</div>

<div class="card my-2" >

    <div class="card">
        <div class="card-body">
            <p class="card-description">Rates</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Hourly Rate :</label> {{$Rate->Hourly_Rate}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Monthly Rate :</label> {{$Rate->Monthly_Rate}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Annual Rate :</label> {{$Rate->Annual_Rate}}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Hourly Over Time Rate :</label> {{$Rate->Hourly_Over_Time_Rate}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Minimum Weekly Hours	:</label> {{$Rate->Minimum_Weekly_Hours}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Minimum Monthly Hours :</label> {{$Rate->Minimum_Monthly_Hours}}
                </div>
            </div>
        </div>
    </div>
    
    
</div>


<div class="card my-2" >

    <div class="card">
        <div class="card-body">
            <p class="card-description">Additional Employe Benefits</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Bonus :</label> {{$teamMember->Bonus}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Commission :</label> {{$teamMember->Commission}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Allowance :</label> {{$teamMember->Allowance}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Gift :</label> {{$teamMember->Gift}}
                </div>
            </div>

            <p class="card-description">Deduction</p>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label>Insurance :</label> {{$teamMember->Insurance}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Employer PF :</label> {{$teamMember->EmployerPF}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Gratuity :</label> {{$teamMember->Gratuity}}
                </div>
                <div class="col-md-4 mb-4">
                    <label>Income Tax :</label> {{$teamMember->TotalOvetime}}
                </div>
            </div>

    </div>
    
    
</div>


</div>


@endsection
{{-- row div end --}}
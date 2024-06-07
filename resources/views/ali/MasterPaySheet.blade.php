@extends('admin_frontend.master')
@section('content')

<div class="content-wrapper">
    <form action="{{ url('AddTeamMember')}}" method="POST" enctype="multipart/form-data">
    @csrf

<div class="row">
   
    <h4 class="card-title">Master Pay Sheet</h4>

    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th colspan="2">Pay Date</th>
                    <th colspan="3">Pay Period</th>
                    <th colspan="2">Calender</th>
                    <th colspan="2">To Calender</th>
                </tr>
               
            </thead>
            <tbody>
                @foreach ($Pay_Period as $Pay_Periods)
                    
                <tr>
                    
                    <td colspan="2"> <input type="date" value="{{$Pay_Periods->Date}}" name="pay_date" class="form-control"></td>
                    <td colspan="3"><input type="text" value="{{$Pay_Periods->Pay_Period}}" name="pay_period" class="form-control"></td>
                    <td colspan="2"><input type="date" value="{{$Pay_Periods->From_Calendar}}" name="from_calendar" class="form-control"></td>
                    <td colspan="2"><input type="date" value="{{$Pay_Periods->To_Calendar}}" name="to_calendar" class="form-control"></td>
                </tr>
                @endforeach

                <tr>
                    <th>Name</th>
                    <th>CNIC/NTN</th>
                    <th>Total Regular Hours</th>
                    <th>Hourly Rate</th>
                    <th>Over Time Hours</th>
                    <th>Over Time Rate</th>
                    <th>Bonus/Comm</th>
                    <th>Flat Rate</th>
                    <th>Gross Pay-Out</th>
                    <th>Tax Withheld</th>
                    <th>Gratuity</th>
                    <th>Insurance</th>
                    <th>Other Deductions</th>
                    <th>Net Pay-Out</th>
                </tr>
                @foreach ($addTeamMembers as $teamMember)
                <tr>
                    <td><input type="text" name="name" value="{{ $teamMember->First_Name }}" class="form-control"></td>
                    <td><input type="text" name="cnic_ntn" value="{{ $teamMember->CNIC_NTN }}" class="form-control"></td>
                    <td><input type="number" name="total_regular_hours" value="{{ $teamMember->Minimum_Monthly_Hours }}" class="form-control"></td>
                    <td><input type="number" name="hourly_rate" value="{{ $teamMember->rate->Hourly_Rate ?? '' }}" class="form-control"></td>
                    <td><input type="number" name="over_time_hours" value="{{ $teamMember->rate->Minimum_Monthly_Hours ?? '' }}" class="form-control"></td>
                    <td><input type="number" name="over_time_rate" class="form-control"></td>
                    <td><input type="number" name="bonus_comm" class="form-control"></td>
                    <td><input type="number" name="flat_rate" class="form-control"></td>
                    <td><input type="number" name="gross_pay_out" class="form-control"></td>
                    <td><input type="number" name="tax_withheld" class="form-control"></td>
                    <td><input type="number" name="gratuity" class="form-control"></td>
                    <td><input type="number" name="insurance" class="form-control"></td>
                    <td><input type="number" name="other_deductions" class="form-control"></td>
                    <td><input type="number" name="net_pay_out" class="form-control"></td>
                </tr>
            @endforeach
            
            </tbody>
        </table>
    </div>
    
    

    

</div>



{{-- row div end --}}



</div>

</form>
</div>

@endsection

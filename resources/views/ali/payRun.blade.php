@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">




                    {{-- <h4 class="card-title">Pay Run</h4> --}}

                    @if(session('success'))
                      <div class="alert alert-success">
                          {{ session('success') }}
                      </div>
                    @endif


                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">

                                        {{-- <div style="text-align: right;">
                                            <a target="_blank" href="{{ url('Payslip-View',$member->id) }}" style="display: inline-block; margin-right: 10px;">
                                                <button type="button" class="btn btn-primary">Generate Payslip</button>
                                            </a>
                                        </div> --}}

                                        <h4 class="card-title">Payrun Table</h4>
                                        
                                        
                                        <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Duration</th>
                                                    <th>Base Salary</th>
                                                    <th>Overtime</th>
                                                    <th>All Allowances</th>
                                                    <th>Bonus Amount</th>
                                                    <th>Gift Amount </th>
                                                    <th>Gross Salary</th>
                                                    <th>Tax Withheld</th>
                                                    <th>Insurance</th>
                                                    <th>Any other deductions</th>
                                                    <th>Net Pay Amount</th>
                                                    <th>Slip</th>
                                                    <th>Delete</th>


                                                </tr>
                                            </thead>
                                            
                                            @php
                                            $totalPayValue = 0;
                                        @endphp
                            
                                        
                                          
                                              

                                            <tbody>
 
                                                @foreach($Pay as $pay)
                                                <tr>
                                                    <td>{{ $pay->Duration}} </td>
                                                    <td><input type="text" class="form-control" value="{{ $pay->base_salary}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->total_over_amount}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->allowances}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->bonus_comm}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->gift}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->gross_salary}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->income_tax}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->insurance}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->other_deductions}}" ></td>
                                                    <td><input type="text" class="form-control"value="{{ $pay->net_pay_out_w}}" ></td>
                                                    <td> <a  class="btn btn-primary" href="{{ url('Payslip-View',$pay->id) }}"> Generate Payslip </a> </td>
                                                    <td>
                                                        <form action="{{ url('pay-Delete', $pay->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Delete</button>
                                                        </form>
                                                        {{-- <a  class="btn btn-danger" href="{{ url('pay-Delete',$pay->id) }}">Delete </a>  --}}
                                                    </td>

                                                </tr>

                                            </tbody>
                                            @endforeach

                                        </table>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    



@endsection

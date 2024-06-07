@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->


 

  <!-- form start -->
  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        {{-- table responsive --}}
        <div class="table-responsive" style="overflow-x: hidden; overflow-y: hidden;">

        <table class="table table-bordered">
            <tr>
                <td style="width: 25%;" class="card-description">SCHEDULE C(Form 1040) </td>
                <td style="width: 50%;"  ><h4 class="card-title">Profit or Loss From Business <br> 
                    (Sole Proprietorship)</h4></td>
                <td style="width: 25%;" class="card-description">OMB No. 1545-0074 <br> 2024 <br> Attachment
                    Sequence No. 09</td>
            </tr>
        </table>

        <form action="{{ route('taxes.individual') }}" method="get">
            @csrf
            <div class="form-group">
                <label for="customer">Select Customer:</label>
                <select class="form-control" id="customer" name="customer_id">
                    @foreach($customers as $customer)
                        <option value="{{ $customer->cus_id }}">{{ $customer->FIRSTNAME }} {{ $customer->LASTNAME }} - {{ $customer->BusinessName }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        

        <table class="table table-bordered">

            <tr>
                <td class="card-description" style="width: 70%;">Name of proprietor <br>
                    <input class="typeahead" type="text" name="name" value="{{ isset($selectedCustomer) ? $selectedCustomer->FIRSTNAME : '' }}">
                </td>
                <td class="card-description" style="width: 30%;">Social security number (SSN)
                    <input class="typeahead" type="text" name="ssn" value="{{ isset($selectedCustomer) ? $selectedCustomer->SSN : '' }}">
                </td>
            </tr>

            <tr>
                <td class="card-description" style="width: 70%;"> <B>A </B> Principal business or profession, including product or service (see instructions) <br>
                    <input class="typeahead" type="text" name="name">
                </td>
                <td class="card-description" style="width: 30%;">B Enter code from instructions
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td class="card-description" style="width: 70%;"> <B>C </B> Business name. If no separate business name, leave blank. <br>
                    <input class="typeahead" type="text" name="name" value="{{ isset($selectedCustomer) ? $selectedCustomer->BusinessName : '' }}">
                </td>
                <td class="card-description" style="width: 30%;">D Employer ID number (EIN) (see instr.)
                    <input class="typeahead" type="text" name="ssn" value="{{ isset($selectedCustomer) ? $selectedCustomer->EIN : '' }}">
                </td>
            </tr>

            <tr>
                <td colspan="2" class="card-description" style="width: 100%;"> <B>E </B> Business address (including suite or room no.) <br>
                    <input class="typeahead" type="text" name="name" value="{{ isset($address) ? $address[0]->pa_street_address : '' }}" >
                </td>
            </tr>
            <tr>
                <td colspan="2" class="card-description" style="width: 100%;"> <B>E </B> City, town or post office, state, and ZIP code <br>
                    <input class="typeahead" type="text" name="name">
                </td>
            </tr>
            

        </table>

        

        <table class="table table-bordered">

            <tr>
                <td class="card-description" > <B>F </B>Accounting method:   <br>
                </td>
                <td>
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Cash">Cash</option>
                        <option value="Accrual">Accrual</option>
                        <option value="Other (specify)">Other (specify)</option>

                </select>
                </td>
            </tr>


            <tr>
                <td class="card-description" > <B>G </B> Did you “materially participate” in the <br> operation of 
                    this business during 2023? If “No,” see instructions for limit on losses 
                </td>
                <td>
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                </select>
                </td>
            </tr>

            <tr>
                <td class="card-description" > <B>H</B>If you started or acquired this business during 2023, check here <br>
                </td>
                <td>
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                </select>
                </td>
            </tr>

            <tr>
                <td class="card-description" > <B>I </B>Did you make any payments in 2023 that would require you  <br>
                    to file Form(s) 1099? See instructions
                </td>
                <td>
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                </select>
                </td>
            </tr>

            <tr>
                <td class="card-description" > <B>J </B>If “Yes,” did you or will you file required Form(s) 1099?  <br>
                </td>
                <td>
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                </select>
                </td>
            </tr>


        </table>

        {{-- incone part --}}

        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part I</h5></div>
            <div class="col-sm-9"><h5>Income</h5></div>
        </div>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description">1 </td>
                <td style="width: 60%;" class="card-description">Gross receipts or sales. See instructions for line 1 and check the box <br>
                     if this income was reported to you on
                    Form W-2 and the “Statutory employee” box on that form was checked </td>
                <td style="width: 5%;" class="card-description"> 1</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income1" class="typeahead" type="number" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">2 </td>
                <td style="width: 60%;" class="card-description">Returns and allowances</td>
                <td style="width: 5%;" class="card-description"> 2</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income2" class="typeahead" type="number" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">3 </td>
                <td style="width: 60%;" class="card-description">Subtract line 2 from line 1</td>
                <td style="width: 5%;" class="card-description"> 3</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income3" class="typeahead" type="number" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">4 </td>
                <td style="width: 60%;" class="card-description">Cost of goods sold (from line 42)</td>
                <td style="width: 5%;" class="card-description"> 4</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income4" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">5 </td>
                <td style="width: 60%;" class="card-description">Gross profit. Subtract line 4 from line 3</td>
                <td style="width: 5%;" class="card-description"> 5</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income5" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">6 </td>
                <td style="width: 60%;" class="card-description">Other income, including federal and state gasCost of goods sold (from line 42)oline or fuel <br>
                     tax credit or refund (see instructions)</td>
                <td style="width: 5%;" class="card-description"> 6</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income6" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">7 </td>
                <td style="width: 60%;" class="card-description">Gross income. Add lines 5 and 6</td>
                <td style="width: 5%;" class="card-description"> 7</td>
                <td style="width: 30%;" class="card-description">
                    <input id="income7" class="typeahead" type="text" name="ssn">
                </td>
            </tr>



        </table>
        {{-- income part end --}}
        
       
         
        </div>
        {{-- table response end --}}

        {{-- expense part --}}

        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part II</h5></div>
            <div class="col-sm-9"><h5>Expenses.</h5> 
            </div>
        </div>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description">8 </td>
                <td style="width: 60%;" class="card-description">Advertising</td>
                <td style="width: 5%;" class="card-description"> 8</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex8" class="typeahead" type="number" name="Advertising" value="{{$Advertising}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">9 </td>
                <td style="width: 60%;" class="card-description">Car and truck expenses (see instructions)</td>
                <td style="width: 5%;" class="card-description"> 9</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="ssn" value="{{$Car}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">10 </td>
                <td style="width: 60%;" class="card-description">Commissions and fees .</td>
                <td style="width: 5%;" class="card-description"> 10</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="ssn" value="{{$Commission}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">11 </td>
                <td style="width: 60%;" class="card-description">Contract labor (see instructions)</td>
                <td style="width: 5%;" class="card-description"> 11</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Contract}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">12 </td>
                <td style="width: 60%;" class="card-description">Depletion</td>
                <td style="width: 5%;" class="card-description"> 12</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Depletion}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">13 </td>
                <td style="width: 60%;" class="card-description">Depreciation and section 179
                    expense
                    deduction <br>(notincluded in Part III) (see instructions)</td>
                <td style="width: 5%;" class="card-description"> 13</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Depreciation}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">14 </td>
                <td style="width: 60%;" class="card-description">Employee benefit programs
                    (other than on line 19)</td>
                <td style="width: 5%;" class="card-description"> 14</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Employee}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">15 </td>
                <td style="width: 60%;" class="card-description">Insurance (other than health)</td>
                <td style="width: 5%;" class="card-description"> 15</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Insurance}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">16 </td>
                <td style="width: 60%;" class="card-description">Interest (see instructions):</td>
                <td style="width: 5%;" class="card-description"> 16</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Interest}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">16 a </td>
                <td style="width: 60%;" class="card-description">Mortgage (paid to banks, etc.)</td>
                <td style="width: 5%;" class="card-description"> 16 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Mortgage}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">16 b </td>
                <td style="width: 60%;" class="card-description">Other</td>
                <td style="width: 5%;" class="card-description"> 16 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">17 </td>
                <td style="width: 60%;" class="card-description">Legal and professional services</td>
                <td style="width: 5%;" class="card-description"> 17</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Legal}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">18 </td>
                <td style="width: 60%;" class="card-description">Office expense (see instructions) .</td>
                <td style="width: 5%;" class="card-description"> 18</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Office}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">19 </td>
                <td style="width: 60%;" class="card-description">Pension and profit-sharing plans .</td>
                <td style="width: 5%;" class="card-description"> 19</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Pension}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">20 </td>
                <td style="width: 60%;" class="card-description">Rent or lease (see instructions):</td>
                <td style="width: 5%;" class="card-description"> 20</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">20 a </td>
                <td style="width: 60%;" class="card-description">Vehicles, machinery, and equipment</td>
                <td style="width: 5%;" class="card-description"> 20 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Vehicles1}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">20 b </td>
                <td style="width: 60%;" class="card-description">Other business property</td>
                <td style="width: 5%;" class="card-description"> 20 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Otherbus}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">21 </td>
                <td style="width: 60%;" class="card-description">Repairs and maintenance</td>
                <td style="width: 5%;" class="card-description"> 21</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Repair}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">22 </td>
                <td style="width: 60%;" class="card-description">Supplies (not included in Part III)</td>
                <td style="width: 5%;" class="card-description"> 22</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">23 </td>
                <td style="width: 60%;" class="card-description">Taxes and licenses</td>
                <td style="width: 5%;" class="card-description"> 23</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Taxes}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 </td>
                <td style="width: 60%;" class="card-description">Travel and meals:</td>
                <td style="width: 5%;" class="card-description"> 24</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Travel + $Meals}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 a </td>
                <td style="width: 60%;" class="card-description">Travel</td>
                <td style="width: 5%;" class="card-description"> 24 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Travel}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 b </td>
                <td style="width: 60%;" class="card-description">Deductible meals (see instructions)</td>
                <td style="width: 5%;" class="card-description"> 24 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Deductible}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">25</td>
                <td style="width: 60%;" class="card-description">Utilities</td>
                <td style="width: 5%;" class="card-description"> 25</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Utilities}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">26</td>
                <td style="width: 60%;" class="card-description">Wages (less employment credits)</td>
                <td style="width: 5%;" class="card-description"> 26</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$Wages}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">27 a</td>
                <td style="width: 60%;" class="card-description">Other expenses (from line 48)</td>
                <td style="width: 5%;" class="card-description"> 27 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn" value="{{$OtherExpenses}}">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">27 b</td>
                <td style="width: 60%;" class="card-description">Energy efficient commercial bldgs
                    deduction (attach Form 7205)</td>
                <td style="width: 5%;" class="card-description"> 27 b</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex27b" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">28</td>
                <td style="width: 60%;" class="card-description">Total expenses before expenses for business use of home. Add lines 8 through 27b</td>
                <td style="width: 5%;" class="card-description"> 28</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex28" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">29</td>
                <td style="width: 60%;" class="card-description">Tentative profit or (loss). Subtract line 28 from line 7</td>
                <td style="width: 5%;" class="card-description"> 29</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex29" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">30</td>
                <td style="width: 60%;" class="card-description">Expenses for business use of your home. Do not report these
                    <br> expenses elsewhere. Attach Form 8829
                    unless using the simplified method. See instructions.</td>
                <td style="width: 5%;" class="card-description"></td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex30" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">30 a</td>
                <td style="width: 60%;" class="card-description">Simplified method filers only: Enter the total 
                    square footage of (a) your home:</td>
                <td style="width: 5%;" class="card-description"> 30 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">30 b</td>
                <td style="width: 60%;" class="card-description">and (b) the part of your home used for business:</td>
                <td style="width: 5%;" class="card-description"> 30 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">30 c</td>
                <td style="width: 60%;" class="card-description">Use the Simplified Method Worksheet in the instructions 
                    to figure the amount to enter on line 30</td>
                <td style="width: 5%;" class="card-description"> 30 c</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">31</td>
                <td style="width: 60%;" class="card-description">
                   <b>Net profit or (loss). Subtract line 30 from line 29.</b>  <br>
                    • If a profit, enter on both Schedule 1 (Form 1040), line 3, and on Schedule SE, line 2. (If you <br>
                    checked the box on line 1, see instructions.) Estates and trusts, enter on Form 1041, line 3. <br>
                    • If a loss, you must go to line 32.
                </td>
                <td style="width: 5%;" class="card-description"> 31</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex31" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">32</td>
                <td style="width: 60%;" class="card-description">
                <b>If you have a loss, check the box that describes your investment in this activity. 
                    See instructions.</b> <br>
                </td>
                <td style="width: 5%;" class="card-description"> </td>
                <td style="width: 30%;" class="card-description">
                    {{-- <input class="typeahead" type="text" name="ssn"> --}}
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">32 a</td>
                <td style="width: 60%;" class="card-description">
                • If you checked 32a, enter the loss on both Schedule 1 (Form 1040), line 3, and on Schedule <br>
                SE, line 2. (If you checked the box on line 1, see the line 31 instructions.) Estates and trusts, enter on <br>
                Form 1041, line 3. <br>
                </td>
                <td style="width: 5%;" class="card-description"> 32 a</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="name">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                   </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">32 b</td>
                <td style="width: 60%;" class="card-description">
                    • If you checked 32b, you must attach Form 6198. Your loss may be limited.
                </td>
                <td style="width: 5%;" class="card-description"> 32 b</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="name">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                </td>
            </tr>

        </table>

        {{-- Cost of Goods Sold part --}}
        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part III</h5></div>
            <div class="col-sm-9"><h5>Cost of Goods Sold (see instructions)</h5> 
            </div>
        </div>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description">33</td>
                <td style="width: 70%;" class="card-description">Method(s) used to
                    value closing inventory:</td>
                <td style="width: 5%;" class="card-description"> 33</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Cost">Cost</option>
                        <option value="Lower of cost or market">Lower of cost or market</option>
                        <option value="Other (attach explanation)">Other (attach explanation)</option>

                </select>
                          </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">34</td>
                <td style="width: 60%;" class="card-description">
                    Was there any change in determining quantities, costs, <br> or valuations between opening and closing inventory?
                    If “Yes,” attach explanation
                </td>
                <td style="width: 5%;" class="card-description"> 34</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">35</td>
                <td style="width: 60%;" class="card-description">
                    Inventory at beginning of year. If different from last year’s 
                    closing inventory, attach explanation
                </td>
                <td style="width: 5%;" class="card-description"> 35</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex35" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">36</td>
                <td style="width: 60%;" class="card-description">
                    Purchases less cost of items withdrawn for personal use
                </td>
                <td style="width: 5%;" class="card-description"> 36</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex36" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">37</td>
                <td style="width: 60%;" class="card-description">
                    Cost of labor. Do not include any amounts paid to yourself
                </td>
                <td style="width: 5%;" class="card-description"> 37</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex37" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">38</td>
                <td style="width: 60%;" class="card-description">
                    Materials and supplies
                </td>
                <td style="width: 5%;" class="card-description"> 38</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex38" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">39</td>
                <td style="width: 60%;" class="card-description">
                    Other costs
                </td>
                <td style="width: 5%;" class="card-description"> 39</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex39" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">40</td>
                <td style="width: 60%;" class="card-description">
                    Add lines 35 through 39
                </td>
                <td style="width: 5%;" class="card-description"> 40</td>
                <td style="width: 30%;" class="card-description">
                    <input id="ex40" class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">41</td>
                <td style="width: 60%;" class="card-description">
                    Inventory at end of year
                </td>
                <td style="width: 5%;" class="card-description"> 41</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">42</td>
                <td style="width: 60%;" class="card-description">
                    Cost of goods sold. Subtract line 41 from line 40. 
                    Enter the result here and on line 4
                </td>
                <td style="width: 5%;" class="card-description"> 42</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>
          
        </table>

        {{-- Vehicle part 4 --}}
        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part IV</h5></div>
            <div class="col-sm-9">Information on Your Vehicle. Complete this part only if you are claiming car
                <br> or truck expenses on line 9 and
                are not required to file Form 4562 for this business. <br> See the instructions for line 13 to find out if you must file
                Form 4562.
            </div>
        </div>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description">43</td>
                <td style="width: 70%;" class="card-description">
                    When did you place your vehicle in service for business purposes? (month/day/year)
                </td>
                <td style="width: 5%;" class="card-description"> 43</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="date" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">44</td>
                <td style="width: 60%;" class="card-description">
                    Of the total number of miles you drove your vehicle during 2023, <br>
                    enter the number of miles you used your vehicle for:                </td>
                <td style="width: 5%;" class="card-description"> 44</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="text" name="ssn">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">45</td>
                <td style="width: 70%;" class="card-description">
                    Was your vehicle available for personal use during off-duty hours?
                </td>
                <td style="width: 5%;" class="card-description"> 45</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">46</td>
                <td style="width: 70%;" class="card-description">
                    Do you (or your spouse) have another vehicle available for personal use?                </td>
                <td style="width: 5%;" class="card-description"> 46</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">47 a</td>
                <td style="width: 70%;" class="card-description">
                    Do you have evidence to support your deduction?
                <td style="width: 5%;" class="card-description"> 47 a</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">47 b</td>
                <td style="width: 70%;" class="card-description">
                    If “Yes,” is the evidence written?
                <td style="width: 5%;" class="card-description"> 47 b</td>
                <td style="width: 30%;" class="card-description">
                    <select class="typeahead form-control"  name="BusinessForm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                </td>
            </tr>

        </table>

            {{-- Other Expenses. part 5 --}}
            <br>
            <div class="row table-success" >
                <div class="col-sm-1"> <h5>Part V</h5></div>
                <div class="col-sm-11">Other Expenses. List below business expenses not 
                    included on lines 8–26, line 27b, or line 30.
                </div>
            </div>

            <table class="table table-bordered">

                <tr>
                    <td style="width: 5%;" class="card-description">48</td>
                    <td style="width: 70%;" class="card-description">
                        <input class="typeahead" type="text" name="ssn">
                    </td>
                    <td style="width: 5%;" class="card-description"> 48</td>
                    <td style="width: 30%;" class="card-description">
                        <input class="typeahead" type="text" name="ssn">
                    </td>
                </tr>

                <tr>
                    <td style="width: 5%;" class="card-description">49</td>
                    <td style="width: 70%;" class="card-description">
                        <input class="typeahead" type="text" name="ssn">
                    </td>
                    <td style="width: 5%;" class="card-description"> 49</td>
                    <td style="width: 30%;" class="card-description">
                        <input class="typeahead" type="text" name="ssn">
                    </td>
                </tr>

                <tr>
                    <td style="width: 5%;" class="card-description">50</td>
                    <td style="width: 70%;" class="card-description">
                        <input class="typeahead" type="text" name="ssn">
                    </td>
                    <td style="width: 5%;" class="card-description"> 50</td>
                    <td style="width: 30%;" class="card-description">
                        <input class="typeahead" type="text" name="ssn">
                    </td>
                </tr>

            </table>



      </div> </div> </div>

</div>

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- jQuery script for dynamic calculations -->

<!-- jQuery script for dynamic calculations -->
<script>
    $(document).ready(function () {
        // Function to calculate line 3
        function calculateLine3() {
            var line1 = parseFloat($('#income1').val()) || 0;
            var line2 = parseFloat($('#income2').val()) || 0;
            var line3 = line1 - line2;
            $('#income3').val(line3.toFixed(2));
            // Recalculate Line 5 and Line 7 when Line 3 changes
            calculateLine5();
        }

        // Function to calculate line 5
        function calculateLine5() {
            var line3 = parseFloat($('#income3').val()) || 0;
            var line4 = parseFloat($('#income4').val()) || 0;
            var line5 = line3 - line4;
            $('#income5').val(line5.toFixed(2));
            calculateLine7();
        }

        // Function to calculate line 7
        function calculateLine7() {
            var line5 = parseFloat($('#income5').val()) || 0;
            var line6 = parseFloat($('#income6').val()) || 0;
            var line7 = line5 + line6;
            $('#income7').val(line7.toFixed(2));
            // Recalculate Line 28, Line 29, and Line 31 when Line 7 changes
            calculateLine29();
            calculateLine31();
        }

        // Function to calculate line 28
        function calculateLine28() {
            var line8 = parseFloat($('#ex8').val()) || 0;
            var line27b = parseFloat($('#ex27b').val()) || 0;
            var line28 = line8 + line27b;
            $('#ex28').val(line28.toFixed(2));
            calculateLine29();

        }

        // Function to calculate line 29
        function calculateLine29() {
            var line7 = parseFloat($('#income7').val()) || 0;
            var line28 = parseFloat($('#ex28').val()) || 0;
            var line29 = line7 - line28;
            $('#ex29').val(line29.toFixed(2));
        }

        // Function to calculate line 31
        function calculateLine31() {
            var line30 = parseFloat($('#ex30').val()) || 0;
            var line29 = parseFloat($('#ex29').val()) || 0;
            var line31 = line29 - line30;
            $('#ex31').val(line31.toFixed(2));
        }

        // Function to calculate line 40
        function calculateLine40() {
            var line35 = parseFloat($('#ex35').val()) || 0;
            var line36 = parseFloat($('#ex36').val()) || 0;
            var line37 = parseFloat($('#ex37').val()) || 0;
            var line38 = parseFloat($('#ex38').val()) || 0;
            var line39 = parseFloat($('#ex39').val()) || 0;

            var line40 = line35 + line36 + line37 + line38 + line39;

            $('#ex40').val(line40.toFixed(2));
        }

        // Attach event listeners to inputs
        $('#income1, #income2').on('input', calculateLine3);
        $('#income3, #income4').on('input', calculateLine5);
        $('#income5, #income6').on('input', calculateLine7);
        $('#ex8, #ex27b').on('input', calculateLine28);
        $('#ex28').on('input', calculateLine29);
        $('#ex30').on('input', calculateLine31);
        $('#ex35, #ex36, #ex37, #ex38, #ex39').on('input', calculateLine40);

        // Initial calculations
        calculateLine3();
        calculateLine5();
        calculateLine7();
        calculateLine28();
        calculateLine29();
        calculateLine31();
        calculateLine40();
    });
</script>






@endsection

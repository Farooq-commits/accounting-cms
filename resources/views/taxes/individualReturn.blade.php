@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

  <!-- Body start  -->

 

  <div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        {{-- table responsive --}}
        <div class="table-responsive" style="overflow-x: hidden; overflow-y: hidden;">

        <table class="table table-bordered">

            <tr>
                <td style="width: 25%;" class="card-description">(Form 1040) </td>
                <td style="width: 50%;"  ><h4 class="card-title"><br> U.S. Individual Income Tax Return </h4></td>
                <td style="width: 25%;" class="card-description"><br> 2024 <br></td>
                <td>OMB No. 1545-0074</td>
                <td>IRS Use Only—Do not write or staple in this space</td>

            </tr>
        </table>
        {{-- header end --}}


        <table class="table table-bordered">

            <tr>
                <td  class="card-description">For the year Jan. 1–Dec. 31, 2023, or other <br> tax year beginning </td>
                <td  >  <input class="typeahead" type="number" name="name"> </td>

                <td  class="card-description"><br> 2023, ending <br></td>
                <td><input class="typeahead" type="number" name="name"></td>
                <td>20</td>
                <td><input class="typeahead" type="number" name="name"></td>
                <td>See separate instructions.</td>
            </tr>
        </table>

        <table class="table table-bordered">

          <thead>
           <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
           </tr>
          </thead>

            <tr>
                <td colspan="2" class="card-description">Your first name and middle initial
                    <input class="typeahead" type="number" name="name">
                </td>
                <td colspan="3" class="card-description">Last name 
                    <input class="typeahead" type="number" name="name">
                 </td>
                <td colspan="2" class="card-description">Your social security number
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td colspan="2" class="card-description">If joint return, spouse’s first <br> name and middle initial
                    <input class="typeahead" type="number" name="name">
                </td>
                <td colspan="3" class="card-description">Last name 
                    <input class="typeahead" type="number" name="name">
                 </td>
                <td colspan="2" class="card-description">Spouse’s social security number
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td colspan="4" class="card-description">Home address (number and street). If you have a P.O. box, see instructions.
                    <input class="typeahead" type="number" name="name">
                </td>
                <td colspan="1" class="card-description">Apt. no.
                    <input class="typeahead" type="number" name="name">
                 </td>
                <td colspan="2" class="card-description"><b>Presidential Election Campaign</b>
                    {{-- <input class="typeahead" type="number" name="name"> --}}
                </td>
            </tr>

            <tr>
                <td colspan="3" class="card-description">City, town, or post office. If you have a <br> foreign address, also complete spaces below.
                    <input class="typeahead" type="number" name="name">
                </td>
                <td colspan="1" class="card-description">State
                    <input class="typeahead" type="number" name="name">
                 </td>
                 <td colspan="1" class="card-description">ZIP code
                    <input class="typeahead" type="number" name="name">
                 </td>
                <td colspan="2" class="card-description">Check here if you, or your <br>
                    spouse if filing jointly, want $3 <br>
                    to go to this fund. Checking a <br>
                    box below will not change <br>
                    your tax or refund.
                </td>
            </tr>

            <tr>
                <td colspan="3" class="card-description">Foreign country name
                    <input class="typeahead" type="number" name="name">
                </td>
                <td colspan="1" class="card-description">Foreign province/state/county
                    <input class="typeahead" type="number" name="name">
                 </td>
                 <td colspan="1" class="card-description">Foreign postal code
                    <input class="typeahead" type="number" name="name">
                 </td>
                 
                <td colspan="2" class="card-description">
                    <select class="typeahead form-control"  name="name">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                </td>
            </tr>


        </table>

      <table class="table-bordered">

        <tr>
            <td  class="card-description"><b>Filing Status</b></td>
            <td  class="card-description">If you checked the MFS box, enter the name of your spouse.  If you checked the HOH<br> or QSS box, enter the child’s name if the
                qualifying person is a child but not your dependent: <br>
                <input class="typeahead" type="number" name="name">

            </td>
            <td style="width: 25%;" class="card-description"> <select class="typeahead form-control"  name="name">
                <option value="Single">Single</option>
                <option value="Married filing jointly (even if only one had income)">Married filing jointly (even if only one had income)</option>
                <option value="Married filing separately (MFS)">Married filing separately (MFS)</option>
                <option value="Qualifying surviving spouse (QSS)">Qualifying surviving spouse (QSS)</option>
                <option value="Head of household (HOH)">Head of household (HOH)</option>
             </select></td>
        </tr>

        <tr>
            <td  class="card-description"><b>Digital Assets</b></td>
            <td  class="card-description">At any time during 2023, did you: (a) receive (as a reward, award, or payment for<br> property or services); or (b) sell,
                exchange, or otherwise dispose of a digital asset (or a financial interest in a digital asset)? (See instructions.) 
                <input class="typeahead" type="number" name="name">

            </td>
            <td  class="card-description"> <select class="typeahead form-control"  name="name">
                <option value="Yes">Yes</option>
                <option value="No">No</option>
             </select></td>
        </tr>

        <tr>
            <td  class="card-description"><b>Standard Deduction</b></td>
            <td  class="card-description">Someone can claim:</td>
            <td  class="card-description"> <select class="typeahead form-control"  name="name">
                <option value="You as a dependent">You as a dependent</option>
                <option value="Your spouse as a dependent">Your spouse as a dependent</option>
                <option value="Spouse itemizes on a separate return or you were a dual-status alien">Spouse itemizes on a separate return or you were a dual-status alien</option>
             </select></td>
        </tr>

       
        
      </table>

      <table class="table-bordered">

        <tr>
            <td style="width: 25%;"  class="card-description">Age/Blindness You:  </td>
            <td style="width: 25%;">  <select class="typeahead form-control"  name="name">
                <option value="Were born before January 2, 1959">Were born before January 2, 1959</option>
                <option value="Are blind">Are blind</option>
             </select>
            </td>
            <td style="width: 25%;" class="card-description">Spouse:</td>
            <td style="width: 25%;"  class="card-description"> 
                <select class="typeahead form-control"  name="name">
                <option value="Was born before January 2, 1959">Was born before January 2, 1959</option>
                <option value="Is blind">Is blind</option>
             </select>
            </td>
        </tr>

      </table>

      <br>
      <p> <b> Dependents</b></p>
      <p class="card-description">If more than four dependents, see instructions and check here</p>

      <select class="typeahead form-control"  name="name">
        <option value="Yes">Yes</option> 
        <option value="No" selected>No</option>
     </select>

      <table class="table-bordered">
        <thead>
            <tr>
                <th class="card-description">First name</th>
                <th class="card-description">Last name</th>
                <th class="card-description">Social security number</th>
                <th class="card-description">Relationship to you</th>
                <th class="card-description">Child tax credit</th>
                <th class="card-description">Credit for other dependents</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
            </tr>

            <tr>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
            </tr>

            <tr>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
            </tr>

            <tr>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="text" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
                <td><input class="typeahead" type="number" name="name"></td>
            </tr>

        </tbody>
      </table>

      <br>
      <p> <b> Income</b></p>
      <p class="card-description">Attach Form(s) W-2 here. Also attach Forms W-2G and 1099-R if tax was withheld</p>

      <table class="table-bordered">

        <tr>
            <td style="width: 5%;" class="card-description"> 1 a </td>
            <td style="width: 70%;" class="card-description">
                Total amount from Form(s) W-2, box 1 (see instructions) 
             </td>
            <td style="width: 5%;" class="card-description"> 1 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="number" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 b </td>
            <td style="width: 70%;" class="card-description">
                Household employee wages not reported on Form(s) W-2 
             </td>
            <td style="width: 5%;" class="card-description"> 1 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="number" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 c </td>
            <td style="width: 70%;" class="card-description">
                Tip income not reported on line 1a (see instructions) 
             </td>
            <td style="width: 5%;" class="card-description"> 1 c</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="number" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 d </td>
            <td style="width: 70%;" class="card-description">
                Medicaid waiver payments not reported on Form(s) W-2 (see instructions) 
             </td>
            <td style="width: 5%;" class="card-description"> 1 d</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 e </td>
            <td style="width: 70%;" class="card-description">
                Taxable dependent care benefits from Form 2441, line 26
             </td>
            <td style="width: 5%;" class="card-description"> 1 e</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 f </td>
            <td style="width: 70%;" class="card-description">
                Employer-provided adoption benefits from Form 8839, line 29
             </td>
            <td style="width: 5%;" class="card-description"> 1 f</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 g </td>
            <td style="width: 70%;" class="card-description">
                Wages from Form 8919, line 6
             </td>
            <td style="width: 5%;" class="card-description"> 1 g</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 i </td>
            <td style="width: 70%;" class="card-description">
                Other earned income (see instructions)
             </td>
            <td style="width: 5%;" class="card-description"> 1 i</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 1 z </td>
            <td style="width: 70%;" class="card-description">
                Add lines 1a through 1h
             </td>
            <td style="width: 5%;" class="card-description"> 1 z</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 2 a </td>
            <td style="width: 70%;" class="card-description">
                Tax-exempt interest
             </td>
            <td style="width: 5%;" class="card-description"> 2 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 2 b </td>
            <td style="width: 70%;" class="card-description">
                Taxable interest
             </td>
            <td style="width: 5%;" class="card-description"> 2 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 3 a </td>
            <td style="width: 70%;" class="card-description">
                Qualified dividends
             </td>
            <td style="width: 5%;" class="card-description"> 3 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 3 b </td>
            <td style="width: 70%;" class="card-description">
                Ordinary dividends
             </td>
            <td style="width: 5%;" class="card-description"> 3 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 4 a </td>
            <td style="width: 70%;" class="card-description">
                IRA distributions
             </td>
            <td style="width: 5%;" class="card-description"> 4 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 4 b </td>
            <td style="width: 70%;" class="card-description">
                Taxable amount
             </td>
            <td style="width: 5%;" class="card-description"> 4 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 5 a </td>
            <td style="width: 70%;" class="card-description">
                Pensions and annuities
             </td>
            <td style="width: 5%;" class="card-description"> 5 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 5 b </td>
            <td style="width: 70%;" class="card-description">
                Taxable amount
             </td>
            <td style="width: 5%;" class="card-description"> 5 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 6 a </td>
            <td style="width: 70%;" class="card-description">
                Social security benefits
             </td>
            <td style="width: 5%;" class="card-description"> 6 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 6 b </td>
            <td style="width: 70%;" class="card-description">
                Taxable amount
             </td>
            <td style="width: 5%;" class="card-description"> 6 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 6 c </td>
            <td style="width: 70%;" class="card-description">
                If you elect to use the lump-sum election method, check here (see instructions)
             </td>
            <td style="width: 5%;" class="card-description"> 6 c</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 7  </td>
            <td style="width: 70%;" class="card-description">
                Capital gain or (loss). Attach Schedule D if required. If not required, check here
             </td>
            <td style="width: 5%;" class="card-description"> 7 </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 8 </td>
            <td style="width: 70%;" class="card-description">
                Additional income from Schedule 1, line 10
             </td>
            <td style="width: 5%;" class="card-description"> 8</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 9 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 1z, 2b, 3b, 4b, 5b, 6b, 7, and 8. This is your total income
             </td>
            <td style="width: 5%;" class="card-description"> 9</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 10 </td>
            <td style="width: 70%;" class="card-description">
                Adjustments to income from Schedule 1, line 26
             </td>
            <td style="width: 5%;" class="card-description"> 10</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 11 </td>
            <td style="width: 70%;" class="card-description">
                Subtract line 10 from line 9. This is your adjusted gross income
             </td>
            <td style="width: 5%;" class="card-description"> 11</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 12 </td>
            <td style="width: 70%;" class="card-description">
                Standard deduction or itemized deductions (from Schedule A)
             </td>
            <td style="width: 5%;" class="card-description"> 12</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 13 </td>
            <td style="width: 70%;" class="card-description">
                Qualified business income deduction from Form 8995 or Form 8995-A
             </td>
            <td style="width: 5%;" class="card-description"> 13</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 14 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 12 and 13
             </td>
            <td style="width: 5%;" class="card-description"> 14</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 15 </td>
            <td style="width: 70%;" class="card-description">
                Subtract line 14 from line 11. If zero or less, enter -0-. This is your taxable income
             </td>
            <td style="width: 5%;" class="card-description"> 15</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

      </table>

      <br>
      <p> <b> Tax and Credits</b></p>
      {{-- <p class="card-description">Tax (see instructions). Check if any from Form(s):</p> --}}

      <table class="table-bordered">

        {{-- fix later --}}
        <tr>
            <td style="width: 5%;" class="card-description"> 16 </td>
            <td style="width: 70%;" class="card-description">
                Tax (see instructions). Check if any from Form(s) 1. 8814 , 2. 4972
             </td>
            <td style="width: 5%;" class="card-description"> 16</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 17 </td>
            <td style="width: 70%;" class="card-description">
                Amount from Schedule 2, line 3
             </td>
            <td style="width: 5%;" class="card-description"> 17</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 18 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 16 and 17
             </td>
            <td style="width: 5%;" class="card-description"> 18</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 19 </td>
            <td style="width: 70%;" class="card-description">
                Child tax credit or credit for other dependents from Schedule 8812
             </td>
            <td style="width: 5%;" class="card-description"> 19</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 20 </td>
            <td style="width: 70%;" class="card-description">
                Amount from Schedule 3, line 8
             </td>
            <td style="width: 5%;" class="card-description"> 20</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 21 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 19 and 20
             </td>
            <td style="width: 5%;" class="card-description"> 21</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 22 </td>
            <td style="width: 70%;" class="card-description">
                Subtract line 21 from line 18. If zero or less, enter -0-
             </td>
            <td style="width: 5%;" class="card-description"> 22</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 23 </td>
            <td style="width: 70%;" class="card-description">
                Other taxes, including self-employment tax, from Schedule 2, line 21
             </td>
            <td style="width: 5%;" class="card-description"> 23</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 24 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 22 and 23. This is your total tax
             </td>
            <td style="width: 5%;" class="card-description"> 24</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

      </table>

      <br>
      <p> <b> Payments</b></p>

      <table class="table-bordered">

        <tr>
            <td style="width: 5%;" class="card-description"> 25 </td>
            <td style="width: 70%;" class="card-description">
                Federal income tax withheld from:
             </td>
            <td style="width: 5%;" class="card-description"> 25</td>
            <td style="width: 30%;" class="card-description">
                {{-- <input class="typeahead" type="text" name="name"> --}}
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 25 a </td>
            <td style="width: 70%;" class="card-description">
                Form(s) W-2
             </td>
            <td style="width: 5%;" class="card-description"> 25 a</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 25 b </td>
            <td style="width: 70%;" class="card-description">
                Form(s) 1099
             </td>
            <td style="width: 5%;" class="card-description"> 25 b</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 25 c </td>
            <td style="width: 70%;" class="card-description">
                Other forms (see instructions)
             </td>
            <td style="width: 5%;" class="card-description"> 25 c</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 25 d </td>
            <td style="width: 70%;" class="card-description">
                Add lines 25a through 25c
             </td>
            <td style="width: 5%;" class="card-description"> 25 d</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 26 </td>
            <td style="width: 70%;" class="card-description">
                2023 estimated tax payments and amount applied from 2022 return
             </td>
            <td style="width: 5%;" class="card-description"> 26</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 27 </td>
            <td style="width: 70%;" class="card-description">
                Earned income credit (EIC)
             </td>
            <td style="width: 5%;" class="card-description"> 27</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 28 </td>
            <td style="width: 70%;" class="card-description">
                Additional child tax credit from Schedule 8812
             </td>
            <td style="width: 5%;" class="card-description"> 28</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 29 </td>
            <td style="width: 70%;" class="card-description">
                American opportunity credit from Form 8863, line 8
             </td>
            <td style="width: 5%;" class="card-description"> 29</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 30 </td>
            <td style="width: 70%;" class="card-description">
                Reserved for future use
             </td>
            <td style="width: 5%;" class="card-description"> 30</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 31 </td>
            <td style="width: 70%;" class="card-description">
                Amount from Schedule 3, line 15
             </td>
            <td style="width: 5%;" class="card-description"> 31</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 32 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 27, 28, 29, and 31. These are your total other payments and refundable credits
             </td>
            <td style="width: 5%;" class="card-description"> 32</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 33 </td>
            <td style="width: 70%;" class="card-description">
                Add lines 25d, 26, and 32. These are your total payments
             </td>
            <td style="width: 5%;" class="card-description"> 33</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>


      </table>

      <br>
      <p> <b> Refund</b></p>

      <table class="table-bordered">

        <tr>
            <td style="width: 5%;" class="card-description"> 34 </td>
            <td style="width: 70%;" class="card-description">
                If line 33 is more than line 24, subtract line 24 from line 33. This is the amount you overpaid
             </td>
            <td style="width: 5%;" class="card-description"> 34</td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 35 a </td>
            <td style="width: 70%;" class="card-description">
                Amount of line 34 you want refunded to you. If Form 8888 is attached, check here
             </td>
            <td style="width: 5%;" class="card-description"> 35 a </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 35 b </td>
            <td style="width: 70%;" class="card-description">
                Routing number
             </td>
            <td style="width: 5%;" class="card-description"> 35 b </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 35 c </td>
            <td style="width: 70%;" class="card-description">
                Type:
             </td>
            <td style="width: 5%;" class="card-description"> 35 c </td>
            <td style="width: 30%;" class="card-description">
                <select class="typeahead form-control"  name="name">
                    <option value="Checking">Checking</option>
                    <option value="Savings">Savings</option>
                 </select>
               </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 35 d </td>
            <td style="width: 70%;" class="card-description">
                Account number
             </td>
            <td style="width: 5%;" class="card-description"> 35 d </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 36 </td>
            <td style="width: 70%;" class="card-description">
                Amount of line 34 you want applied to your 2024 estimated tax
             </td>
            <td style="width: 5%;" class="card-description"> 36 </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>
        
      </table>

      <br>
      <p> <b> Amount You Owe</b></p>

      <table class="table-bordered">

        <tr>
            <td style="width: 5%;" class="card-description"> 37 </td>
            <td style="width: 70%;" class="card-description">
                Subtract line 33 from line 24. This is the amount you owe. <br>
                For details on how to pay, go to www.irs.gov/Payments or see instructions
             </td>
            <td style="width: 5%;" class="card-description"> 37 </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 5%;" class="card-description"> 38 </td>
            <td style="width: 70%;" class="card-description">
                Estimated tax penalty (see instructions)
             </td>
            <td style="width: 5%;" class="card-description"> 38 </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

      </table>

      <br>
      <p> <b> Third Party Designee</b></p>

      <table class="table-bordered">

        <tr>
            <td style="width: 80%;" class="card-description">
                Do you want to allow another person to discuss this return with the IRS? See instructions
             </td>
            <td style="width: 30%;" class="card-description">
                <select class="typeahead form-control"  name="name">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                 </select>
             </td>
        </tr>

        <tr>
            <td style="width: 80%;" class="card-description">
                Designee’s name
             </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 80%;" class="card-description">
                Phone no.
             </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 80%;" class="card-description">
                Personal identification number (PIN)
             </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

      </table>

      <br>
      <p> <b>Sign Here</b></p>
      <p>Under penalties of perjury, I declare that I have examined this return and accompanying schedules and statements, and to the best of my knowledge and
        belief, they are true, correct, and complete. Declaration of preparer (other than taxpayer) is based on all information of which preparer has any knowledge.</p>

      <table class="table-bordered">

        <tr>
            <td style="width: 20%;" class="card-description">
                Your signature 
                <input class="typeahead" type="text" name="name">
             </td>
            <td style="width: 20%;" class="card-description">Date
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 20%;" class="card-description">Spouse’s occupation
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 30%;" class="card-description">If the IRS sent you an Identity
                Protection PIN, enter it here
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 20%;" class="card-description">
                Spouse’s signature. If a joint return, both must sign.
                <input class="typeahead" type="text" name="name">
             </td>
            <td style="width: 20%;" class="card-description">Date
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 20%;" class="card-description">Spouse’s occupation
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 30%;" class="card-description">If the IRS sent your spouse an
                Identity Protection PIN, enter it here
                (see inst.)
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>

        <tr>
            <td style="width: 20%;" class="card-description">
                Phone no.
             </td>
            <td style="width: 20%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 20%;" class="card-description">Email address
            </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
        </tr>


      </table>

      <br>
      <p> <b>Paid Preparer  Use Only</b></p>

      <table class="table-bordered">

        <tr>
            <td style="width: 20%;" class="card-description">
                Preparer’s name
                <input class="typeahead" type="text" name="name">
             </td>
            <td style="width: 20%;" class="card-description">Preparer’s signature
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 20%;" class="card-description">Date
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 30%;" class="card-description">PTIN
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 30%;" class="card-description">Check if:
                <select class="typeahead form-control"  name="name">
                    <option value="Self-employed">Self-employed</option>
                    <option value="No">No</option>
                 </select>
              </td>
        </tr>

        <tr>
            <td style="width: 20%;" class="card-description">
                Firm’s name
             </td>
            <td style="width: 20%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 20%;" class="card-description">Phone no.
            </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
            <td></td>
        </tr>

        <tr>
            <td style="width: 20%;" class="card-description">
                Firm’s address
             </td>
            <td style="width: 20%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
            <td style="width: 20%;" class="card-description">Firm’s EIN
            </td>
            <td style="width: 30%;" class="card-description">
                <input class="typeahead" type="text" name="name">
            </td>
            <td></td>
        </tr>

      </table>


     </div>
                {{-- end --}}
    </div> </div> </div>

</div>
@endsection
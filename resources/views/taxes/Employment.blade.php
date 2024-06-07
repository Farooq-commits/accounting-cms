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
                <td style="width: 25%;" class="card-description">SCHEDULE SE(Form 1040) </td>
                <td style="width: 50%;"  ><h4 class="card-title">Self-Employment Tax<br> </h4></td>
                <td style="width: 25%;" class="card-description">OMB No. 1545-0074 <br> 2024 <br> Attachment
                    Sequence No. 17</td>
            </tr>
        </table>

        <table class="table table-bordered">
            <tr>
                <td style="width: 75%;" class="card-description">Name of person with self-employment income 
                    <input class="typeahead" type="text" name="name">
                     </td>
                <td style="width: 25%;" class="card-description"  >Social security number of person
                    with self-employment income
                    <input class="typeahead" type="text" name="name">
                </td>
            </tr>
        </table>

        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part I</h5></div>
            <div class="col-sm-9"><h5>Self-Employment Tax</h5></div>
        </div>

            <p>Note: If your only income subject to self-employment tax is church employee income, see instructions for how to report your income
            and the definition of church employee income.
          </p>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description">A </td>
                <td style="width: 60%;" class="card-description">If you are a minister, member of a religious order, or Christian <br> Science practitioner and you filed Form 4361, but you had
                   <br> $400 or more of other net earnings from self-employment, check here and continue with Part I </td>
                <td style="width: 5%;" class="card-description"> A</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 1 a </td>
                <td style="width: 60%;" class="card-description">Net farm profit or (loss) from Schedule F, 
                   <br> line 34, and farm partnerships, Schedule K-1 (Form 1065),
                    1a
                    box 14, code A </td>
                <td style="width: 5%;" class="card-description"> 1 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 1 b </td>
                <td style="width: 60%;" class="card-description">If you received social security retirement or disability benefits,
                    <br> enter the amount of Conservation Reserve
                    Program payments included on Schedule F, <br> line 4b, or listed on Schedule K-1 (Form 1065), box 20, code AQ 1b <br>
                    Skip line 2 if you use the nonfarm optional method in Part II. See instructions. </td>
                <td style="width: 5%;" class="card-description"> 1 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 2 </td>
                <td style="width: 60%;" class="card-description">
                    Net profit or (loss) from Schedule C, line 31; and Schedule K-1 (Form 1065), <br> box 14, code A (other than
                    farming). See instructions for other income to report <br> or if you are a minister or member of a religious order
                </td>
                <td style="width: 5%;" class="card-description"> 2</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 3 </td>
                <td style="width: 60%;" class="card-description">
                    Combine lines 1a, 1b, and 2
                </td>
                <td style="width: 5%;" class="card-description"> 3</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 4 a </td>
                <td style="width: 60%;" class="card-description">
                    If line 3 is more than zero, multiply line 3 by 92.35% (0.9235). <br> Otherwise, enter amount from line 3 .
                    Note: If line 4a is less than $400 <br> due to Conservation Reserve Program payments on line 1b, see instructions.                </td>
                <td style="width: 5%;" class="card-description"> 4 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 4 b </td>
                <td style="width: 60%;" class="card-description">
                    If you elect one or both of the optional methods, enter the total of lines 15 and 17 here
                 </td>
                <td style="width: 5%;" class="card-description"> 4 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 4 c </td>
                <td style="width: 60%;" class="card-description">
                    Combine lines 4a and 4b. If less than $400, stop; you don’t owe self-employment tax. <br> Exception: If
                    less than $400 and you had church employee income, enter -0- and continue       
                   </td>
                <td style="width: 5%;" class="card-description"> 4 c</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 5 a </td>
                <td style="width: 60%;" class="card-description">
                    Enter your church employee income from Form W-2. See instructions for
                    definition of church employee income                </td>
                <td style="width: 5%;" class="card-description"> 5 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 5 b </td>
                <td style="width: 60%;" class="card-description">
                    Multiply line 5a by 92.35% (0.9235). If less than $100, enter -0-
                  </td>
                <td style="width: 5%;" class="card-description"> 5 b </td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 6 </td>
                <td style="width: 60%;" class="card-description">
                    Add lines 4c and 5b                </td>
                <td style="width: 5%;" class="card-description"> 6</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 7 </td>
                <td style="width: 60%;" class="card-description">
                    Maximum amount of combined wages and self-employment earnings subject to social security tax or <br>
                    the 6.2% portion of the 7.65% railroad retirement (tier 1) tax for 2023
                 </td>
                <td style="width: 5%;" class="card-description"> 7</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 8 a </td>
                <td style="width: 60%;" class="card-description">
                    Total social security wages and tips (total of boxes 3 and 7 on Form(s) W-2) 
                    and railroad retirement <br> (tier 1) compensation. If $160,200 or more, skip lines 
                    8b through 10, and go to line 11
                      </td>
                <td style="width: 5%;" class="card-description"> 8 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 8 b </td>
                <td style="width: 60%;" class="card-description">
                    Unreported tips subject to social security tax from Form 4137, line 10
                      </td>
                <td style="width: 5%;" class="card-description"> 8 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 8 c </td>
                <td style="width: 60%;" class="card-description">
                    Wages subject to social security tax from Form 8919, line 10
               </td>
                <td style="width: 5%;" class="card-description"> 8 c</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 8 d </td>
                <td style="width: 60%;" class="card-description">
                    Add lines 8a, 8b, and 8c
              </td>
                <td style="width: 5%;" class="card-description"> 8 d</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 9 </td>
                <td style="width: 60%;" class="card-description">
                    Subtract line 8d from line 7. If zero or less, enter -0- here and on line 10 and go to line 11
                        </td>
                <td style="width: 5%;" class="card-description"> 9</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 10 </td>
                <td style="width: 60%;" class="card-description">
                    Multiply the smaller of line 6 or line 9 by 12.4% (0.124)
                   </td>
                <td style="width: 5%;" class="card-description"> 10</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 11 </td>
                <td style="width: 60%;" class="card-description">
                    Multiply line 6 by 2.9% (0.029)
                 </td>
                <td style="width: 5%;" class="card-description"> 11</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 12 </td>
                <td style="width: 60%;" class="card-description">
                    Self-employment tax. Add lines 10 and 11. Enter here and on Schedule 2 (Form 1040), line 4, or <br>
                    Form 1040-SS, Part I, line 3
               </td>
                <td style="width: 5%;" class="card-description"> 12</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 13 </td>
                <td style="width: 60%;" class="card-description">
                    Deduction for one-half of self-employment tax.
                    Multiply line 12 by 50% (0.50). <br> Enter here and on Schedule 1 (Form 1040),
                    line 15
                 </td>
                <td style="width: 5%;" class="card-description"> 13</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>


         </table>


         <br>
         <div class="row table-success" >
             <div class="col-sm-3"> <h5>Part II</h5></div>
             <div class="col-sm-9"><h5>Optional Methods To Figure Net Earnings</h5></div>
         </div>

         <table class="table table-bordered">

            <p>Farm Optional Method. You may use this method only if (a) your gross farm income1 wasn’t more than
                $9,840, or (b) your net farm profits2 were less than $7,103.</p>

            <tr>
                <td style="width: 5%;" class="card-description"> 14 </td>
                <td style="width: 60%;" class="card-description">
                    Maximum income for optional methods
                 </td>
                <td style="width: 5%;" class="card-description"> 14</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 15 </td>
                <td style="width: 60%;" class="card-description">
                    Enter the smaller of: two-thirds (2/3) of gross farm income1 (not less than zero) <br> or $6,560. Also, include
                    this amount on line 4b above
                </td>
                <td style="width: 5%;" class="card-description"> 15</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>


         </table>

         <br>
         <p>Nonfarm Optional Method. You may use this method only if (a) your net nonfarm profits3 were less than $7,103
            and also less than 72.189% of your gross nonfarm income,4 and (b) you had net earnings from self-employment
            of at least $400 in 2 of the prior 3 years. Caution: You may use this method no more than five times.
        </p>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description"> 16 </td>
                <td style="width: 60%;" class="card-description">
                    Subtract line 15 from line 14
                 </td>
                <td style="width: 5%;" class="card-description"> 16</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 17 </td>
                <td style="width: 60%;" class="card-description">
                    Enter the smaller of: two-thirds (2/3) of gross nonfarm income4 (not less than zero) or the amount on
                   <br> line 16. Also, include this amount on line 4b above
                </td>
                <td style="width: 5%;" class="card-description"> 17</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>


         </table>


        
</div> </div> </div>

</div>
@endsection
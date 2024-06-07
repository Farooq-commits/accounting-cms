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
                <td style="width: 25%;" class="card-description">SCHEDULE 1(Form 1040) </td>
                <td style="width: 50%;"  ><h4 class="card-title">Additional Income and Adjustments to Income </h4></td>
                <td style="width: 25%;" class="card-description">OMB No. 1545-0074 <br> 2024 <br> Attachment
                    Sequence No. 01</td>
            </tr>
        </table>


        <table class="table table-bordered">
            <tr>
                <td style="width: 75%;" class="card-description">Name(s) shown on Form 1040, 1040-SR, or 1040-NR
                    <input class="typeahead" type="text" name="name">
                     </td>
                <td style="width: 25%;" class="card-description"  >Your social security number
                    <input class="typeahead" type="text" name="name">
                </td>
            </tr>
        </table>


        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part I</h5></div>
            <div class="col-sm-9"><h5>Additional Income</h5></div>
        </div>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description"> 1 </td>
                <td style="width: 60%;" class="card-description">
                    Taxable refunds, credits, or offsets of state and local income taxes  </td>
                <td style="width: 5%;" class="card-description"> 1</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 2 a </td>
                <td style="width: 60%;" class="card-description">
                    Alimony received
                </td>
                <td style="width: 5%;" class="card-description"> 2 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 2 b </td>
                <td style="width: 60%;" class="card-description">
                    Date of original divorce or separation agreement (see instructions):
                                </td>
                <td style="width: 5%;" class="card-description"> 2 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 3 </td>
                <td style="width: 60%;" class="card-description">
                    Business income or (loss). Attach Schedule C
                </td>
                <td style="width: 5%;" class="card-description"> 3</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 4 </td>
                <td style="width: 60%;" class="card-description">
                    Other gains or (losses). Attach Form 4797
                </td>
                <td style="width: 5%;" class="card-description"> 4</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 5 </td>
                <td style="width: 60%;" class="card-description">
                    Rental real estate, royalties, partnerships, S corporations, trusts, etc. Attach Schedule E
                </td>
                <td style="width: 5%;" class="card-description"> 5</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 6 </td>
                <td style="width: 60%;" class="card-description">
                    Farm income or (loss). Attach Schedule F
                </td>
                <td style="width: 5%;" class="card-description"> 6</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 7 </td>
                <td style="width: 60%;" class="card-description">
                    Unemployment compensation
                </td>
                <td style="width: 5%;" class="card-description"> 7</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description"> 8 </td>
                <td style="width: 60%;" class="card-description">
                    Other income:
                </td>
                <td style="width: 5%;" class="card-description"> 8</td>
                <td style="width: 30%;" class="card-description">
                    {{-- <input class="typeahead" type="number" name="name"> --}}
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 a </td>
                <td style="width: 60%;" class="card-description">
                    Net operating loss
                </td>
                <td style="width: 5%;" class="card-description">8 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 b </td>
                <td style="width: 60%;" class="card-description">
                    Gambling
                </td>
                <td style="width: 5%;" class="card-description">8 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 c </td>
                <td style="width: 60%;" class="card-description">
                    Cancellation of debt
                </td>
                <td style="width: 5%;" class="card-description">8 c</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 d </td>
                <td style="width: 60%;" class="card-description">
                    Foreign earned income exclusion from Form 2555
                </td>
                <td style="width: 5%;" class="card-description">8 d</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 e </td>
                <td style="width: 60%;" class="card-description">
                    Income from Form 8853
                </td>
                <td style="width: 5%;" class="card-description">8 e</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 f </td>
                <td style="width: 60%;" class="card-description">
                    Income from Form 8889
                </td>
                <td style="width: 5%;" class="card-description">8 f</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 g </td>
                <td style="width: 60%;" class="card-description">
                    Alaska Permanent Fund dividends
                </td>
                <td style="width: 5%;" class="card-description">8 g</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 h </td>
                <td style="width: 60%;" class="card-description">
                    Jury duty pay
                </td>
                <td style="width: 5%;" class="card-description">8 h</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 i </td>
                <td style="width: 60%;" class="card-description">
                    Prizes and awards
                </td>
                <td style="width: 5%;" class="card-description">8 i</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 j </td>
                <td style="width: 60%;" class="card-description">
                    Activity not engaged in for profit income
                </td>
                <td style="width: 5%;" class="card-description">8 j</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 k </td>
                <td style="width: 60%;" class="card-description">
                    Stock options
                </td>
                <td style="width: 5%;" class="card-description">8 k</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 k </td>
                <td style="width: 60%;" class="card-description">
                    Income from the rental of personal property if you engaged in the rental <br>
                    for profit but were not in the business of renting such property
                </td>
                <td style="width: 5%;" class="card-description">8 k</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 m </td>
                <td style="width: 60%;" class="card-description">
                    Olympic and Paralympic medals and USOC prize money (see
                    instructions)
                </td>
                <td style="width: 5%;" class="card-description">8 m</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 n </td>
                <td style="width: 60%;" class="card-description">
                    Section 951(a) inclusion (see instructions)
                </td>
                <td style="width: 5%;" class="card-description">8 n</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 o </td>
                <td style="width: 60%;" class="card-description">
                    Section 951A(a) inclusion (see instructions)
                </td>
                <td style="width: 5%;" class="card-description">8 o</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 p </td>
                <td style="width: 60%;" class="card-description">
                    Section 461(l) excess business loss adjustment
                </td>
                <td style="width: 5%;" class="card-description">8 p</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 q </td>
                <td style="width: 60%;" class="card-description">
                    Taxable distributions from an ABLE account (see instructions)
                </td>
                <td style="width: 5%;" class="card-description">8 q</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 r </td>
                <td style="width: 60%;" class="card-description">
                    Scholarship and fellowship grants not reported on Form W-2
                </td>
                <td style="width: 5%;" class="card-description">8 r</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 s </td>
                <td style="width: 60%;" class="card-description">
                    Nontaxable amount of Medicaid waiver payments included on Form
                    1040, line 1a or 1d
                </td>
                <td style="width: 5%;" class="card-description">8 s</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 t </td>
                <td style="width: 60%;" class="card-description">
                    Pension or annuity from a nonqualifed deferred compensation plan or
                    a nongovernmental section 457 plan
                </td>
                <td style="width: 5%;" class="card-description">8 t</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 u </td>
                <td style="width: 60%;" class="card-description">
                    Wages earned while incarcerated
                </td>
                <td style="width: 5%;" class="card-description">8 u</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">8 z </td>
                <td style="width: 60%;" class="card-description">
                    Other income. List type and amount
                </td>
                <td style="width: 5%;" class="card-description">8 z</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">9 </td>
                <td style="width: 60%;" class="card-description">
                    Total other income. Add lines 8a through 8z
                </td>
                <td style="width: 5%;" class="card-description">9</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">10 </td>
                <td style="width: 60%;" class="card-description">
                    Combine lines 1 through 7 and 9. This is your additional income. <br> Enter here and on Form
                    1040, 1040-SR, or 1040-NR, line 8
                </td>
                <td style="width: 5%;" class="card-description">10</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>



        </table>


        <br>
        <div class="row table-success" >
            <div class="col-sm-3"> <h5>Part II</h5></div>
            <div class="col-sm-9"><h5>Adjustments to Income</h5></div>
        </div>

        <table class="table table-bordered">

            <tr>
                <td style="width: 5%;" class="card-description">11 </td>
                <td style="width: 60%;" class="card-description">
                    Educator expenses
                </td>
                <td style="width: 5%;" class="card-description">11</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">11 </td>
                <td style="width: 60%;" class="card-description">
                    Certain business expenses of reservists, performing artists, and fee-basis government <br>
                    officials. Attach Form 2106
                </td>
                <td style="width: 5%;" class="card-description">11</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">13 </td>
                <td style="width: 60%;" class="card-description">
                    Health savings account deduction. Attach Form 8889
                </td>
                <td style="width: 5%;" class="card-description">13</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">14 </td>
                <td style="width: 60%;" class="card-description">
                    Moving expenses for members of the Armed Forces. Attach Form 3903
                </td>
                <td style="width: 5%;" class="card-description">14</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">15 </td>
                <td style="width: 60%;" class="card-description">
                    Deductible part of self-employment tax. Attach Schedule SE
                </td>
                <td style="width: 5%;" class="card-description">15</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">16 </td>
                <td style="width: 60%;" class="card-description">
                    Self-employed SEP, SIMPLE, and qualified plans
                </td>
                <td style="width: 5%;" class="card-description">16</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">17 </td>
                <td style="width: 60%;" class="card-description">
                    Self-employed health insurance deduction
                </td>
                <td style="width: 5%;" class="card-description">17</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">18 </td>
                <td style="width: 60%;" class="card-description">
                    Penalty on early withdrawal of savings
                </td>
                <td style="width: 5%;" class="card-description">18</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">19 a </td>
                <td style="width: 60%;" class="card-description">
                    Alimony paid
                </td>
                <td style="width: 5%;" class="card-description">19 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">19 b </td>
                <td style="width: 60%;" class="card-description">
                    Recipient’s SSN
                </td>
                <td style="width: 5%;" class="card-description">19 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">19 c </td>
                <td style="width: 60%;" class="card-description">
                    Date of original divorce or separation agreement (see instructions):
                </td>
                <td style="width: 5%;" class="card-description">19 c</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">20 </td>
                <td style="width: 60%;" class="card-description">
                    IRA deduction
                </td>
                <td style="width: 5%;" class="card-description">20</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">21 </td>
                <td style="width: 60%;" class="card-description">
                    Student loan interest deduction
                </td>
                <td style="width: 5%;" class="card-description">21</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">22 </td>
                <td style="width: 60%;" class="card-description">
                    Reserved for future use
                </td>
                <td style="width: 5%;" class="card-description">22</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">23 </td>
                <td style="width: 60%;" class="card-description">
                    Archer MSA deduction
                </td>
                <td style="width: 5%;" class="card-description">23</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 </td>
                <td style="width: 60%;" class="card-description">
                    Other adjustments:
                </td>
                <td style="width: 5%;" class="card-description">24</td>
                <td style="width: 30%;" class="card-description">
                    {{-- <input class="typeahead" type="number" name="name"> --}}
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 a </td>
                <td style="width: 60%;" class="card-description">
                    Jury duty pay (see instructions)
                </td>
                <td style="width: 5%;" class="card-description">24 a</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 b </td>
                <td style="width: 60%;" class="card-description">
                    Deductible expenses related to income reported on line 8l from the <br>
                    rental of personal property engaged in for profit
                </td>
                <td style="width: 5%;" class="card-description">24 b</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 c </td>
                <td style="width: 60%;" class="card-description">
                    Nontaxable amount of the value of Olympic and Paralympic medals <br>
                    and USOC prize money reported on line 8m
                </td>
                <td style="width: 5%;" class="card-description">24 c</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 d </td>
                <td style="width: 60%;" class="card-description">
                    Reforestation amortization and expenses
                </td>
                <td style="width: 5%;" class="card-description">24 d</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 e </td>
                <td style="width: 60%;" class="card-description">
                    Repayment of supplemental unemployment benefits under the Trade
                    Act of 1974
                </td>
                <td style="width: 5%;" class="card-description">24 e</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 f </td>
                <td style="width: 60%;" class="card-description">
                    Contributions to section 501(c)(18)(D) pension plans
                </td>
                <td style="width: 5%;" class="card-description">24 f</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 g </td>
                <td style="width: 60%;" class="card-description">
                    Contributions by certain chaplains to section 403(b) plans
                </td>
                <td style="width: 5%;" class="card-description">24 g</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 h </td>
                <td style="width: 60%;" class="card-description">
                    Attorney fees and court costs for actions involving certain unlawful
                    discrimination claims (see instructions) .
                </td>
                <td style="width: 5%;" class="card-description">24 h</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 i </td>
                <td style="width: 60%;" class="card-description">
                    Attorney fees and court costs you paid in connection with an award <br>
                    from the IRS for information you provided that helped the IRS detect
                    tax law violations
                </td>
                <td style="width: 5%;" class="card-description">24 i</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 j </td>
                <td style="width: 60%;" class="card-description">
                    Housing deduction from Form 2555
                </td>
                <td style="width: 5%;" class="card-description">24 j</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 k </td>
                <td style="width: 60%;" class="card-description">
                    Excess deductions of section 67(e) expenses from Schedule K-1 (Form
                    1041)
                </td>
                <td style="width: 5%;" class="card-description">24 k</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">24 z </td>
                <td style="width: 60%;" class="card-description">
                    Other adjustments. List type and amount:
                </td>
                <td style="width: 5%;" class="card-description">24 z</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">25 </td>
                <td style="width: 60%;" class="card-description">
                    Total other adjustments. Add lines 24a through 24z
                </td>
                <td style="width: 5%;" class="card-description">25</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>

            <tr>
                <td style="width: 5%;" class="card-description">26 </td>
                <td style="width: 60%;" class="card-description">
                    Add lines 11 through 23 and 25. These are your adjustments to income. Enter here and on <br>
                    Form 1040, 1040-SR, or 1040-NR, line 10
                </td>
                <td style="width: 5%;" class="card-description">26</td>
                <td style="width: 30%;" class="card-description">
                    <input class="typeahead" type="number" name="name">
                </td>
            </tr>


        </table>




        {{-- end --}}
    </div> </div> </div>

</div>
@endsection
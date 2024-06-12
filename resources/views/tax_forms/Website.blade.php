@extends('admin_frontend.master')
@section('content')


<div class="content-wrapper">
    <form action="{{ url('Website/Form')}}" method="Get" enctype="multipart/form-data">
        @csrf

        <div class="card my-2">
            <div class="card-body" id="Step1" style="display: block">

                <h4 class="card-title">Accounting Form </h4>

                <br>

                <!-- Personal Information Section -->
                <div class="row" id="personal-info-section">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="your_name">Your Name</label>
                            <input type="text" class="form-control" name="your_name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="your_email">Your Email</label>
                            <input type="email" class="form-control" name="your_email">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="your_phone">Your Phone</label>
                            <input type="number" class="form-control" name="your_phone">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="business_name">Business Name</label>
                            <input type="text" class="form-control" name="business_name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="business_phone">Business Phone</label>
                            <input type="text" class="form-control" name="business_phone">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="your_position">Your Position</label>
                            <input type="text" class="form-control" name="your_position">
                        </div>
                    </div>
                </div>



                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn1" class="btn btn-primary mr-2">Next </button>
                </div>


            </div>
        </div>

        {{-- step2 card --}}
        <div class="card" id="Step2" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Step 2</h4>
                {{-- <p class="card-description"> </p> --}}


                <!-- Business Information Section -->
                <div class="row" id="business-info-section">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="business_activity">Business Activity</label>
                            <input type="text" class="form-control" name="business_activity">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Do you have a domain?</label>
                            <div>
                                <input type="radio" id="domain_yes" name="domain" value="yes">
                                <label for="domain_yes">Yes</label>
                                <input type="radio" id="domain_no" name="domain" value="no">
                                <label for="domain_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="domain_name">Domain Name?</label>
                            <input type="text" class="form-control" name="domain_name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Do you have hosting?</label>
                            <div>
                                <input type="radio" id="hosting_yes" name="hosting" value="yes">
                                <label for="hosting_yes">Yes</label>
                                <input type="radio" id="hosting_no" name="hosting" value="no">
                                <label for="hosting_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Do you need Business email?</label>
                            <div>
                                <input type="radio" id="business_email_yes" name="business_email" value="yes">
                                <label for="business_email_yes">Yes</label>
                                <input type="radio" id="business_email_no" name="business_email" value="no">
                                <label for="business_email_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Do you have a business Logo?</label>
                            <div>
                                <input type="radio" id="business_logo_yes" name="business_logo" value="yes">
                                <label for="business_logo_yes">Yes</label>
                                <input type="radio" id="business_logo_no" name="business_logo" value="no">
                                <label for="business_logo_no">No</label>
                            </div>
                        </div>
                    </div>
                </div>



                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn2" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step2 card end --}}



        {{-- step3 card --}}
        <div class="card" id="Step3" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Step 3</h4>
                {{-- <p class="card-description"> </p> --}}


                <!-- Business Website and Social Media Section -->
                <div class="row" id="website-social-media-section">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_website_pages">Number of Website Pages?</label>
                            <input type="number" class="form-control" name="number_website_pages">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Have your own Content?</label>
                            <div>
                                <input type="radio" id="own_content_yes" name="own_content" value="yes">
                                <label for="own_content_yes">Yes</label>
                                <input type="radio" id="own_content_no" name="own_content" value="no">
                                <label for="own_content_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Do you need a Chat bot?</label>
                            <div>
                                <input type="radio" id="chat_bot_yes" name="chat_bot" value="yes">
                                <label for="chat_bot_yes">Yes</label>
                                <input type="radio" id="chat_bot_no" name="chat_bot" value="no">
                                <label for="chat_bot_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Do you need Social Media business pages?</label>
                            <div>
                                <input type="radio" id="social_media_pages_yes" name="social_media_pages" value="yes">
                                <label for="social_media_pages_yes">Yes</label>
                                <input type="radio" id="social_media_pages_no" name="social_media_pages" value="no">
                                <label for="social_media_pages_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_of_platforms">Number of Platforms?</label>
                            <input type="number" class="form-control" name="number_of_platforms">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_of_posts_per_month">Number of Posts/Month?</label>
                            <input type="number" class="form-control" name="number_of_posts_per_month">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="number_of_blogs_per_month">Number of Blogs/Month?</label>
                            <input type="number" class="form-control" name="number_of_blogs_per_month">
                        </div>
                    </div>
                </div>



                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn3" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step3 card end --}}

        {{-- step4 card --}}
        <div class="card" id="Step4" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Step 4</h4>
                {{-- <p class="card-description"> </p> --}}

                <!-- Paid Ads Section -->
                <div class="row" id="paid-ads-section">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Need Paid Ads?</label>
                            <div>
                                <input type="radio" id="paid_ads_yes" name="paid_ads" value="yes">
                                <label for="paid_ads_yes">Yes</label>
                                <input type="radio" id="paid_ads_no" name="paid_ads" value="no">
                                <label for="paid_ads_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="monthly_ad_budget">Monthly Ad Budget?</label>
                            <input type="number" class="form-control" name="monthly_ad_budget">
                        </div>
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>On Google?</label>
                            <div>
                                <input type="radio" id="google_ads_yes" name="google_ads" value="yes">
                                <label for="google_ads_yes">Yes</label>
                                <input type="radio" id="google_ads_no" name="google_ads" value="no">
                                <label for="google_ads_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>On Facebook?</label>
                            <div>
                                <input type="radio" id="facebook_ads_yes" name="facebook_ads" value="yes">
                                <label for="facebook_ads_yes">Yes</label>
                                <input type="radio" id="facebook_ads_no" name="facebook_ads" value="no">
                                <label for="facebook_ads_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>On Instagram?</label>
                            <div>
                                <input type="radio" id="instagram_ads_yes" name="instagram_ads" value="yes">
                                <label for="instagram_ads_yes">Yes</label>
                                <input type="radio" id="instagram_ads_no" name="instagram_ads" value="no">
                                <label for="instagram_ads_no">No</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>On LinkedIn?</label>
                            <div>
                                <input type="radio" id="linkedin_ads_yes" name="linkedin_ads" value="yes">
                                <label for="linkedin_ads_yes">Yes</label>
                                <input type="radio" id="linkedin_ads_no" name="linkedin_ads" value="no">
                                <label for="linkedin_ads_no">No</label>
                            </div>
                        </div>
                    </div>
                </div>


                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn4" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step4 card end --}}

        {{-- step5 card --}}
        <div class="card" id="Step5" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Step 5</h4>
                {{-- <p class="card-description"> </p> --}}

                <!-- Competitors Section -->
                <div class="row" id="competitors-section">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="competitor_1">Competitor 1</label>
                            <input type="text" class="form-control" name="competitor_1">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="competitor_2">Competitor 2</label>
                            <input type="text" class="form-control" name="competitor_2">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="competitor_3">Competitor 3</label>
                            <input type="text" class="form-control" name="competitor_3">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="competitor_4">Competitor 4</label>
                            <input type="text" class="form-control" name="competitor_4">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="competitor_5">Competitor 5</label>
                            <input type="text" class="form-control" name="competitor_5">
                        </div>
                    </div>
                    <div class="col-md-4"></div>
                </div>


                <br>
                <div class="col-12 grid-margin">
                    <button type="submit" id="btn5" class="btn btn-primary mr-2">Submit </button>
                </div>

            </div>
        </div>
        {{-- step4 card end --}}




    </form>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {
        $("#btn1").click(function() {
            $("#Step1").hide();
            $("#Step2").show();
        });

        $("#btn2").click(function() {
            $("#Step2").hide();
            $("#Step3").show();
        });

        $("#btn3").click(function() {
            $("#Step3").hide();
            $("#Step4").show();
        });

        $("#btn4").click(function() {
            $("#Step4").hide();
            $("#Step5").show();
        });

    });
    </script>


    @endsection
@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Seo/Website')}}" method="Post" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Website/SEO   </h4>
         <p class="card-description">All Info</p>

         <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="client_name">Client Name</label>
                    <input type="text" class="form-control" id="client_name" name="client_name">
                </div>
                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" class="form-control" id="address" name="address">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="text" class="form-control" id="phone_number" name="phone_number">
                </div>
                <div class="form-group">
                    <label for="project_type">Project Type</label>
                    <input type="text" class="form-control" id="project_type" name="project_type">
                </div>

                <div class="form-group">
                    <label for="chat_bot">Chat Bot</label>
                    <input type="text" class="form-control" id="chat_bot" name="chat_bot">
                </div>
                <div class="form-group">
                    <label for="favicon">Favicon</label>
                    <input type="text" class="form-control" id="favicon" name="favicon">
                </div>
                <div class="form-group">
                    <label for="ssl">SSL</label>
                    <input type="text" class="form-control" id="ssl" name="ssl">
                </div>


            </div>
            <div class="col">
                <div class="form-group">
                    <label for="hosting">Hosting</label>
                    <input type="text" class="form-control" id="hosting" name="hosting">
                </div>
                <div class="form-group">
                    <label for="number_of_pages">Number of Pages</label>
                    <input type="text" class="form-control" id="number_of_pages" name="number_of_pages">
                </div>
                <div class="form-group">
                    <label for="landing_page">Landing Page</label>
                    <input type="text" class="form-control" id="landing_page" name="landing_page">
                </div>
                <div class="form-group">
                    <label for="contact_us_form">Contact US Form</label>
                    <input type="text" class="form-control" id="contact_us_form" name="contact_us_form">
                </div>
                <div class="form-group">
                    <label for="menu">Menu</label>
                    <input type="text" class="form-control" id="menu" name="menu">
                </div>
                <div class="form-group">
                    <label for="web_content">Web Content</label>
                    <input type="text" class="form-control" id="web_content" name="web_content">
                </div>
                <div class="form-group">
                    <label for="another_forms">Another Form(s)</label>
                    <input type="text" class="form-control" id="another_forms" name="another_forms">
                </div>
            
            </div>

        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="no_of_emails">No of emails</label>
                    <input type="text" class="form-control" id="no_of_emails" name="no_of_emails">
                </div>
                <div class="form-group">
                    <label for="logo_designing">Logo Designing</label>
                    <input type="text" class="form-control" id="logo_designing" name="logo_designing">
                </div>
                <div class="form-group">
                    <label for="business_card_designing">Business Card Graphic Designing</label>
                    <input type="text" class="form-control" id="business_card_designing" name="business_card_designing">
                </div>
                <div class="form-group">
                    <label for="letterhead_designing">Letterhead Graphic Designing</label>
                    <input type="text" class="form-control" id="letterhead_designing" name="letterhead_designing">
                </div>
                <div class="form-group">
                    <label for="automation">Automation</label>
                    <input type="text" class="form-control" id="automation" name="automation">
                </div>

                <div class="form-group">
                    <label for="market_analysis">Market Analysis</label>
                    <input type="text" class="form-control" id="market_analysis" name="market_analysis">
                </div>
                <div class="form-group">
                    <label for="target_market">Target Market/Buyer Persona</label>
                    <input type="text" class="form-control" id="target_market" name="target_market">
                </div>

            </div>
            <div class="col">
                <div class="form-group">
                    <label for="password_protected_pages">Password Protected Pages</label>
                    <input type="text" class="form-control" id="password_protected_pages" name="password_protected_pages">
                </div>
                <div class="form-group">
                    <label for="database">Database</label>
                    <input type="text" class="form-control" id="database" name="database">
                </div>
                <div class="form-group">
                    <label for="disclaimers">Disclaimers</label>
                    <input type="text" class="form-control" id="disclaimers" name="disclaimers">
                </div>
                <div class="form-group">
                    <label for="project_deadline">Project Deadline</label>
                    <input type="text" class="form-control" id="project_deadline" name="project_deadline">
                </div>
                <div class="form-group">
                    <label for="industry">Industry</label>
                    <input type="text" class="form-control" id="industry" name="industry">
                </div>
                <div class="form-group">
                    <label for="main_products">Main Products</label>
                    <input type="text" class="form-control" id="main_products" name="main_products">
                </div>
                <div class="form-group">
                    <label for="industry_products_analysis">Industy/Products Analysis</label>
                    <input type="text" class="form-control" id="industry_products_analysis" name="industry_products_analysis">
                </div>
           
            </div>

        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="main_competitor_1">Main Competitor 1</label>
                    <input type="text" class="form-control" id="main_competitor_1" name="main_competitor_1">
                </div>
                <div class="form-group">
                    <label for="main_competitor_2">Main Competitor 2</label>
                    <input type="text" class="form-control" id="main_competitor_2" name="main_competitor_2">
                </div>
                <div class="form-group">
                    <label for="main_competitor_3">Main Competitor 3</label>
                    <input type="text" class="form-control" id="main_competitor_3" name="main_competitor_3">
                </div>
                <div class="form-group">
                    <label for="main_competitor_4">Main Competitor 4</label>
                    <input type="text" class="form-control" id="main_competitor_4" name="main_competitor_4">
                </div>
                <div class="form-group">
                    <label for="main_competitor_5">Main Competitor 5</label>
                    <input type="text" class="form-control" id="main_competitor_5" name="main_competitor_5">
                </div>

                <div class="form-group">
                    <label for="blogs_per_month">Blogs/Month</label>
                    <input type="text" class="form-control" id="blogs_per_month" name="blogs_per_month">
                </div>
                <div class="form-group">
                    <label for="backlinks_per_month">Backlinks/Month</label>
                    <input type="text" class="form-control" id="backlinks_per_month" name="backlinks_per_month">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="google_analytics">Google Analytics</label>
                    <input type="text" class="form-control" id="google_analytics" name="google_analytics">
                </div>
                <div class="form-group">
                    <label for="google_search_ads">Google Search ads</label>
                    <input type="text" class="form-control" id="google_search_ads" name="google_search_ads">
                </div>
                <div class="form-group">
                    <label for="google_search_console">Google search Console</label>
                    <input type="text" class="form-control" id="google_search_console" name="google_search_console">
                </div>
                <div class="form-group">
                    <label for="google_ad_budget">Google ad Budget</label>
                    <input type="text" class="form-control" id="google_ad_budget" name="google_ad_budget">
                </div>
                <div class="form-group">
                    <label for="social_media_platforms">No of Social Media Platforms for Setup</label>
                    <input type="text" class="form-control" id="social_media_platforms" name="social_media_platforms">
                </div>
                <div class="form-group">
                    <label for="social_media_posting">No of Social Media Posting for each Platform</label>
                    <input type="text" class="form-control" id="social_media_posting" name="social_media_posting">
                </div>
          
            </div>
        </div>
        
        
        
        {{-- div end --}}
        
        <br>
        <p class="card-description">Technical SEO</p>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="ui_ux">UI/UX</label>
                    <input type="text" class="form-control" id="ui_ux" name="ui_ux">
                </div>
                <div class="form-group">
                    <label for="cms_upgrade">CMS upgrade/website</label>
                    <input type="text" class="form-control" id="cms_upgrade" name="cms_upgrade">
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <label for="page_speed">Page Speed</label>
                    <input type="text" class="form-control" id="page_speed" name="page_speed">
                </div>
                <div class="form-group">
                    <label for="image_alt_text">Image Alt-Text</label>
                    <input type="text" class="form-control" id="image_alt_text" name="image_alt_text">
                </div>
                <div class="form-group">
                    <label for="other_tech_seo">Other Tech SEO protocols</label>
                    <input type="text" class="form-control" id="other_tech_seo" name="other_tech_seo">
                </div>
            </div>
        </div>
        
       {{-- div end --}}

       <br>
       <p class="card-description">Onpage Optimizarion:</p>

       <div class="row">
        <div class="col">
            <div class="form-group">
                <label for="keyword_plan_sem_smm">Keyword Plan SEM/SMM</label>
                <textarea class="form-control" id="keyword_plan_sem_smm" name="keyword_plan_sem_smm" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="key_words_list">Key Words List</label>
                <textarea class="form-control" id="key_words_list" name="key_words_list" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="heading_meta">Heading/H1-H2-H3 Meta Title/Tag/Description</label>
                <textarea class="form-control" id="heading_meta" name="heading_meta" rows="3"></textarea>
            </div>
        </div>
        <div class="col">
            <div class="form-group">
                <label for="anchored_texts">Anchored Texts</label>
                <textarea class="form-control" id="anchored_texts" name="anchored_texts" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="internal_links">Internal Links</label>
                <textarea class="form-control" id="internal_links" name="internal_links" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="website_content">Website Content</label>
                <textarea class="form-control" id="website_content" name="website_content" rows="3"></textarea>
            </div>
        </div>
    </div>
    
      {{-- div end --}}

      <br>
      <p class="card-description">Offpage Optimazarion</p>

      <div class="row">
        <div class="col">
            <div class="form-group">
                <label for="keyword_list">Keyword List</label>
                <textarea class="form-control" id="keyword_list" name="keyword_list" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="ad_copy_content">Ad Copy Content</label>
                <textarea class="form-control" id="ad_copy_content" name="ad_copy_content" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="quality_score">Quality Score</label>
                <input type="text" class="form-control" id="quality_score" name="quality_score">
            </div>
            <div class="form-group">
                <label for="conversion_tracking">Conversion Tracking</label>
                <input type="text" class="form-control" id="conversion_tracking" name="conversion_tracking">
            </div>
            <div class="form-group">
                <label for="landing_page_content">Landing Page Content</label>
                <textarea class="form-control" id="landing_page_content" name="landing_page_content" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="landing_page_optimization">Landing Page Optimization</label>
                <textarea class="form-control" id="landing_page_optimization" name="landing_page_optimization" rows="3"></textarea>
            </div>
        </div>
        <div class="col">
            <div class="form-group">
                <label for="negative_kw_management">Negative KW Management</label>
                <textarea class="form-control" id="negative_kw_management" name="negative_kw_management" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="fb_posts_content">FB Posts Content</label>
                <textarea class="form-control" id="fb_posts_content" name="fb_posts_content" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="blog_content">Blog Content</label>
                <textarea class="form-control" id="blog_content" name="blog_content" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="backlink_strategy">Backlink Strategy</label>
                <textarea class="form-control" id="backlink_strategy" name="backlink_strategy" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="remove_add_backlinks">Remove / Add Backlinks</label>
                <textarea class="form-control" id="remove_add_backlinks" name="remove_add_backlinks" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="website_authority">Website Authority</label>
                <input type="text" class="form-control" id="website_authority" name="website_authority">
            </div>
            <div class="form-group">
                <label for="periodic_reporting">Periodic Reporting</label>
                <input type="text" class="form-control" id="periodic_reporting" name="periodic_reporting">
            </div>
        </div>
    </div>
    
     {{-- div end --}}


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>


</form></div></div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

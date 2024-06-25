@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">SEO Form List </h4>
         <p class="card-description"></p>

          <br>
       
          <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><h6 class="card-title">Client Name</h6></th>
                        <th><h6 class="card-title">Company Name</h6></th>
                        <th><h6 class="card-title">Address</h6></th>
                        <th><h6 class="card-title">Phone Number</h6></th>
                        <th><h6 class="card-title">Project Type</h6></th>
                        <th><h6 class="card-title">Chat Bot</h6></th>
                        <th><h6 class="card-title">Favicon</h6></th>
                        <th><h6 class="card-title">SSL</h6></th>
                        <th><h6 class="card-title">Hosting</h6></th>
                        <th><h6 class="card-title">Number of Pages</h6></th>
                        <th><h6 class="card-title">Landing Page</h6></th>
                        <th><h6 class="card-title">Contact Us Form</h6></th>
                        <th><h6 class="card-title">Menu</h6></th>
                        <th><h6 class="card-title">Web Content</h6></th>
                        <th><h6 class="card-title">Another Forms</h6></th>
                        <th><h6 class="card-title">No. of Emails</h6></th>
                        <th><h6 class="card-title">Logo Designing</h6></th>
                        <th><h6 class="card-title">Business Card Designing</h6></th>
                        <th><h6 class="card-title">Letterhead Designing</h6></th>
                        <th><h6 class="card-title">Automation</h6></th>
                        <th><h6 class="card-title">Market Analysis</h6></th>
                        <th><h6 class="card-title">Target Market</h6></th>
                        <th><h6 class="card-title">Password Protected Pages</h6></th>
                        <th><h6 class="card-title">Database</h6></th>
                        <th><h6 class="card-title">Disclaimers</h6></th>
                        <th><h6 class="card-title">Project Deadline</h6></th>
                        <th><h6 class="card-title">Industry</h6></th>
                        <th><h6 class="card-title">Main Products</h6></th>
                        <th><h6 class="card-title">Industry Products Analysis</h6></th>
                        <th><h6 class="card-title">Main Competitor 1</h6></th>
                        <th><h6 class="card-title">Main Competitor 2</h6></th>
                        <th><h6 class="card-title">Main Competitor 3</h6></th>
                        <th><h6 class="card-title">Main Competitor 4</h6></th>
                        <th><h6 class="card-title">Main Competitor 5</h6></th>
                        <th><h6 class="card-title">Blogs per Month</h6></th>
                        <th><h6 class="card-title">Backlinks per Month</h6></th>
                        <th><h6 class="card-title">Google Analytics</h6></th>
                        <th><h6 class="card-title">Google Search Ads</h6></th>
                        <th><h6 class="card-title">Google Search Console</h6></th>
                        <th><h6 class="card-title">Google Ad Budget</h6></th>
                        <th><h6 class="card-title">Social Media Platforms</h6></th>
                        <th><h6 class="card-title">Social Media Posting</h6></th>
                        <th><h6 class="card-title">UI/UX</h6></th>
                        <th><h6 class="card-title">CMS Upgrade</h6></th>
                        <th><h6 class="card-title">Page Speed</h6></th>
                        <th><h6 class="card-title">Image Alt Text</h6></th>
                        <th><h6 class="card-title">Other Tech SEO</h6></th>
                        <th><h6 class="card-title">Keyword Plan SEM/SMM</h6></th>
                        <th><h6 class="card-title">Key Words List</h6></th>
                        <th><h6 class="card-title">Heading Meta</h6></th>
                        <th><h6 class="card-title">Anchored Texts</h6></th>
                        <th><h6 class="card-title">Internal Links</h6></th>
                        <th><h6 class="card-title">Website Content</h6></th>
                        <th><h6 class="card-title">Keyword List</h6></th>
                        <th><h6 class="card-title">Ad Copy Content</h6></th>
                        <th><h6 class="card-title">Quality Score</h6></th>
                        <th><h6 class="card-title">Conversion Tracking</h6></th>
                        <th><h6 class="card-title">Landing Page Content</h6></th>
                        <th><h6 class="card-title">Landing Page Optimization</h6></th>
                        <th><h6 class="card-title">Negative KW Management</h6></th>
                        <th><h6 class="card-title">FB Posts Content</h6></th>
                        <th><h6 class="card-title">Blog Content</h6></th>
                        <th><h6 class="card-title">Backlink Strategy</h6></th>
                        <th><h6 class="card-title">Remove/Add Backlinks</h6></th>
                        <th><h6 class="card-title">Website Authority</h6></th>
                        <th><h6 class="card-title">Periodic Reporting</h6></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $item->client_name }}</td>
                            <td>{{ $item->company_name }}</td>
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->phone_number }}</td>
                            <td>{{ $item->project_type }}</td>
                            <td>{{ $item->chat_bot }}</td>
                            <td>{{ $item->favicon }}</td>
                            <td>{{ $item->ssl }}</td>
                            <td>{{ $item->hosting }}</td>
                            <td>{{ $item->number_of_pages }}</td>
                            <td>{{ $item->landing_page }}</td>
                            <td>{{ $item->contact_us_form }}</td>
                            <td>{{ $item->menu }}</td>
                            <td>{{ $item->web_content }}</td>
                            <td>{{ $item->another_forms }}</td>
                            <td>{{ $item->no_of_emails }}</td>
                            <td>{{ $item->logo_designing }}</td>
                            <td>{{ $item->business_card_designing }}</td>
                            <td>{{ $item->letterhead_designing }}</td>
                            <td>{{ $item->automation }}</td>
                            <td>{{ $item->market_analysis }}</td>
                            <td>{{ $item->target_market }}</td>
                            <td>{{ $item->password_protected_pages }}</td>
                            <td>{{ $item->database }}</td>
                            <td>{{ $item->disclaimers }}</td>
                            <td>{{ $item->project_deadline }}</td>
                            <td>{{ $item->industry }}</td>
                            <td>{{ $item->main_products }}</td>
                            <td>{{ $item->industry_products_analysis }}</td>
                            <td>{{ $item->main_competitor_1 }}</td>
                            <td>{{ $item->main_competitor_2 }}</td>
                            <td>{{ $item->main_competitor_3 }}</td>
                            <td>{{ $item->main_competitor_4 }}</td>
                            <td>{{ $item->main_competitor_5 }}</td>
                            <td>{{ $item->blogs_per_month }}</td>
                            <td>{{ $item->backlinks_per_month }}</td>
                            <td>{{ $item->google_analytics }}</td>
                            <td>{{ $item->google_search_ads }}</td>
                            <td>{{ $item->google_search_console }}</td>
                            <td>{{ $item->google_ad_budget }}</td>
                            <td>{{ $item->social_media_platforms }}</td>
                            <td>{{ $item->social_media_posting }}</td>
                            <td>{{ $item->ui_ux }}</td>
                            <td>{{ $item->cms_upgrade }}</td>
                            <td>{{ $item->page_speed }}</td>
                            <td>{{ $item->image_alt_text }}</td>
                            <td>{{ $item->other_tech_seo }}</td>
                            <td>{{ $item->keyword_plan_sem_smm }}</td>
                            <td>{{ $item->key_words_list }}</td>
                            <td>{{ $item->heading_meta }}</td>
                            <td>{{ $item->anchored_texts }}</td>
                            <td>{{ $item->internal_links }}</td>
                            <td>{{ $item->website_content }}</td>
                            <td>{{ $item->keyword_list }}</td>
                            <td>{{ $item->ad_copy_content }}</td>
                            <td>{{ $item->quality_score }}</td>
                            <td>{{ $item->conversion_tracking }}</td>
                            <td>{{ $item->landing_page_content }}</td>
                            <td>{{ $item->landing_page_optimization }}</td>
                            <td>{{ $item->negative_kw_management }}</td>
                            <td>{{ $item->fb_posts_content }}</td>
                            <td>{{ $item->blog_content }}</td>
                            <td>{{ $item->backlink_strategy }}</td>
                            <td>{{ $item->remove_add_backlinks }}</td>
                            <td>{{ $item->website_authority }}</td>
                            <td>{{ $item->periodic_reporting }}</td>
                       </tr>
                   @endforeach 
               </tbody>
           </table>
           </div>
        


<br>

{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}


</div></div>
</form>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection

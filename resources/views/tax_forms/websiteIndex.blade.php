@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Website Form List </h4>
         <p class="card-description"></p>
          <br>
        
          <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><h6 class="card-title">Name</h6></th>
                        <th><h6 class="card-title">Email</h6></th>
                        <th><h6 class="card-title">Phone</h6></th>
                        <th><h6 class="card-title">Domain</h6></th>
                        <th><h6 class="card-title">Business Name</h6></th>
                        <th><h6 class="card-title">Business Phone</h6></th>
                        <th><h6 class="card-title">Position</h6></th>
                        <th><h6 class="card-title">Business Activity</h6></th>
                        <th><h6 class="card-title">Domain Name</h6></th>
                        <th><h6 class="card-title">Hosting</h6></th>
                        <th><h6 class="card-title">Business Email</h6></th>
                        <th><h6 class="card-title">Business Logo</h6></th>
                        <th><h6 class="card-title">Number of Pages</h6></th>
                        <th><h6 class="card-title">Own Content</h6></th>
                        <th><h6 class="card-title">Chat Bot</h6></th>
                        <th><h6 class="card-title">Social Media Pages</h6></th>
                        <th><h6 class="card-title">Number of Platforms</h6></th>
                        <th><h6 class="card-title">Posts per Month</h6></th>
                        <th><h6 class="card-title">Blogs per Month</h6></th>
                        <th><h6 class="card-title">Paid Ads</h6></th>
                        <th><h6 class="card-title">Monthly Ad Budget</h6></th>
                        <th><h6 class="card-title">Google Ads</h6></th>
                        <th><h6 class="card-title">Facebook Ads</h6></th>
                        <th><h6 class="card-title">Instagram Ads</h6></th>
                        <th><h6 class="card-title">LinkedIn Ads</h6></th>
                        <th><h6 class="card-title">Competitor 1</h6></th>
                        <th><h6 class="card-title">Competitor 2</h6></th>
                        <th><h6 class="card-title">Competitor 3</h6></th>
                        <th><h6 class="card-title">Competitor 4</h6></th>
                        <th><h6 class="card-title">Competitor 5</h6></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $item->your_name }}</td>
                            <td>{{ $item->your_email }}</td>
                            <td>{{ $item->your_phone }}</td>
                            <td>{{ $item->domain }}</td>
                            <td>{{ $item->business_name }}</td>
                            <td>{{ $item->business_phone }}</td>
                            <td>{{ $item->your_position }}</td>
                            <td>{{ $item->business_activity }}</td>
                            <td>{{ $item->domain_name }}</td>
                            <td>{{ $item->hosting }}</td>
                            <td>{{ $item->business_email }}</td>
                            <td>{{ $item->business_logo }}</td>
                            <td>{{ $item->number_website_pages }}</td>
                            <td>{{ $item->own_content }}</td>
                            <td>{{ $item->chat_bot }}</td>
                            <td>{{ $item->social_media_pages }}</td>
                            <td>{{ $item->number_of_platforms }}</td>
                            <td>{{ $item->number_of_posts_per_month }}</td>
                            <td>{{ $item->number_of_blogs_per_month }}</td>
                            <td>{{ $item->paid_ads }}</td>
                            <td>{{ $item->monthly_ad_budget }}</td>
                            <td>{{ $item->google_ads }}</td>
                            <td>{{ $item->facebook_ads }}</td>
                            <td>{{ $item->instagram_ads }}</td>
                            <td>{{ $item->linkedin_ads }}</td>
                            <td>{{ $item->competitor_1 }}</td>
                            <td>{{ $item->competitor_2 }}</td>
                            <td>{{ $item->competitor_3 }}</td>
                            <td>{{ $item->competitor_4 }}</td>
                            <td>{{ $item->competitor_5 }}</td>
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

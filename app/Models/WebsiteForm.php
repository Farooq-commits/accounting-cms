<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteForm extends Model
{
    use HasFactory;
    protected $fillable = [
        'your_name',
        'your_email',
        'your_phone',
        'business_name',
        'business_phone',
        'your_position',
        'business_activity',
        'domain',
        'domain_name',
        'hosting',
        'business_email',
        'business_logo',
        'number_website_pages',
        'own_content',
        'chat_bot',
        'social_media_pages',
        'number_of_platforms',
        'number_of_posts_per_month',
        'number_of_blogs_per_month',
        'paid_ads',
        'monthly_ad_budget',
        'google_ads',
        'facebook_ads',
        'instagram_ads',
        'linkedin_ads',
        'competitor_1',
        'competitor_2',
        'competitor_3',
        'competitor_4',
        'competitor_5',
    ];
}

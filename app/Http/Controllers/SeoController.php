<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeoForm;


class SeoController extends Controller
{
    public function SeoIndex(){
        $data = SeoForm::all();
        return view('seo.seoIndex', compact('data'));
    }
    
    public function Seo(){
        return view('seo.webSeo');
    }
    
    public function SeoStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'client_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:255',
            'project_type' => 'nullable|string|max:255',
            'chat_bot' => 'nullable|string|max:255',
            'favicon' => 'nullable|string|max:255',
            'ssl' => 'nullable|string|max:255',
            'hosting' => 'nullable|string|max:255',
            'number_of_pages' => 'nullable|integer',
            'landing_page' => 'nullable|string|max:255',
            'contact_us_form' => 'nullable|string|max:255',
            'menu' => 'nullable|string|max:255',
            'web_content' => 'nullable|string|max:255',
            'another_forms' => 'nullable|string|max:255',
            'no_of_emails' => 'nullable|string|max:255',
            'logo_designing' => 'nullable|string|max:255',
            'business_card_designing' => 'nullable|string|max:255',
            'letterhead_designing' => 'nullable|string|max:255',
            'automation' => 'nullable|string|max:255',
            'market_analysis' => 'nullable|string|max:255',
            'target_market' => 'nullable|string|max:255',
            'password_protected_pages' => 'nullable|string|max:255',
            'database' => 'nullable|string|max:255',
            'disclaimers' => 'nullable|string|max:255',
            'project_deadline' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'main_products' => 'nullable|string|max:255',
            'industry_products_analysis' => 'nullable|string|max:255',
            'main_competitor_1' => 'nullable|string|max:255',
            'main_competitor_2' => 'nullable|string|max:255',
            'main_competitor_3' => 'nullable|string|max:255',
            'main_competitor_4' => 'nullable|string|max:255',
            'main_competitor_5' => 'nullable|string|max:255',
            'blogs_per_month' => 'nullable|integer',
            'backlinks_per_month' => 'nullable|integer',
            'google_analytics' => 'nullable|string|max:255',
            'google_search_ads' => 'nullable|string|max:255',
            'google_search_console' => 'nullable|string|max:255',
            'google_ad_budget' => 'nullable|string|max:255',
            'social_media_platforms' => 'nullable|string|max:255',
            'social_media_posting' => 'nullable|string|max:255',
            'ui_ux' => 'nullable|string|max:255',
            'cms_upgrade' => 'nullable|string|max:255',
            'page_speed' => 'nullable|string|max:255',
            'image_alt_text' => 'nullable|string|max:255',
            'other_tech_seo' => 'nullable|string|max:255',
            'keyword_plan_sem_smm' => 'nullable|string|max:255',
            'key_words_list' => 'nullable|string|max:255',
            'heading_meta' => 'nullable|string|max:255',
            'anchored_texts' => 'nullable|string|max:255',
            'internal_links' => 'nullable|string|max:255',
            'website_content' => 'nullable|string|max:255',
            'keyword_list' => 'nullable|string|max:255',
            'ad_copy_content' => 'nullable|string|max:255',
            'quality_score' => 'nullable|string|max:255',
            'conversion_tracking' => 'nullable|string|max:255',
            'landing_page_content' => 'nullable|string|max:255',
            'landing_page_optimization' => 'nullable|string|max:255',
            'negative_kw_management' => 'nullable|string|max:255',
            'fb_posts_content' => 'nullable|string|max:255',
            'blog_content' => 'nullable|string|max:255',
            'backlink_strategy' => 'nullable|string|max:255',
            'remove_add_backlinks' => 'nullable|string|max:255',
            'website_authority' => 'nullable|string|max:255',
            'periodic_reporting' => 'nullable|string|max:255',
        ]);

        // Create a new SeoForm record
        SeoForm::create($validatedData);

        // Redirect to the view with a success message
        return redirect()->route('Seo.create')->with('message', 'SEO form submitted successfully.');
    }
}

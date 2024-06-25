<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seo_forms', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('company_name')->nullable();
            $table->string('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('project_type')->nullable();
            $table->string('chat_bot')->nullable();
            $table->string('favicon')->nullable();
            $table->string('ssl')->nullable();
            $table->string('hosting')->nullable();
            $table->integer('number_of_pages')->nullable();
            $table->string('landing_page')->nullable();
            $table->string('contact_us_form')->nullable();
            $table->string('menu')->nullable();
            $table->string('web_content')->nullable();
            $table->string('another_forms')->nullable();
            $table->string('no_of_emails')->nullable();
            $table->string('logo_designing')->nullable();
            $table->string('business_card_designing')->nullable();
            $table->string('letterhead_designing')->nullable();
            $table->string('automation')->nullable();
            $table->string('market_analysis')->nullable();
            $table->string('target_market')->nullable();
            $table->string('password_protected_pages')->nullable();
            $table->string('database')->nullable();
            $table->string('disclaimers')->nullable();
            $table->string('project_deadline')->nullable();
            $table->string('industry')->nullable();
            $table->string('main_products')->nullable();
            $table->string('industry_products_analysis')->nullable();
            $table->string('main_competitor_1')->nullable();
            $table->string('main_competitor_2')->nullable();
            $table->string('main_competitor_3')->nullable();
            $table->string('main_competitor_4')->nullable();
            $table->string('main_competitor_5')->nullable();
            $table->integer('blogs_per_month')->nullable();
            $table->integer('backlinks_per_month')->nullable();
            $table->string('google_analytics')->nullable();
            $table->string('google_search_ads')->nullable();
            $table->string('google_search_console')->nullable();
            $table->string('google_ad_budget')->nullable();
            $table->string('social_media_platforms')->nullable();
            $table->string('social_media_posting')->nullable();
            $table->string('ui_ux')->nullable();
            $table->string('cms_upgrade')->nullable();
            $table->string('page_speed')->nullable();
            $table->string('image_alt_text')->nullable();
            $table->string('other_tech_seo')->nullable();
            $table->string('keyword_plan_sem_smm')->nullable();
            $table->string('key_words_list')->nullable();
            $table->string('heading_meta')->nullable();
            $table->string('anchored_texts')->nullable();
            $table->string('internal_links')->nullable();
            $table->string('website_content')->nullable();
            $table->string('keyword_list')->nullable();
            $table->string('ad_copy_content')->nullable();
            $table->string('quality_score')->nullable();
            $table->string('conversion_tracking')->nullable();
            $table->string('landing_page_content')->nullable();
            $table->string('landing_page_optimization')->nullable();
            $table->string('negative_kw_management')->nullable();
            $table->string('fb_posts_content')->nullable();
            $table->string('blog_content')->nullable();
            $table->string('backlink_strategy')->nullable();
            $table->string('remove_add_backlinks')->nullable();
            $table->string('website_authority')->nullable();
            $table->string('periodic_reporting')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_forms');
    }
};

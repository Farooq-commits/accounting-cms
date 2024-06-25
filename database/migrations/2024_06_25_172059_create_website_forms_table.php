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
        Schema::create('website_forms', function (Blueprint $table) {
            $table->id();
            $table->string('your_name');
            $table->string('your_email');
            $table->string('your_phone')->nullable();
            $table->string('business_name')->nullable();
            $table->string('business_phone')->nullable();
            $table->string('your_position')->nullable();
            $table->string('business_activity')->nullable();
            $table->string('domain')->nullable();
            $table->string('domain_name')->nullable();
            $table->string('hosting')->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_logo')->nullable();
            $table->integer('number_website_pages')->nullable();
            $table->string('own_content')->nullable();
            $table->string('chat_bot')->nullable();
            $table->string('social_media_pages')->nullable();
            $table->integer('number_of_platforms')->nullable();
            $table->integer('number_of_posts_per_month')->nullable();
            $table->integer('number_of_blogs_per_month')->nullable();
            $table->string('paid_ads')->nullable();
            $table->integer('monthly_ad_budget')->nullable();
            $table->string('google_ads')->nullable();
            $table->string('facebook_ads')->nullable();
            $table->string('instagram_ads')->nullable();
            $table->string('linkedin_ads')->nullable();
            $table->string('competitor_1')->nullable();
            $table->string('competitor_2')->nullable();
            $table->string('competitor_3')->nullable();
            $table->string('competitor_4')->nullable();
            $table->string('competitor_5')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_forms');
    }
};

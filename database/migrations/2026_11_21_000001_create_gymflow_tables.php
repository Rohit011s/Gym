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
        Schema::create('gym_settings', function (Blueprint $table) {
            $table->id();
            $table->string('business_name')->default('GymFlow Athletic Club');
            $table->string('tagline')->default('Elite Training, Strength & Performance');
            $table->text('story')->nullable();
            $table->string('address')->default('104 Sukhadia Circle, Udaipur, Rajasthan 313001');
            $table->string('location_url')->nullable();
            $table->string('phone')->default('+91 98290 12345');
            $table->string('whatsapp')->default('+91 98290 12345');
            $table->string('email')->default('contact@gymflow.local');
            $table->json('hours')->nullable();
            $table->string('logo')->nullable();
            $table->string('primary_color')->default('#0D0F12');
            $table->string('accent_color')->default('#E2F163');
            $table->string('hero_title')->default('FORGE YOUR STRONGEST SELF.');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_text')->default('Request a Free Trial');
            $table->string('hero_cta_link')->default('#trial-modal');
            $table->json('social_links')->nullable();
            $table->string('trial_type')->default('trial'); // 'trial' or 'visit'
            $table->boolean('show_class_schedule')->default(false);
            $table->boolean('show_testimonials')->default(true);
            $table->boolean('show_pricing')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary');
            $table->text('description');
            $table->string('target_audience');
            $table->json('benefits')->nullable();
            $table->string('session_format');
            $table->string('duration');
            $table->string('intensity_level')->default('All Levels');
            $table->string('image')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('duration');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('billing_period')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->json('features')->nullable();
            $table->text('terms')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('job_title');
            $table->text('bio');
            $table->json('credentials')->nullable();
            $table->json('specializations')->nullable();
            $table->integer('experience_years')->default(5);
            $table->string('image')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image_path');
            $table->string('category')->index();
            $table->string('alt_text');
            $table->string('consent_note')->nullable();
            $table->boolean('is_approved')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('author_name');
            $table->string('author_title');
            $table->text('quote');
            $table->integer('rating')->default(5);
            $table->string('avatar')->nullable();
            $table->string('consent_status')->default('verified');
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('category')->default('General')->index();
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('contact')->index(); // 'contact', 'trial', 'consultation'
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('program')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new')->index(); // 'new', 'contacted', 'scheduled', 'completed', 'archived'
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('trainers');
        Schema::dropIfExists('membership_plans');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('gym_settings');
    }
};

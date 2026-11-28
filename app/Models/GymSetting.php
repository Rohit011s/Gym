<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_name',
        'tagline',
        'story',
        'address',
        'location_url',
        'phone',
        'whatsapp',
        'email',
        'hours',
        'logo',
        'primary_color',
        'accent_color',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'hero_cta_link',
        'social_links',
        'trial_type',
        'show_class_schedule',
        'show_testimonials',
        'show_pricing',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'hours' => 'array',
            'social_links' => 'array',
            'show_class_schedule' => 'boolean',
            'show_testimonials' => 'boolean',
            'show_pricing' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'business_name' => 'GymFlow Athletic Club',
            'tagline' => 'Elite Training, Strength & Performance',
            'story' => 'GymFlow was forged on the belief that real physical transformation requires deliberate training, expert coaching, and an uncompromising atmosphere. We are not a fitness spa; we are a disciplined community for dedicated athletes and lifters.',
            'address' => '104 Sukhadia Circle, Udaipur, Rajasthan 313001',
            'location_url' => 'https://maps.google.com/?q=Sukhadia+Circle+Udaipur',
            'phone' => '+91 98290 12345',
            'whatsapp' => '+91 98290 12345',
            'email' => 'contact@gymflow.local',
            'hours' => [
                'monday_friday' => '05:30 AM - 10:30 PM',
                'saturday' => '06:00 AM - 09:00 PM',
                'sunday' => '07:00 AM - 02:00 PM',
            ],
            'primary_color' => '#0D0F12',
            'accent_color' => '#E2F163',
            'hero_title' => 'FORGE YOUR STRONGEST SELF.',
            'hero_subtitle' => 'Elite strength conditioning, high-performance coaching, and calibrated competition equipment in the heart of Udaipur.',
            'hero_cta_text' => 'Request a Free Trial',
            'hero_cta_link' => '#trial-modal',
            'social_links' => [
                'instagram' => 'https://instagram.com/gymflow_official',
                'facebook' => 'https://facebook.com/gymflowclub',
                'youtube' => 'https://youtube.com/@gymflowclub',
            ],
            'trial_type' => 'trial',
            'show_class_schedule' => false,
            'show_testimonials' => true,
            'show_pricing' => true,
            'meta_title' => 'GymFlow Athletic Club | Elite Strength & Performance Training',
            'meta_description' => 'Experience Udaipur’s premier strength and athletic training facility. Premium equipment, expert coaches, and results-focused programs.',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\GymSetting;
use App\Models\MembershipPlan;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GymFlowSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin Users (One Gym = One Isolated Installation)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Gym Owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@gymflow.local'],
            [
                'name' => 'Content Editor',
                'password' => Hash::make('GymFlow@2026!Editor'),
                'role' => 'editor',
                'is_active' => true,
            ]
        );

        // 2. Gym Setting
        GymSetting::updateOrCreate(
            ['id' => 1],
            [
                'business_name' => 'GymFlow Athletic Club',
                'tagline' => 'Elite Strength, Power & Athletic Performance',
                'story' => 'GymFlow was built to restore authenticity to fitness. We stripped away gimmicks and cheap distractions to build Udaipur’s premier destination for serious strength and conditioning. With calibrated competition barbells, expansive athletic turf, custom power racks, and coaches who lead by example, we provide the ultimate training ground for those committed to relentless progress.',
                'address' => 'Plot 104, Near Sukhadia Circle, Fatehpura, Udaipur, Rajasthan 313001',
                'location_url' => 'https://maps.google.com/?q=Sukhadia+Circle+Udaipur',
                'phone' => '+91 98290 12345',
                'whatsapp' => '+91 98290 12345',
                'email' => 'contact@gymflow.local',
                'hours' => [
                    'monday_friday' => '05:30 AM - 10:30 PM',
                    'saturday' => '06:00 AM - 09:30 PM',
                    'sunday' => '07:00 AM - 02:00 PM',
                ],
                'primary_color' => '#0D0F12',
                'accent_color' => '#E2F163',
                'hero_title' => 'FORGE YOUR STRONGEST SELF.',
                'hero_subtitle' => 'Udaipur’s premier athletic facility for calibrated barbell strength, athletic conditioning, and personalized performance coaching.',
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
                'meta_title' => 'GymFlow Athletic Club | Premier Gym & Strength Facility in Udaipur',
                'meta_description' => 'Train at GymFlow Athletic Club in Udaipur. Calibrated competition equipment, specialized strength programs, contrast recovery, and certified coaches.',
            ]
        );

        // 3. Facilities
        $facilities = [
            [
                'title' => 'Olympic & Powerlifting Platform Deck',
                'slug' => 'olympic-powerlifting-platform-deck',
                'description' => 'Four dedicated solid-oak lifting platforms equipped with Eleiko competition bars, calibrated steel plates, and heavy-duty combo racks built for serious pulls and squats.',
                'image' => '/images/facilities/platform.jpg',
                'features' => ['Eleiko IWF & IPF spec barbells', 'Calibrated bumper & steel plates', 'Custom power racks with band pegs', 'Chalk stations & deadlift jacks'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Athletic Sprint Turf & Sled Track',
                'slug' => 'athletic-sprint-turf-sled-track',
                'description' => 'A 30-meter high-density sprint turf lane engineered for heavy sled pushes, prowler sprints, farmers carries, and plyometric conditioning.',
                'image' => '/images/facilities/turf.jpg',
                'features' => ['30-meter sprint and sled turf', 'Rogue dog sleds & torque tanks', 'Heavy battle ropes & plyo boxes', 'Agility ladders & medicine balls'],
                'sort_order' => 2,
            ],
            [
                'title' => 'Calibrated Dumbbell & Cable Gallery',
                'slug' => 'calibrated-dumbbell-cable-gallery',
                'description' => 'Precision urethane dumbbells ranging from 2.5kg to 60kg in 2.5kg increments, paired with dual-adjustable pulley stations and biomechanically tuned pin-loaded machines.',
                'image' => '/images/facilities/dumbbells.jpg',
                'features' => ['Urethane dumbbells up to 60kg', 'Dual adjustable cable columns', 'Prime Fitness adjustable benches', 'Seated & standing calf, chest-supported rows'],
                'sort_order' => 3,
            ],
            [
                'title' => 'Contrast Recovery Suite',
                'slug' => 'contrast-recovery-suite',
                'description' => 'Targeted post-workout recovery featuring a traditional cedar Finnish dry sauna and temperature-controlled cold immersion plunge tubs calibrated to 4°C.',
                'image' => '/images/facilities/recovery.jpg',
                'features' => ['Traditional Finnish cedar sauna (85°C)', 'Commercial chiller cold plunge tub (4°C)', 'Normatec 3 compression boots', 'Private shower & grooming stalls'],
                'sort_order' => 4,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        // 4. Programs
        $programs = [
            [
                'title' => 'Barbell Strength & Powerlifting',
                'slug' => 'barbell-strength-powerlifting',
                'summary' => 'Systematic progressive overload focused on the squat, bench press, deadlift, and overhead press.',
                'description' => 'Our flagship strength program follows evidence-based periodization designed to build raw strength, bone density, and foundational power. Supervised by certified strength coaches with video bar-speed and technique feedback.',
                'target_audience' => 'Intermediate to advanced lifters and strength athletes looking to peak their compound totals safely.',
                'benefits' => ['Peak 1RM strength in core compounds', 'Individualized technical biomechanics review', 'Injury prevention & structural balance', 'Access to calibrated competition equipment'],
                'session_format' => 'Small Group (Max 6) or Coached Open Deck',
                'duration' => '60-75 Mins',
                'intensity_level' => 'High Intensity',
                'image' => '/images/programs/barbell.jpg',
                'sort_order' => 1,
            ],
            [
                'title' => 'Athletic Engine & Conditioning',
                'slug' => 'athletic-engine-conditioning',
                'summary' => 'Metabolic conditioning combining sleds, rowers, air bikes, and kettlebells for hybrid stamina.',
                'description' => 'High-output energy system development combining aerobic capacity with anaerobic power. Move heavy weight fast, develop cardiovascular resilience, and shed body fat without sacrificing lean muscle mass.',
                'target_audience' => 'Anyone seeking high work capacity, athletic endurance, and lean athletic conditioning.',
                'benefits' => ['Enhanced VO2 max and recovery heart rate', 'Low-impact high-calorie metabolic burnout', 'Functional movement across all planes', 'Team camaraderie and benchmark tracking'],
                'session_format' => 'Cohort Coaching (Max 12)',
                'duration' => '45 Mins',
                'intensity_level' => 'Very High',
                'image' => '/images/programs/conditioning.jpg',
                'sort_order' => 2,
            ],
            [
                'title' => 'Functional Hypertrophy & Longevity',
                'slug' => 'functional-hypertrophy-longevity',
                'summary' => 'Smart physique development emphasizing muscular symmetry, joint health, and posture.',
                'description' => 'Targeted hypertrophy utilizing biomechanically optimal angles, controlled eccentric tempos, and tailored volume to maximize muscle growth while protecting tendons and spinal integrity.',
                'target_audience' => 'Men and women seeking aesthetic muscle definition, structural posture correction, and pain-free lifting.',
                'benefits' => ['Targeted muscular hypertrophy & sculpting', 'Joint-friendly exercise variations', 'Core stabilization & spine preservation', 'Nutritional timing and macro guidelines'],
                'session_format' => 'Semi-Private Coaching (Max 8)',
                'duration' => '55 Mins',
                'intensity_level' => 'Moderate-High',
                'image' => '/images/programs/hypertrophy.jpg',
                'sort_order' => 3,
            ],
            [
                'title' => '1-on-1 Dedicated Private Coaching',
                'slug' => 'private-coaching',
                'summary' => 'Bespoke one-on-one training tailored entirely to your personal schedule, biomechanics, and milestones.',
                'description' => 'Complete direct coaching with our senior certified coaches. Includes comprehensive movement screening, custom periodized programming, ongoing nutritional audit, and weekly milestone tracking.',
                'target_audience' => 'Busy executives, athletes preparing for competition, or individuals overcoming past injuries.',
                'benefits' => ['100% dedicated undivided coach attention', 'Custom movement screens & corrective work', 'Direct WhatsApp coach access between sessions', 'Quarterly body composition scanning'],
                'session_format' => '1-on-1 Private',
                'duration' => '60 Mins',
                'intensity_level' => 'Tailored to Individual',
                'image' => '/images/programs/private.jpg',
                'sort_order' => 4,
            ],
        ];

        foreach ($programs as $prog) {
            Program::updateOrCreate(['slug' => $prog['slug']], $prog);
        }

        // 5. Membership Plans
        $plans = [
            [
                'name' => 'Monthly Commitment',
                'slug' => 'monthly-commitment',
                'duration' => '1 Month',
                'price' => 3500.00,
                'billing_period' => '/ month',
                'is_featured' => false,
                'features' => [
                    'Unlimited access to gym floor & platforms',
                    'Full locker room & steam shower access',
                    'Initial 45-min movement screening',
                    'Complimentary hydration station',
                    'Access to GymFlow mobile schedule',
                ],
                'terms' => 'Billed monthly. No lock-in contract; cancel anytime with 7 days notice.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Quarterly Dedicated (Most Popular)',
                'slug' => 'quarterly-dedicated',
                'duration' => '3 Months',
                'price' => 9000.00,
                'billing_period' => '/ 3 months',
                'is_featured' => true,
                'features' => [
                    'All Monthly benefits included',
                    '1 Complimentary 1-on-1 coaching session',
                    '2 InBody body composition scans',
                    '10% Discount on merchandise & recovery suite',
                    'Priority slot reservation for group workshops',
                ],
                'terms' => 'Billed every 3 months. Save 14% compared to month-to-month.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Annual Performance Club',
                'slug' => 'annual-performance-club',
                'duration' => '12 Months',
                'price' => 28000.00,
                'billing_period' => '/ year',
                'is_featured' => false,
                'features' => [
                    'All Quarterly benefits included',
                    '4 Comprehensive 1-on-1 coaching sessions',
                    'Monthly InBody body composition tracking',
                    'Full access to Finnish Sauna & Cold Plunge suite',
                    '5 Free guest passes for training partners',
                    'Complimentary GymFlow athlete training tee',
                ],
                'terms' => 'Billed annually. Best value (₹2,333/mo equivalent). Freezes available for up to 30 days.',
                'sort_order' => 3,
            ],
            [
                'name' => 'VIP Executive & Personal Coaching',
                'slug' => 'vip-executive-personal-coaching',
                'duration' => 'Customized Period',
                'price' => null, // Explicitly NULL per blueprint: shows "Contact for Price"
                'billing_period' => 'Customized',
                'is_featured' => false,
                'features' => [
                    'Custom frequency (2 to 5 sessions per week)',
                    'Private locker & laundry service',
                    'Personalized nutrition plan & macro auditing',
                    'Unrestricted access to Contrast Recovery Suite',
                    'Direct 24/7 coach messaging hotline',
                ],
                'terms' => 'Tailored specifically following an in-person discovery consultation.',
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        // 6. Trainers
        $trainers = [
            [
                'name' => 'Vikram Rathore',
                'slug' => 'vikram-rathore',
                'job_title' => 'Head Strength & Conditioning Coach',
                'bio' => 'With nearly a decade of experience preparing national-level powerlifters and athletes, Vikram leads the GymFlow training curriculum. His approach balances strict technical discipline with progressive mechanical overload.',
                'credentials' => ['CSCS (NSCA)', 'USAW Level 2 Sports Performance Coach', 'CrossFit Level 2', 'B.Sc. Exercise Science'],
                'specializations' => ['Barbell Mechanics', 'Olympic Weightlifting', 'Powerlifting Peaking', 'Athletic Energy Systems'],
                'experience_years' => 9,
                'image' => '/images/trainers/vikram.jpg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Ananya Sharma',
                'slug' => 'ananya-sharma',
                'job_title' => 'Lead Conditioning & Movement Specialist',
                'bio' => 'Ananya specializes in metabolic conditioning and biomechanical movement quality. She works extensively with both recreational lifters and corporate professionals to eliminate postural imbalances while building immense stamina.',
                'credentials' => ['ACE Certified Personal Trainer', 'Precision Nutrition Level 1 (Pn1)', 'FMS Level 2 Certified'],
                'specializations' => ['Metabolic Conditioning', 'Mobility & Joint Health', 'Kettlebell Training', 'Body Composition'],
                'experience_years' => 6,
                'image' => '/images/trainers/ananya.jpg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Sameer Khan',
                'slug' => 'sameer-khan',
                'job_title' => 'Physique & Biomechanics Coach',
                'bio' => 'Sameer pairs evidence-based exercise selection with meticulous tempo control. He has guided over 200 clients through successful body recomposition transformations without compromising joint longevity.',
                'credentials' => ['ISSA-CPT (Certified Personal Trainer)', 'NPTI Certified Master Trainer', 'Postural Restoration Certified'],
                'specializations' => ['Hypertrophy Architecture', 'Joint Longevity & Rehab', 'Nutritional Periodization', 'Strength Profiling'],
                'experience_years' => 7,
                'image' => '/images/trainers/sameer.jpg',
                'sort_order' => 3,
            ],
        ];

        foreach ($trainers as $trainer) {
            Trainer::updateOrCreate(['slug' => $trainer['slug']], $trainer);
        }

        // 7. Gallery Images
        $gallery = [
            [
                'title' => 'Eleiko Competition Calibrated Platforms',
                'image_path' => '/images/gallery/platforms.jpg',
                'category' => 'Strength Zone',
                'alt_text' => 'Athlete performing barbell squats on oak platform deck',
                'consent_note' => 'Internal facility photo rights approved',
                'sort_order' => 1,
            ],
            [
                'title' => '30m Sled & Athletic Conditioning Lane',
                'image_path' => '/images/gallery/turf-lane.jpg',
                'category' => 'Conditioning',
                'alt_text' => 'Turf sprint lane with heavy prowler sleds and dumbbells',
                'consent_note' => 'Internal facility photo rights approved',
                'sort_order' => 2,
            ],
            [
                'title' => 'Precision Heavy Dumbbell Wall',
                'image_path' => '/images/gallery/dumbbells-wall.jpg',
                'category' => 'Strength Zone',
                'alt_text' => 'Solid urethane dumbbells racked from 2.5kg to 60kg',
                'consent_note' => 'Internal facility photo rights approved',
                'sort_order' => 3,
            ],
            [
                'title' => 'Cedar Finnish Sauna & Cold Plunge Suite',
                'image_path' => '/images/gallery/recovery-suite.jpg',
                'category' => 'Recovery Suite',
                'alt_text' => 'Contrast therapy suite with authentic wooden sauna and ice bath',
                'consent_note' => 'Internal facility photo rights approved',
                'sort_order' => 4,
            ],
            [
                'title' => 'Technique Coaching on Barbell Mechanics',
                'image_path' => '/images/gallery/coaching-session.jpg',
                'category' => 'Coaching',
                'alt_text' => 'Head coach providing feedback during a deadlift setup',
                'consent_note' => 'Member and coach consent recorded',
                'sort_order' => 5,
            ],
            [
                'title' => 'Metabolic Engine Conditioning Circuit',
                'image_path' => '/images/gallery/engine-workout.jpg',
                'category' => 'Conditioning',
                'alt_text' => 'Athletes training on ski ergs and echo bikes on the main floor',
                'consent_note' => 'Member consent recorded',
                'sort_order' => 6,
            ],
        ];

        foreach ($gallery as $img) {
            GalleryImage::updateOrCreate(['alt_text' => $img['alt_text']], $img);
        }

        // 8. Testimonials (Genuine & labeled)
        $testimonials = [
            [
                'author_name' => 'Arjun Singhal',
                'author_title' => 'Member for 18 Months',
                'quote' => 'GymFlow is by far the most serious training facility in Udaipur. The calibrated plates, quality barbells, and coaches who actually coach transformed my squat from 120kg to 175kg safely. No loud music gimmicks, just pure performance.',
                'rating' => 5,
                'avatar' => null,
                'consent_status' => 'verified',
                'sort_order' => 1,
            ],
            [
                'author_name' => 'Meera Chundawat',
                'author_title' => 'Member for 1 Year',
                'quote' => 'As someone who was intimidated by heavy weights, Coach Ananya changed everything for me. The small group format ensured my form was flawless from day one. I’m stronger and have zero lower back pain from desk work.',
                'rating' => 5,
                'avatar' => null,
                'consent_status' => 'verified',
                'sort_order' => 2,
            ],
            [
                'author_name' => 'Devendra Patel',
                'author_title' => 'Member for 2 Years',
                'quote' => 'The contrast recovery suite alone is worth the membership. Doing hard sled pushes on the turf followed by the 4°C cold plunge and sauna sets you up for rapid recovery. Unmatched standard of maintenance and hygiene.',
                'rating' => 5,
                'avatar' => null,
                'consent_status' => 'verified',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['author_name' => $t['author_name']], $t);
        }

        // 9. FAQs
        $faqs = [
            [
                'question' => 'How does the free trial or visit request work?',
                'answer' => 'When you submit a trial request, our team contacts you within 4 hours to understand your training background and confirm an intro slot with a coach. We guide you through the facility and provide a full workout experience.',
                'category' => 'Trials & Visits',
                'sort_order' => 1,
            ],
            [
                'question' => 'Is GymFlow suitable for beginners?',
                'answer' => 'Absolutely. Every new member receives an initial movement assessment. Our coaches tailor exercise progressions to your current mobility and fitness level so you build strength safely without feeling overwhelmed.',
                'category' => 'Training & Coaching',
                'sort_order' => 2,
            ],
            [
                'question' => 'What equipment brands do you provide?',
                'answer' => 'We feature competition-spec Eleiko barbells and calibrated plates, Rogue heavy-duty racks, customized dumbbell sets up to 60kg, Prime Fitness selectorized machines, Concept2 rowers, and Rogue Echo bikes.',
                'category' => 'Facility & Equipment',
                'sort_order' => 3,
            ],
            [
                'question' => 'Are there hidden registration fees or long-term lock-ins?',
                'answer' => 'No. All our membership pricing is transparent. Monthly memberships can be cancelled with 7 days notice before renewal, and quarterly or annual memberships include generous pause options if you travel.',
                'category' => 'Memberships & Pricing',
                'sort_order' => 4,
            ],
            [
                'question' => 'Can I use the Finnish sauna and cold plunge without coaching?',
                'answer' => 'Yes. Members on qualifying plans have access to the Contrast Recovery Suite during operating hours, subject to recovery guidelines and safety protocols.',
                'category' => 'Facility & Equipment',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}

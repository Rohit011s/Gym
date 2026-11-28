<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\GalleryImage;
use App\Models\GymSetting;
use App\Models\MembershipPlan;
use App\Models\Program;
use App\Models\Trainer;
use Database\Seeders\GymFlowSeeder;
use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Seed database with realistic authentic gym data
        $this->seed(GymFlowSeeder::class);
    }

    /**
     * Test all primary public marketing routes render with status 200.
     * Scenario: A prospective visitor navigates through all main website links.
     * Why: Ensures no broken routes, missing views, or null pointer errors in page controllers.
     */
    public function test_all_core_public_routes_return_status_200(): void
    {
        $routes = [
            '/',
            '/about',
            '/programs',
            '/membership',
            '/trainers',
            '/gallery',
            '/contact',
            '/privacy-policy',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('GymFlow');
        }
    }

    /**
     * Test single program detail page with valid slug.
     * Scenario: Visitor clicks on a specific program card.
     * Why: Verifies route model binding / slug lookup, and ensure details and session format render.
     */
    public function test_valid_program_slug_renders_detail_page(): void
    {
        $program = Program::visible()->first();
        $this->assertNotNull($program);

        $response = $this->get('/programs/'.$program->slug);
        $response->assertStatus(200);
        $response->assertSee($program->title);
        $response->assertSee($program->session_format);
    }

    /**
     * Negative test: Non-existent program slug returns 404.
     * Scenario: Visitor enters an invalid or altered slug in URL.
     * Why: Prevents 500 crashes and verifies safe firstOrFail() error handling.
     */
    public function test_invalid_program_slug_returns_404(): void
    {
        $response = $this->get('/programs/non-existent-random-slug-999');
        $response->assertStatus(404);
    }

    /**
     * Test feature toggle for Class Schedule.
     * Scenario: When show_class_schedule is disabled in gym settings, route returns 404.
     * When enabled, it renders 200.
     * Why: Verifies blueprint rule: class schedule must be hidden when genuine schedule is absent.
     */
    public function test_class_schedule_route_respects_setting_toggle(): void
    {
        $settings = GymSetting::current();

        // Disabled by default in seeder
        $settings->update(['show_class_schedule' => false]);
        $response = $this->get('/class-schedule');
        $response->assertStatus(404);

        // Enable toggle
        $settings->update(['show_class_schedule' => true]);
        $response = $this->get('/class-schedule');
        $response->assertStatus(200);
        $response->assertSee('Weekly Class Schedule');
    }

    /**
     * Test "Contact for Price" rendering for null-price membership plans.
     * Scenario: Executive membership has price = null.
     * Why: Verifies blueprint rule: when price disclosure is not approved or null, display "Contact for Price", never ₹0.
     */
    public function test_membership_plan_with_null_price_displays_contact_for_price(): void
    {
        $vipPlan = MembershipPlan::whereNull('price')->first();
        $this->assertNotNull($vipPlan, 'A plan with null price should exist from seeder');

        $response = $this->get('/membership');
        $response->assertStatus(200);
        $response->assertSee($vipPlan->name);
        $response->assertSee('Contact for Price');
        $response->assertDontSee('₹0');
    }

    /**
     * Test testimonials hide cleanly when toggle is disabled.
     * Scenario: Gym owner toggles show_testimonials to false.
     * Why: Verifies unapproved or missing testimonials are cleanly hidden per blueprint.
     */
    public function test_testimonials_hidden_when_disabled_in_settings(): void
    {
        $settings = GymSetting::current();
        $settings->update(['show_testimonials' => false]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('Real Member Experiences');
    }

    /**
     * Media Assets Integrity Test:
     * Scenario: Database contains image references for facilities, programs, trainers, and gallery photos.
     * Why: Ensures no broken 404 image paths are rendered to visitors. If an image file is missing or renamed, this test fails.
     */
    public function test_all_seeded_media_and_gallery_images_exist_on_disk(): void
    {
        $mediaPaths = [];

        foreach (Facility::pluck('image') as $img) {
            if ($img) {
                $mediaPaths[] = $img;
            }
        }
        foreach (Program::pluck('image') as $img) {
            if ($img) {
                $mediaPaths[] = $img;
            }
        }
        foreach (Trainer::pluck('image') as $img) {
            if ($img) {
                $mediaPaths[] = $img;
            }
        }
        foreach (GalleryImage::pluck('image_path') as $img) {
            if ($img) {
                $mediaPaths[] = $img;
            }
        }

        $this->assertNotEmpty($mediaPaths, 'Seeded media paths should not be empty');

        foreach ($mediaPaths as $relativePath) {
            $fullPath = public_path(ltrim($relativePath, '/'));
            $this->assertFileExists($fullPath, "Image file must exist on disk: {$relativePath}");
            $this->assertGreaterThan(1000, filesize($fullPath), "Image file must not be empty/corrupt: {$relativePath}");
        }
    }

    /**
     * Browser Tab Icon (Favicon) Test:
     * Scenario: Visitor loads the website in any desktop, tablet, or mobile browser.
     * Why: Ensures tab icon files (SVG, ICO, PNG, Apple Touch Icon) exist on disk and are correctly linked in HTML <head>.
     */
    public function test_favicon_tab_icons_exist_and_render_in_layout(): void
    {
        $icons = [
            'favicon.svg',
            'favicon.ico',
            'favicon-32x32.png',
            'apple-touch-icon.png',
        ];

        foreach ($icons as $iconFile) {
            $path = public_path($iconFile);
            $this->assertFileExists($path, "Favicon file [{$iconFile}] must exist on disk.");
            $this->assertGreaterThan(100, filesize($path), "Favicon [{$iconFile}] must not be empty.");
        }

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('rel="icon" type="image/svg+xml"', false);
        $response->assertSee('favicon.svg');
        $response->assertSee('apple-touch-icon.png');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\MembershipPlan;
use App\Models\User;
use Database\Seeders\GymFlowSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminSecurityAndAuthorizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GymFlowSeeder::class);
    }

    /**
     * Positive Authentication Test: Valid admin credentials authenticate successfully.
     * Scenario: Gym owner enters correct email and password.
     * Why: Verifies standard Laravel Hash authentication and active status check.
     */
    public function test_valid_owner_credentials_can_authenticate(): void
    {
        $this->assertTrue(Auth::attempt([
            'email' => 'admin@gmail.com',
            'password' => 'password',
        ]));

        $user = Auth::user();
        $this->assertTrue($user->isOwner());
        $this->assertTrue($user->is_active);
    }

    /**
     * Negative Authentication Test: Wrong password fails authentication.
     * Scenario: Attacker tries guessing password.
     * Why: Verifies failed login does not grant session.
     */
    public function test_invalid_password_fails_authentication(): void
    {
        $this->assertFalse(Auth::attempt([
            'email' => 'admin@gmail.com',
            'password' => 'WrongPassword123!',
        ]));

        $this->assertNull(Auth::user());
    }

    /**
     * Security / SQL Injection Login Bypass Test:
     * Scenario: Attacker passes classic SQL injection strings in email and password fields.
     * Why: Verifies blueprint rule: NEVER build login conditions from manual SQL concatenation.
     */
    public function test_sql_injection_payload_in_login_does_not_bypass_authentication(): void
    {
        $payloads = [
            "' OR '1'='1",
            "' OR '1'='1' --",
            "admin' --",
            "' UNION SELECT * FROM users --",
        ];

        foreach ($payloads as $sqlPayload) {
            $this->assertFalse(Auth::attempt([
                'email' => $sqlPayload,
                'password' => $sqlPayload,
            ]), "SQL payload [{$sqlPayload}] must never bypass authentication.");
        }

        $this->assertNull(Auth::user());
    }

    /**
     * Security / Inactive Account Test:
     * Scenario: Admin user is marked is_active = false.
     * Why: Verifies canAccessPanel() blocks deactivated staff from accessing administrative panels.
     */
    public function test_inactive_admin_user_cannot_access_panel(): void
    {
        $editor = User::where('email', 'editor@gymflow.local')->first();
        $editor->update(['is_active' => false]);

        $this->actingAs($editor);

        // canAccessPanel returns false when is_active is false
        $panel = Filament::getPanel('admin');
        $this->assertFalse($editor->canAccessPanel($panel));
    }

    /**
     * Security / Guest Boundary Test:
     * Scenario: Unauthenticated visitor navigates directly to /admin dashboard or resources.
     * Why: Verifies guest is redirected to login page and cannot see protected back-office data.
     */
    public function test_unauthenticated_guests_are_redirected_to_admin_login(): void
    {
        $protectedUrls = [
            '/admin',
            '/admin/enquiries',
            '/admin/gym-settings',
            '/admin/users',
            '/admin/programs',
        ];

        foreach ($protectedUrls as $url) {
            $response = $this->get($url);
            $response->assertRedirect('/admin/login');
        }
    }

    /**
     * Authorization Policy Test (Owner vs Editor):
     * Scenario: Editor user attempts to perform Owner-only actions.
     * Why: Verifies policy boundaries: Editor cannot manage gym settings, cannot manage users, cannot delete leads.
     */
    public function test_editor_is_restricted_by_policies(): void
    {
        $editor = User::where('email', 'editor@gymflow.local')->first();
        $owner = User::where('email', 'admin@gmail.com')->first();
        $enquiry = Enquiry::create([
            'type' => 'contact',
            'name' => 'Lead For Policy Test',
            'phone' => '+91 98290 12345',
        ]);
        $plan = MembershipPlan::first();

        // 1. User Policy: Editor cannot viewAny or delete users
        $this->assertFalse($editor->can('viewAny', User::class));
        $this->assertTrue($owner->can('viewAny', User::class));
        $this->assertFalse($editor->can('delete', $owner));

        // 2. MembershipPlan Policy: Editor cannot update pricing/plans
        $this->assertFalse($editor->can('update', $plan));
        $this->assertTrue($owner->can('update', $plan));

        // 3. Enquiry Policy: Editor can view/update status, but CANNOT delete enquiries
        $this->assertTrue($editor->can('view', $enquiry));
        $this->assertFalse($editor->can('delete', $enquiry));
        $this->assertTrue($owner->can('delete', $enquiry));
    }

    /**
     * Authenticated Panel & Table Rendering Test:
     * Scenario: Authenticated gym owner navigates to Filament admin dashboard and resource tables.
     * Why: Verifies that Filament renders HTTP 200 without runtime errors (e.g., intl Number formatting in pagination).
     */
    public function test_authenticated_owner_can_access_filament_dashboard_and_tables(): void
    {
        $owner = User::where('email', 'admin@gmail.com')->first();
        $this->actingAs($owner);

        $urls = [
            '/admin',
            '/admin/enquiries',
            '/admin/programs',
            '/admin/membership-plans',
            '/admin/facilities',
            '/admin/trainers',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }
}

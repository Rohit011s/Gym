<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Livewire\TrialRequestForm;
use App\Models\Enquiry;
use App\Services\EnquiryService;
use Database\Seeders\GymFlowSeeder;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class EnquiryAndTrialSubmissionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GymFlowSeeder::class);
        RateLimiter::clear('contact-enquiry:127.0.0.1');
        RateLimiter::clear('trial-request:127.0.0.1');
    }

    /**
     * Positive Test: Valid contact enquiry submission via Livewire.
     * Scenario: Prospect submits contact form with name, phone, email, and message.
     * Why: Verifies end-to-end form handling, database persistence, and feedback state.
     */
    public function test_contact_form_submits_successfully_and_persists_lead(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Vikram Singh')
            ->set('phone', '+91 98290 55555')
            ->set('email', 'vikram@example.com')
            ->set('interest', 'Barbell Strength & Powerlifting')
            ->set('message', 'Interested in joining morning lifting platform slot.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('isSubmitted', true)
            ->assertSee('Enquiry Received');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'contact',
            'name' => 'Vikram Singh',
            'phone' => '+91 98290 55555',
            'email' => 'vikram@example.com',
            'status' => 'new',
        ]);
    }

    /**
     * Positive Test: Valid trial request submission via Livewire.
     * Scenario: Visitor requests a free trial pass via modal.
     * Why: Verifies blueprint terminology requirement: confirmation says "Trial Request Received", NEVER "Confirmed Appointment".
     */
    public function test_trial_request_form_submits_and_verifies_blueprint_wording(): void
    {
        Livewire::test(TrialRequestForm::class)
            ->set('name', 'Pooja Choudhary')
            ->set('phone', '+91 98291 44444')
            ->set('program', 'Athletic Engine & Conditioning')
            ->set('preferred_date', now()->addDays(2)->format('Y-m-d'))
            ->set('preferred_time', 'Morning (06:00 AM - 10:00 AM)')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('isSubmitted', true)
            ->assertSee('Trial Request Received')
            ->assertDontSee('Confirmed Appointment');

        $this->assertDatabaseHas('enquiries', [
            'type' => 'trial',
            'name' => 'Pooja Choudhary',
            'phone' => '+91 98291 44444',
            'program' => 'Athletic Engine & Conditioning',
            'status' => 'new',
        ]);
    }

    /**
     * Negative Test: Missing required fields fail validation.
     * Scenario: Visitor clicks submit on empty form.
     * Why: Verifies server-side validation catches missing required parameters.
     */
    public function test_contact_form_fails_when_required_fields_are_missing(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', '')
            ->set('phone', '')
            ->call('submit')
            ->assertHasErrors(['name' => 'required', 'phone' => 'required'])
            ->assertSet('isSubmitted', false);

        $this->assertEquals(0, Enquiry::count());
    }

    /**
     * Negative Test: Malformed phone format fails validation.
     * Scenario: Visitor enters letters instead of a phone number.
     * Why: Enforces phone number regex validation to prevent garbage leads.
     */
    public function test_contact_form_fails_with_invalid_phone_format(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Test User')
            ->set('phone', 'INVALID_PHONE_LETTERS')
            ->call('submit')
            ->assertHasErrors(['phone'])
            ->assertSet('isSubmitted', false);

        $this->assertEquals(0, Enquiry::count());
    }

    /**
     * Security / Spam Test: Honeypot trap prevents automated bot submissions.
     * Scenario: A spam bot populates the hidden website_url_hp field.
     * Why: Verifies bot mitigation: form rejects submission and does not create database record.
     */
    public function test_honeypot_trap_blocks_spam_bots(): void
    {
        Livewire::test(ContactForm::class)
            ->set('name', 'Spam Bot')
            ->set('phone', '+91 99999 99999')
            ->set('website_url_hp', 'http://malicious-spam-url.com')
            ->call('submit')
            ->assertHasErrors(['website_url_hp'])
            ->assertSet('isSubmitted', false);

        $this->assertDatabaseMissing('enquiries', [
            'name' => 'Spam Bot',
        ]);
    }

    /**
     * Security / Rate Limiting Test: Rapid repeated submissions trigger throttle.
     * Scenario: Attacker or buggy client submits form repeatedly.
     * Why: Verifies rate limiter prevents abuse and returns a throttling error.
     */
    public function test_rate_limiter_throttles_excessive_submissions(): void
    {
        $component = Livewire::test(ContactForm::class);

        // Submit up to limit (5 attempts)
        for ($i = 0; $i < 5; $i++) {
            $component->set('name', "User {$i}")
                ->set('phone', "+91 98290 1111{$i}")
                ->call('submit');
        }

        // 6th attempt must be rejected by RateLimiter
        $component->set('name', 'Excessive User')
            ->set('phone', '+91 98290 99999')
            ->call('submit')
            ->assertHasErrors(['phone']);
    }

    /**
     * Security / XSS Sanitization Test: HTML/Script tags are stripped safely.
     * Scenario: Attacker injects <script>alert(1)</script> in name or message.
     * Why: Verifies strip_tags in EnquiryService sanitizes payload before storage.
     */
    public function test_xss_payload_in_enquiry_is_sanitized(): void
    {
        $service = app(EnquiryService::class);

        $enquiry = $service->createEnquiry([
            'type' => 'contact',
            'name' => '<script>alert("XSS")</script>Amit Sharma',
            'phone' => '+91 98290 88888',
            'message' => '<b>Bold Message</b><iframe src="malicious.com"></iframe>',
        ]);

        $this->assertEquals('Amit Sharma', $enquiry->name);
        $this->assertStringNotContainsString('<script>', $enquiry->name);
        $this->assertStringNotContainsString('<iframe>', $enquiry->message);
    }
}

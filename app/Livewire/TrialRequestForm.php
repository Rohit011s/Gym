<?php

namespace App\Livewire;

use App\Models\Program;
use App\Services\EnquiryService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class TrialRequestForm extends Component
{
    public string $name = '';

    public string $phone = '';

    public ?string $program = '';

    public ?string $preferred_date = '';

    public ?string $preferred_time = '';

    public ?string $website_url_hp = '';

    public bool $isSubmitted = false;

    public string $confirmationMessage = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9\+\-\s\(\)]+$/'],
            'program' => ['nullable', 'string', 'max:100'],
            'preferred_date' => ['nullable', 'date'],
            'preferred_time' => ['nullable', 'string', 'max:50'],
            'website_url_hp' => ['nullable', 'max:0'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Please provide your full name.',
            'phone.required' => 'Please provide a valid phone number for callback confirmation.',
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }

    public function submit(EnquiryService $enquiryService): void
    {
        // 1. Rate limiting protection
        $rateLimitKey = 'trial-request:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('phone', "Too many trial requests from this network. Try again in {$seconds} seconds.");

            return;
        }

        RateLimiter::hit($rateLimitKey, 60);

        // 2. Validate
        $validated = $this->validate();

        // 3. Persist via EnquiryService
        $enquiryService->createEnquiry([
            'type' => 'trial',
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'program' => $validated['program'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'message' => 'Trial / Visit pass request submitted from website modal.',
            'website_url_hp' => $validated['website_url_hp'] ?? null,
        ], request()->ip(), request()->userAgent());

        $this->isSubmitted = true;
        // Strict blueprint rule: Must state "Trial Request Received", NEVER "Confirmed Appointment"
        $this->confirmationMessage = 'Trial Request Received. Our front desk coach will contact you within 4 hours to confirm your scheduled slot and arrival details.';

        $this->reset(['name', 'phone', 'program', 'preferred_date', 'preferred_time', 'website_url_hp']);
    }

    public function render()
    {
        $programs = Program::visible()->pluck('title')->all();

        return view('livewire.trial-request-form', [
            'programs' => $programs,
        ]);
    }
}

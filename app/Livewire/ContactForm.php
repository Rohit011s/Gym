<?php

namespace App\Livewire;

use App\Models\Program;
use App\Services\EnquiryService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';

    public string $phone = '';

    public ?string $email = '';

    public ?string $interest = '';

    public ?string $message = '';

    public ?string $website_url_hp = ''; // Honeypot field

    public bool $isSubmitted = false;

    public string $feedbackMessage = '';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9\+\-\s\(\)]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'interest' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
            'website_url_hp' => ['nullable', 'max:0'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'phone.required' => 'Please enter your contact phone number.',
            'phone.regex' => 'Please enter a valid phone number.',
            'email.email' => 'Please enter a valid email address.',
        ];
    }

    public function submit(EnquiryService $enquiryService): void
    {
        // 1. Rate limiting protection
        $rateLimitKey = 'contact-enquiry:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('phone', "Too many attempts. Please try again in {$seconds} seconds.");

            return;
        }

        RateLimiter::hit($rateLimitKey, 60);

        // 2. Validate inputs
        $validated = $this->validate();

        // 3. Persist via EnquiryService
        $enquiryService->createEnquiry([
            'type' => 'contact',
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'program' => $validated['interest'],
            'message' => $validated['message'],
            'website_url_hp' => $validated['website_url_hp'] ?? null,
        ], request()->ip(), request()->userAgent());

        $this->isSubmitted = true;
        $this->feedbackMessage = 'Thank you for reaching out! We have received your message and our training desk will call or WhatsApp you shortly.';

        // Reset inputs
        $this->reset(['name', 'phone', 'email', 'interest', 'message', 'website_url_hp']);
    }

    public function render()
    {
        $programs = Program::visible()->pluck('title')->all();

        return view('livewire.contact-form', [
            'programs' => $programs,
        ]);
    }
}

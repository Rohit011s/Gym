<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\GymSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class EnquiryService
{
    /**
     * Store and process a contact or trial enquiry safely.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function createEnquiry(array $data, ?string $ipAddress = null, ?string $userAgent = null): Enquiry
    {
        // 1. Honeypot check: If the hidden honeypot field is filled, reject as bot
        if (! empty($data['website_url_hp'])) {
            Log::warning('Honeypot triggered for enquiry submission', [
                'ip' => $ipAddress,
                'data' => array_diff_key($data, ['website_url_hp' => '']),
            ]);

            throw ValidationException::withMessages([
                'name' => ['Spam detected. Submission rejected.'],
            ]);
        }

        // 2. Normalize and sanitize inputs (strip scripts, tags, and untrusted elements)
        $cleanName = preg_replace('#<script(.*?)>(.*?)</script>#is', '', (string) ($data['name'] ?? ''));
        $name = strip_tags(trim($cleanName));

        $phone = preg_replace('/[^\d\+\-\s\(\)]/', '', trim((string) ($data['phone'] ?? '')));
        $email = ! empty($data['email']) ? filter_var(trim((string) $data['email']), FILTER_SANITIZE_EMAIL) : null;
        $type = in_array($data['type'] ?? 'contact', ['contact', 'trial', 'consultation'], true)
            ? $data['type']
            : 'contact';
        $program = ! empty($data['program']) ? strip_tags(trim((string) $data['program'])) : null;
        $preferredDate = ! empty($data['preferred_date']) ? $data['preferred_date'] : null;
        $preferredTime = ! empty($data['preferred_time']) ? strip_tags(trim((string) $data['preferred_time'])) : null;

        $cleanMessage = preg_replace('#<script(.*?)>(.*?)</script>#is', '', (string) ($data['message'] ?? ''));
        $message = ! empty($cleanMessage) ? strip_tags(trim($cleanMessage)) : null;

        // 3. Persist lead in database
        $enquiry = Enquiry::create([
            'type' => $type,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'program' => $program,
            'preferred_date' => $preferredDate,
            'preferred_time' => $preferredTime,
            'message' => $message,
            'status' => 'new',
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent ? substr($userAgent, 0, 255) : null,
        ]);

        // 4. Safe notification dispatch (never block or lose lead if mail fails)
        $this->notifyGymOwner($enquiry);

        return $enquiry;
    }

    /**
     * Send email notification to configured gym owner or log safely.
     */
    protected function notifyGymOwner(Enquiry $enquiry): void
    {
        try {
            $settings = GymSetting::current();
            Log::info("GymFlow New Lead Received [{$enquiry->type}]: {$enquiry->name} ({$enquiry->phone}) for {$settings->business_name}");
        } catch (\Throwable $e) {
            // Log failure; lead remains safely saved in MySQL/SQLite
            Log::error('Failed to notify gym owner about enquiry ID '.$enquiry->id, [
                'error' => $e->getMessage(),
            ]);
        }
    }
}

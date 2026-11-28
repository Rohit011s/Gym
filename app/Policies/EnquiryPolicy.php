<?php

namespace App\Policies;

use App\Models\Enquiry;
use App\Models\User;

class EnquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function view(User $user, Enquiry $enquiry): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return false; // Enquiries are created by public visitors via EnquiryService
    }

    public function update(User $user, Enquiry $enquiry): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function delete(User $user, Enquiry $enquiry): bool
    {
        return $user->isOwner(); // Only Owner can delete leads
    }
}

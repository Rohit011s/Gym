<?php

namespace App\Policies;

use App\Models\Facility;
use App\Models\User;

class FacilityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function view(User $user, Facility $facility): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function update(User $user, Facility $facility): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function delete(User $user, Facility $facility): bool
    {
        return $user->isOwner();
    }
}

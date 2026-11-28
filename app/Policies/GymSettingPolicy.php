<?php

namespace App\Policies;

use App\Models\GymSetting;
use App\Models\User;

class GymSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner();
    }

    public function view(User $user, GymSetting $gymSetting): bool
    {
        return $user->isOwner();
    }

    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, GymSetting $gymSetting): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, GymSetting $gymSetting): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\Trainer;
use App\Models\User;

class TrainerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function view(User $user, Trainer $trainer): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function update(User $user, Trainer $trainer): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function delete(User $user, Trainer $trainer): bool
    {
        return $user->isOwner();
    }
}

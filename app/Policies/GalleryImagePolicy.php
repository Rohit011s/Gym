<?php

namespace App\Policies;

use App\Models\GalleryImage;
use App\Models\User;

class GalleryImagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function view(User $user, GalleryImage $image): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function update(User $user, GalleryImage $image): bool
    {
        return $user->isOwner() || $user->isEditor();
    }

    public function delete(User $user, GalleryImage $image): bool
    {
        return $user->isOwner();
    }
}

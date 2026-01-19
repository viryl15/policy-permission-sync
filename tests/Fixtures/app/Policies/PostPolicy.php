<?php

namespace Tests\Fixtures\App\Policies;

use Tests\Fixtures\App\Models\Post;
use Illuminate\Foundation\Auth\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Post $post): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Post $post): bool
    {
        return true;
    }

    public function delete(User $user, Post $post): bool
    {
        return true;
    }

    // not allowed by default -> should be ignored
    public function customAbility(User $user): bool
    {
        return true;
    }
}

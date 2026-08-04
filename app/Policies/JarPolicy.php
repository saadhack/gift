<?php

namespace App\Policies;

use App\Models\Jar;
use App\Models\User;

class JarPolicy
{
    public function view(User $user, Jar $jar): bool
    {
        return $user->id === $jar->user_id;
    }

    public function update(User $user, Jar $jar): bool
    {
        return $user->id === $jar->user_id;
    }

    public function delete(User $user, Jar $jar): bool
    {
        return $user->id === $jar->user_id;
    }
}

<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IdeaPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Idea $idea)
    {
        return true;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, Idea $idea)
    {
        return $user->id === $idea->user_id || $user->isAdmin();
    }

    public function delete(User $user, Idea $idea)
    {
        return $user->id === $idea->user_id || $user->isAdmin();
    }

    public function vote(User $user, Idea $idea)
    {
        return $user->id !== $idea->user_id;
    }
}

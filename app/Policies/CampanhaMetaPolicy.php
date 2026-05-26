<?php

namespace App\Policies;

use App\Models\CampanhaMeta;
use App\Models\User;

class CampanhaMetaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, CampanhaMeta $campanhaMeta): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, CampanhaMeta $campanhaMeta): bool
    {
        return true;
    }

    public function delete(User $user, CampanhaMeta $campanhaMeta): bool
    {
        return true;
    }
}

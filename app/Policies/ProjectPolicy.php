<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine whether the user can view the project.
     */
    public function view(User $user, Project $project): bool
    {
        // User can view if they are the owner or a member
        return $user->id === $project->owner_id 
            || $project->members()->where('user_id', $user->id)->exists();
    }

    /**
     * Determine whether the user can update the project.
     */
    public function update(User $user, Project $project): bool
    {
        // User can update if they are the owner or an admin member
        if ($user->id === $project->owner_id) {
            return true;
        }
        
        $member = $project->members()->where('user_id', $user->id)->first();
        return $member && $member->pivot->role === 'admin';
    }

    /**
     * Determine whether the user can add members.
     */
    public function addMember(User $user, Project $project): bool
    {
        // User can add members if they are the owner or an admin member
        if ($user->id === $project->owner_id) {
            return true;
        }
        
        $member = $project->members()->where('user_id', $user->id)->first();
        return $member && $member->pivot->role === 'admin';
    }

    /**
     * Determine whether the user can remove members.
     */
    public function removeMember(User $user, Project $project): bool
    {
        return $this->addMember($user, $project);
    }
}
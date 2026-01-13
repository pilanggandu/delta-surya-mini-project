<?php

namespace App\Policies;

use App\Models\Encounter;
use App\Models\User;

class EncounterPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function create(User $user): bool
    {
        return $user->role === 'doctor';
    }

    public function view(User $user, Encounter $encounter): bool
    {
        return in_array($user->role, ['doctor'], true)
            && (string) $encounter->doctor_id === (string) $user->id;
    }

    public function update(User $user, Encounter $encounter): bool
    {
        if ($encounter->prescription && $encounter->prescription->isLocked()) {
            return false;
        }
        
        return $this->view($user, $encounter);
    }
}

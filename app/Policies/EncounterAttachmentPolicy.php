<?php

namespace App\Policies;

use App\Models\Encounter;
use App\Models\EncounterAttachment;
use App\Models\User;

class EncounterAttachmentPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function upload(User $user, Encounter $encounter): bool
    {
        return in_array($user->role, ['doctor'], true)
            && (string) $encounter->doctor_id === (string) $user->id;
    }

    public function delete(User $user, EncounterAttachment $attachment): bool
    {
        return in_array($user->role, ['doctor'], true)
            && (string) $attachment->uploaded_by === (string) $user->id;
    }
}

<?php

namespace Nodeloc\Referral\Access;

use Flarum\User\User;
use Nodeloc\Referral\ReferralRecord;

class ReferralRecordPolicy
{
    public function view(User $actor, ReferralRecord $record)
    {
        return $actor->id === $record->user_id || $actor->isAdmin();
    }

    public function create(User $actor)
    {
        return $actor->isGuest() === false;
    }

    public function update(User $actor, ReferralRecord $record)
    {
        return $actor->id === $record->user_id || $actor->isAdmin();
    }

    public function delete(User $actor, ReferralRecord $record)
    {
        return $actor->isAdmin();
    }
}
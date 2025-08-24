<?php

namespace Nodeloc\Referral\Listeners;

use Flarum\User\Event\Activated;
use Flarum\User\User;
use Nodeloc\Referral\ReferralRecordRepository;

class RewardUser
{
    protected $referralRecordRepository;

    public function __construct(ReferralRecordRepository $referralRecordRepository)
    {
        $this->referralRecordRepository = $referralRecordRepository;
    }

    public function handle(Activated $event)
    {
        $user = $event->user;

        // Logic to reward the user for activation
        $this->referralRecordRepository->rewardUser($user);
    }
}
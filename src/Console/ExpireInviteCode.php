<?php

namespace Nodeloc\Referral\Console;

use Flarum\Console\AbstractCommand;
use Nodeloc\Referral\ReferralRecordRepository;

class ExpireInviteCode extends AbstractCommand
{
    protected $signature = 'doorman:expire_invite_code';
    protected $description = 'Expire invite codes that are no longer valid';

    protected $referralRecordRepository;

    public function __construct(ReferralRecordRepository $referralRecordRepository)
    {
        parent::__construct();
        $this->referralRecordRepository = $referralRecordRepository;
    }

    public function handle()
    {
        $expiredRecords = $this->referralRecordRepository->expireOldInviteCodes();

        $this->info('Expired invite codes: ' . count($expiredRecords));
    }
}
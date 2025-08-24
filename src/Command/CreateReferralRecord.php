<?php

namespace Nodeloc\Referral\Command;

use Flarum\Console\AbstractCommand;
use Nodeloc\Referral\Repository\ReferralRecordRepository;
use Nodeloc\Referral\Validator\ReferralRecordValidator;

class CreateReferralRecord extends AbstractCommand
{
    protected $referralRecordRepository;
    protected $referralRecordValidator;

    public function __construct(ReferralRecordRepository $referralRecordRepository, ReferralRecordValidator $referralRecordValidator)
    {
        parent::__construct();
        $this->referralRecordRepository = $referralRecordRepository;
        $this->referralRecordValidator = $referralRecordValidator;
    }

    protected function configure()
    {
        $this->setName('referral:create')
            ->setDescription('Create a new referral record');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        // Logic to create a referral record
        // Validate input, create record, and output result
    }
}
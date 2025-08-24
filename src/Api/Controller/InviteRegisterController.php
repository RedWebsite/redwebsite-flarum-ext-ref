<?php

namespace Nodeloc\Referral\Api\Controller;

use Flarum\Api\Controller\AbstractCreateController;
use Flarum\Http\RequestUtil;
use Flarum\User\User;
use Illuminate\Support\Arr;
use Nodeloc\Referral\ReferralRecordRepository;
use Psr\Http\Message\ServerRequestInterface;
use Tobscure\JsonApi\Document;

class InviteRegisterController extends AbstractCreateController
{
    protected $referralRecordRepository;

    public function __construct(ReferralRecordRepository $referralRecordRepository)
    {
        $this->referralRecordRepository = $referralRecordRepository;
    }

    protected function data(ServerRequestInterface $request, Document $document)
    {
        $data = $request->getParsedBody();

        // Validate and process the invite registration data
        // ...

        return $this->referralRecordRepository->create($data);
    }
}
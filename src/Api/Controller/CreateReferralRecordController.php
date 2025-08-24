<?php

namespace Nodeloc\Referral\Api\Controller;

use Flarum\Api\Controller\AbstractCreateController;
use Flarum\Http\RequestUtil;
use Flarum\User\User;
use Nodeloc\Referral\ReferralRecordRepository;
use Psr\Http\Message\ServerRequestInterface;
use Tobscure\JsonApi\Document;

class CreateReferralRecordController extends AbstractCreateController
{
    protected $referralRecordRepository;

    public function __construct(ReferralRecordRepository $referralRecordRepository)
    {
        $this->referralRecordRepository = $referralRecordRepository;
    }

    protected function data(ServerRequestInterface $request, Document $document)
    {
        $actor = RequestUtil::getActor($request);
        $data = $request->getParsedBody();

        // Validate and create the referral record
        return $this->referralRecordRepository->create($data, $actor);
    }
}
<?php

namespace Nodeloc\Referral\Api\Controller;

use Flarum\Api\Controller\AbstractListController;
use Flarum\Http\RequestUtil;
use Nodeloc\Referral\ReferralRecordRepository;
use Psr\Http\Message\ServerRequestInterface;
use Tobscure\JsonApi\Document;

class ListReferralRecordController extends AbstractListController
{
    protected $referralRecordRepository;

    public function __construct(ReferralRecordRepository $referralRecordRepository)
    {
        $this->referralRecordRepository = $referralRecordRepository;
    }

    protected function data(ServerRequestInterface $request, Document $document)
    {
        $user = RequestUtil::getActor($request);
        return $this->referralRecordRepository->getForUser($user);
    }
}
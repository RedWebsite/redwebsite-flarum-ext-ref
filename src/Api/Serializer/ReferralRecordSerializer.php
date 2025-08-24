<?php

namespace Nodeloc\Referral\Api\Serializer;

use Flarum\Api\Serializer\AbstractSerializer;
use Nodeloc\Referral\ReferralRecord;

class ReferralRecordSerializer extends AbstractSerializer
{
    protected $type = 'referralRecords';

    public function getDefaultAttributes($referralRecord, $request)
    {
        return [
            'id' => $referralRecord->id,
            'user_id' => $referralRecord->user_id,
            'code' => $referralRecord->code,
            'created_at' => $referralRecord->created_at,
            'updated_at' => $referralRecord->updated_at,
        ];
    }
}
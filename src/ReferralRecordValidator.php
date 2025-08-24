<?php

namespace Nodeloc\Referral;

class ReferralRecordValidator
{
    protected $errors = [];

    public function validate(array $data)
    {
        $this->errors = [];

        if (empty($data['referral_code'])) {
            $this->errors['referral_code'] = 'Referral code is required.';
        }

        if (empty($data['user_id'])) {
            $this->errors['user_id'] = 'User ID is required.';
        }

        return $this->errors;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}
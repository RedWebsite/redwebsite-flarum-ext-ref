<?php

namespace Nodeloc\Referral;

use Illuminate\Database\Eloquent\Model;

class ReferralRecord extends Model
{
    protected $table = 'referral_records';

    protected $fillable = [
        'referrer_id',
        'referee_id',
        'code',
        'created_at',
        'updated_at',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referee()
    {
        return $this->belongsTo(User::class, 'referee_id');
    }
}
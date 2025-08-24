<?php

/*
 * This file is part of redwebsite/flarum-ext-ref.
 *
 * Copyright (c) 2023 Redwebsite.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Redwebsite\Referral;

use Flarum\Extend;
use Illuminate\Console\Scheduling\Event;
use Redwebsite\Referral\Api\Controller\CreateReferralRecordController;
use Redwebsite\Referral\Api\Controller\InviteRegisterController;
use Redwebsite\Referral\Api\Controller\ListReferralRecordController;
use Flarum\User\Event\Activated as UserActivated;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__ . '/js/dist/forum.js')
        ->css(__DIR__ . '/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__ . '/js/dist/admin.js')
        ->css(__DIR__ . '/less/admin.less'),

    new Extend\Locales(__DIR__ . '/locale'),

    // Frontend routes
    (new Extend\Frontend('forum'))
        ->route('/store', 'redwebsite.referral.store.index')
        ->route('/signup', 'redwebsite_signup')
        ->route('/signup/{doorkey}', 'redwebsite_signup_invite'),
    
    // Backend routes
    (new Extend\Routes('api'))
        ->post('/store/referral', 'redwebsite.store.referral.create', CreateReferralRecordController::class)
        ->get('/store/referral/show', 'redwebsite.store.referral.show', ListReferralRecordController::class),
    
    // Settings serialization
    (new Extend\Settings())
        ->serializeToForum('invite_code_price', 'redwebsite-flarum-ext-ref.price',)
        ->serializeToForum('invite_code_max_number', 'redwebsite-flarum-ext-ref.max_number',)
        ->serializeToForum('invite_code_expires', 'redwebsite-flarum-ext-ref.expires',)
        ->serializeToForum('invite_code_reward', 'redwebsite-flarum-ext-ref.reward',),
    
    // Policy
    (new Extend\Policy())
        ->modelPolicy(ReferralRecord::class, Access\ReferralRecordPolicy::class),
    
    // Console commands
    (new Extend\Console())
        ->command(Console\ExpireInviteCode::class)
        ->schedule('doorman:expire_invite_code', function (Event $event) {
            $event->daily();
        }),
    
    // Event listeners
    (new Extend\Event())
        ->listen(UserActivated::class, Listeners\RewardUser::class),
];
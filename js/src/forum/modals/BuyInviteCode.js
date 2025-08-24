// This file defines a modal component for buying invite codes.

import Modal from 'flarum/components/Modal';
import Button from 'flarum/components/Button';
import app from 'flarum/forum/app';
import Stream from 'flarum/common/utils/Stream';

export default class BuyInviteCodeModal extends Modal {
  oninit(vnode) {
    super.oninit(vnode);
    this.inviteCodeCount = Stream(1); // Default to 1 invite code
    this.price = app.forum.attribute('invite_code_price');
  }

  className() {
    return 'BuyInviteCodeModal Modal--small';
  }

  title() {
    return app.translator.trans('nodeloc-referral.forum.modals.buy_invite_code.title');
  }

  content() {
    return (
      <div className="Modal-body">
        <div className="Form">
          <div className="Form-group">
            <label>{app.translator.trans('nodeloc-referral.forum.modals.buy_invite_code.label')}</label>
            <input
              type="number"
              min="1"
              value={this.inviteCodeCount()}
              oninput={e => this.inviteCodeCount(e.target.value)}
            />
          </div>
          <div className="Form-group">
            <p>{app.translator.trans('nodeloc-referral.forum.modals.buy_invite_code.price', { price: this.price })}</p>
          </div>
        </div>
      </div>
    );
  }

  footer() {
    return (
      <div className="Modal-footer">
        {Button.component({
          className: 'Button Button--primary',
          onclick: () => this.buyInviteCode(),
          children: app.translator.trans('nodeloc-referral.forum.modals.buy_invite_code.button'),
        })}
        {Button.component({
          className: 'Button Button--secondary',
          onclick: () => this.hide(),
          children: app.translator.trans('common.cancel'),
        })}
      </div>
    );
  }

  buyInviteCode() {
    const count = this.inviteCodeCount();
    // Logic to handle the purchase of invite codes
    // This would typically involve an API call to process the purchase
    console.log(`Buying ${count} invite code(s)`);
    this.hide();
  }
}
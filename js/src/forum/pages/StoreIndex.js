// filepath: redwebsite-flarum-ext-ref/redwebsite-flarum-ext-ref/js/src/forum/pages/StoreIndex.js
import app from 'flarum/forum/app';
import Component from 'flarum/common/Component';

export default class StoreIndex extends Component {
  view() {
    return (
      <div className="StoreIndex">
        <h1>{app.translator.trans('nodeloc.referral.store.title')}</h1>
        <p>{app.translator.trans('nodeloc.referral.store.description')}</p>
        {/* Additional store content can be added here */}
      </div>
    );
  }
}
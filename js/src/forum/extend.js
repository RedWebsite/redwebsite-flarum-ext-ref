import app from 'flarum/forum/app';
import SignupPage from './pages/SignupPage';
import StoreIndex from './pages/StoreIndex';
import RedirectToHomeAndOpenModalPage from './pages/RedirectToHomeAndOpenModalPage';

app.initializers.add('redwebsite/flarum-ext-ref', () => {
  app.routes['nodeloc_signup'] = { path: '/signup', component: SignupPage };
  app.routes['nodeloc.referral.store.index'] = { path: '/store', component: StoreIndex };
  app.routes['nodeloc_signup_invite'] = { path: '/signup/:doorkey', component: RedirectToHomeAndOpenModalPage };
});
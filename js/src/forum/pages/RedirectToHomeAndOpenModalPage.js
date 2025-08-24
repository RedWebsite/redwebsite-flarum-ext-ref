import app from 'flarum/forum/app';
import Component from 'flarum/common/Component';

export default class RedirectToHomeAndOpenModalPage extends Component {
  oninit(vnode) {
    super.oninit(vnode);
    // Redirect to home page
    app.history.push(app.route('home'));
    // Open the modal (you can replace 'YourModal' with the actual modal you want to open)
    app.modal.show(YourModal);
  }

  view() {
    return null; // This component does not render anything
  }
}
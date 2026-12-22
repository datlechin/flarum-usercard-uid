import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import UserCard from 'flarum/forum/components/UserCard';

app.initializers.add('datlechin-usercard-uid', () => {
  extend(UserCard.prototype, 'infoItems', function (items) {
    items.add('uid', app.translator.trans('datlechin-usercard-uid.forum.user.id_text', { id: this.attrs.user.id() }), 60);
  });
});

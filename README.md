# Messages Replies (Elgg 7.x)

A separate plugin that works alongside the core **Messages** plugin. When you open an
incoming message (`/messages/read/{guid}`), it shows the whole conversation around it:
"Earlier in this conversation" above the message and "Replies" below it.

## Installation

### Manual
1. Put the `messages_replies` folder in the `mod/` folder of your Elgg installation.
2. Activate the plugin under Administration > Plugins. It must load after `messages`.
3. Optional: in the plugin settings, "Return to the original message after sending a reply" (on by default).

### Composer
```
composer require valmiki/messages_replies
```
The package has type `elgg-plugin` and is installed into `mod/messages_replies` by `composer/installers`.

## How it works
- Every new message (both copies: the recipient's inbox copy and the sender's sent copy)
  gets the metadata `conversation_id`. A reply inherits the conversation id of the message
  it replies to.
- An incoming message shows the whole conversation: earlier messages above it and replies
  below it, from both participants, oldest first, with sender and time. Deleted messages
  disappear from these lists too.
- The core plugin is not modified: this plugin uses view extensions on `object/messages`
  and a `response` event on `action:messages/send`.

## Disabling or removing
The plugin never changes or deletes messages. It only adds the `conversation_id` metadata
to new messages. If you disable the plugin, the Messages plugin works exactly as before
and ignores that metadata. If you enable it again later, the conversations are back.

## Limitations
Messages created before the plugin was installed have no conversation id. For those, the
plugin only shows the direct replies the owner sent to that message (the link the core
already stores), and no earlier messages. When someone replies to such an old message, a
conversation starts from that message onwards.

## License
GPL-2.0-only, see `LICENSE`.

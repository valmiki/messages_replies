<?php

use Elgg\MessagesReplies\Conversation;
use Elgg\MessagesReplies\ResponseHandler;

return [
	'plugin' => [
		'name' => 'Messages: antwoorden tonen',
		'activate_on_install' => true,
		'dependencies' => [
			'messages' => [
				'position' => 'after',
			],
		],
	],
	'settings' => [
		'redirect_to_original' => true,
	],
	'events' => [
		'create:after' => [
			'object' => [
				Conversation::class . '::assign' => [],
			],
		],
		'response' => [
			'action:messages/send' => [
				ResponseHandler::class . '::redirectToOriginal' => [],
			],
		],
	],
	'view_extensions' => [
		'object/messages' => [
			// eerdere berichten in het gesprek boven het bericht
			'messages_replies/earlier' => [
				'priority' => 400,
			],
			// antwoorden direct onder het bericht (en boven het antwoordformulier)
			'messages_replies/replies' => [],
		],
		'elgg.css' => [
			'messages_replies/css' => [],
		],
	],
];

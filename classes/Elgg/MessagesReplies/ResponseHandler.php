<?php

namespace Elgg\MessagesReplies;

use Elgg\Http\ResponseBuilder;

/**
 * Past de response van de action messages/send aan
 */
class ResponseHandler {

	/**
	 * Stuur de gebruiker na het versturen van een antwoord terug naar het
	 * originele bericht, zodat het antwoord daar direct zichtbaar is.
	 *
	 * @param \Elgg\Event $event 'response', 'action:messages/send'
	 *
	 * @return null|ResponseBuilder
	 */
	public static function redirectToOriginal(\Elgg\Event $event): ?ResponseBuilder {
		$response = $event->getValue();
		if (!$response instanceof ResponseBuilder || !$response->isOk()) {
			return null;
		}

		if (!(bool) elgg_get_plugin_setting('redirect_to_original', 'messages_replies', true)) {
			return null;
		}

		$original_guid = (int) get_input('original_guid');
		if (empty($original_guid)) {
			return null;
		}

		$original = get_entity($original_guid);
		if (!$original instanceof \ElggMessage) {
			return null;
		}

		$response->setForwardURL($original->getURL());

		return $response;
	}
}

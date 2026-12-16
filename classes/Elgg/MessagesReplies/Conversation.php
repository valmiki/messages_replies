<?php

namespace Elgg\MessagesReplies;

/**
 * Houdt per bericht bij tot welk gesprek het hoort
 *
 * De core Messages-plugin maakt per verstuurd bericht twee kopieën: één in het
 * postvak in van de ontvanger en één bij de verzonden berichten van de afzender.
 * Alleen de verzonden kopie van een antwoord wordt (via de relatie 'reply') aan
 * het origineel gekoppeld. Daardoor is het vervolg van een gesprek niet terug te
 * vinden. Deze class geeft beide kopieën van elk nieuw bericht een gezamenlijk
 * gesprek-id (metadata 'conversation_id').
 */
class Conversation {

	/**
	 * Naam van de metadata met het gesprek-id
	 */
	public const METADATA_NAME = 'conversation_id';

	/**
	 * Gesprek-id's die in dit request al zijn bepaald, per bericht-inhoud,
	 * zodat beide kopieën van hetzelfde bericht hetzelfde id krijgen
	 *
	 * @var array<string, int>
	 */
	protected static array $pending = [];

	/**
	 * Geef een nieuw opgeslagen bericht een gesprek-id
	 *
	 * @param \Elgg\Event $event 'create:after', 'object'
	 *
	 * @return void
	 */
	public static function assign(\Elgg\Event $event): void {
		$message = $event->getObject();
		if (!$message instanceof \ElggMessage || !empty($message->{self::METADATA_NAME})) {
			return;
		}

		elgg_call(ELGG_IGNORE_ACCESS, function() use ($message) {
			$key = self::getPendingKey($message);
			if (isset(self::$pending[$key])) {
				// tweede kopie van hetzelfde bericht
				$conversation_id = self::$pending[$key];
				unset(self::$pending[$key]);
			} else {
				$conversation_id = self::getConversationIdFromOriginal() ?: (int) $message->guid;
				self::$pending[$key] = $conversation_id;
			}

			$message->{self::METADATA_NAME} = $conversation_id;
		});
	}

	/**
	 * Bepaal het gesprek-id van het bericht waarop wordt geantwoord
	 * (het formulierveld original_guid van de core action messages/send)
	 *
	 * @return int 0 als dit geen antwoord is
	 */
	protected static function getConversationIdFromOriginal(): int {
		$original_guid = (int) get_input('original_guid');
		if (empty($original_guid)) {
			return 0;
		}

		$original = get_entity($original_guid);
		if (!$original instanceof \ElggMessage) {
			return 0;
		}

		$conversation_id = (int) $original->{self::METADATA_NAME};
		if (empty($conversation_id)) {
			// bericht van vóór deze plugin: start het gesprek bij het origineel
			$conversation_id = (int) $original->guid;
			$original->{self::METADATA_NAME} = $conversation_id;
		}

		return $conversation_id;
	}

	/**
	 * Sleutel die beide kopieën van één bericht gemeen hebben
	 *
	 * @param \ElggMessage $message bericht
	 *
	 * @return string
	 */
	protected static function getPendingKey(\ElggMessage $message): string {
		return md5(implode('|', [
			(int) $message->fromId,
			(int) $message->toId,
			(string) $message->title,
			(string) $message->description,
		]));
	}
}

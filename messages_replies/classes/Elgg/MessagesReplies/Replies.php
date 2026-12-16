<?php

namespace Elgg\MessagesReplies;

use Elgg\Database\Clauses\OrderByClause;
use Elgg\Database\QueryBuilder;

/**
 * Haalt het vervolg van een gesprek op
 */
class Replies {

	/**
	 * Berichten die na dit bericht zijn gestuurd
	 */
	public const AFTER = 'after';

	/**
	 * Berichten die aan dit bericht voorafgingen
	 */
	public const BEFORE = 'before';

	/**
	 * Geeft de berichten die vóór of na dit bericht in hetzelfde gesprek zijn gestuurd,
	 * gezien vanuit de eigenaar van het bericht (zijn postvak in én verzonden
	 * berichten), oudste eerst.
	 *
	 * Voor berichten zonder gesprek-id (van vóór deze plugin) wordt teruggevallen
	 * op de core-koppeling: alleen de directe antwoorden van de eigenaar.
	 * Eerdere berichten zijn dan niet te bepalen.
	 *
	 * @param \ElggMessage $message   het (ontvangen) bericht
	 * @param string       $direction self::AFTER of self::BEFORE
	 *
	 * @return \ElggMessage[]
	 */
	public static function get(\ElggMessage $message, string $direction = self::AFTER): array {
		$after = $direction !== self::BEFORE;

		$options = [
			'type' => 'object',
			'subtype' => 'messages',
			'owner_guid' => $message->owner_guid,
			'order_by' => new OrderByClause('e.time_created', 'ASC'),
			'limit' => false,
		];

		$conversation_id = (int) $message->{Conversation::METADATA_NAME};
		if (!empty($conversation_id)) {
			$time_created = (int) $message->time_created;
			$guid = (int) $message->guid;

			$options['metadata_name_value_pairs'] = [
				'name' => Conversation::METADATA_NAME,
				'value' => $conversation_id,
			];
			$options['wheres'][] = function(QueryBuilder $qb, $main_alias) use ($time_created, $guid, $after) {
				$op = $after ? '>' : '<';
				return $qb->merge([
					$qb->compare("{$main_alias}.guid", '!=', $guid, ELGG_VALUE_INTEGER),
					$qb->merge([
						$qb->compare("{$main_alias}.time_created", $op, $time_created, ELGG_VALUE_INTEGER),
						$qb->merge([
							$qb->compare("{$main_alias}.time_created", '=', $time_created, ELGG_VALUE_INTEGER),
							$qb->compare("{$main_alias}.guid", $op, $guid, ELGG_VALUE_INTEGER),
						]),
					], 'OR'),
				]);
			};
		} elseif (!$after) {
			return [];
		} else {
			$options['relationship'] = 'reply';
			$options['relationship_guid'] = $message->guid;
			$options['inverse_relationship'] = true;
		}

		return (array) elgg_get_entities($options);
	}
}

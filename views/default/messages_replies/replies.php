<?php
/**
 * Toont eerdere berichten of antwoorden bij een volledig weergegeven inkomend bericht
 *
 * Extensie op de view object/messages
 *
 * @uses $vars['entity']    het bericht
 * @uses $vars['full_view'] alleen bij volledige weergave
 * @uses $vars['messages_replies_direction'] 'before' of 'after' (standaard)
 */

use Elgg\MessagesReplies\Replies;

if (!elgg_extract('full_view', $vars)) {
	return;
}

$entity = elgg_extract('entity', $vars);
if (!$entity instanceof \ElggMessage) {
	return;
}

// alleen bij inkomende berichten (het bericht staat in het postvak in van de pagina-eigenaar)
$page_owner_guid = elgg_get_page_owner_guid();
if (empty($page_owner_guid) || (int) $entity->toId !== $page_owner_guid) {
	return;
}

$direction = elgg_extract('messages_replies_direction', $vars, Replies::AFTER);
$replies = Replies::get($entity, $direction);
if (empty($replies)) {
	return;
}

$list = elgg_view_entity_list($replies, [
	'item_view' => 'messages_replies/reply',
	'list_class' => 'messages-replies-list',
	'pagination' => false,
	'full_view' => false,
]);

$is_before = $direction === Replies::BEFORE;

echo elgg_view_module('info', elgg_echo($is_before ? 'messages_replies:title:before' : 'messages_replies:title', [count($replies)]), $list, [
	'class' => ['messages-replies', $is_before ? 'mbl' : 'mtl'],
	'id' => $is_before ? 'messages-replies-before' : 'messages-replies',
]);

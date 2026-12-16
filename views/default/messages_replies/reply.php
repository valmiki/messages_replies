<?php
/**
 * Een enkel antwoord in de lijst onder het originele bericht
 *
 * @uses $vars['entity'] het antwoord (verzonden kopie)
 */

$entity = elgg_extract('entity', $vars);
if (!$entity instanceof \ElggMessage) {
	return;
}

$sender = $entity->getSender();

$icon = '';
if ($sender instanceof \ElggUser) {
	$icon = elgg_view_entity_icon($sender, 'small');
	$sender_name = $sender->getDisplayName();
} else {
	$sender_name = elgg_echo('messages:deleted_sender');
}

$title = elgg_view('output/url', [
	'href' => $entity->getURL(),
	'text' => $entity->getDisplayName(),
	'is_trusted' => true,
]);

$subtitle = elgg_echo('messages_replies:byline', [
	$sender_name,
	elgg_view_friendly_time($entity->time_created),
]);

$body = elgg_format_element('div', ['class' => 'messages-replies-title'], $title);
$body .= elgg_format_element('div', ['class' => 'elgg-subtext'], $subtitle);
$body .= elgg_view('output/longtext', [
	'value' => $entity->description,
	'class' => 'mts',
]);

echo elgg_view_image_block($icon, $body, ['class' => 'messages-replies-item']);

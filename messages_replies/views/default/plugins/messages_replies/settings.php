<?php
/**
 * Plugin-instellingen
 *
 * @uses $vars['entity'] de plugin
 */

/** @var \ElggPlugin $plugin */
$plugin = elgg_extract('entity', $vars);

echo elgg_view_field([
	'#type' => 'switch',
	'#label' => elgg_echo('messages_replies:settings:redirect_to_original'),
	'#help' => elgg_echo('messages_replies:settings:redirect_to_original:help'),
	'name' => 'params[redirect_to_original]',
	'value' => $plugin->redirect_to_original,
]);

<?php
/**
 * Toont de berichten die aan een inkomend bericht voorafgingen
 *
 * Extensie op de view object/messages met prioriteit < 500, zodat het blok
 * boven het bericht staat
 */

$vars['messages_replies_direction'] = \Elgg\MessagesReplies\Replies::BEFORE;

echo elgg_view('messages_replies/replies', $vars);

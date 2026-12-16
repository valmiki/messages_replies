# Messages: antwoorden tonen (Elgg 7.x)

Aparte plugin naast de core **Messages**-plugin. Bij het openen van een inkomend
bericht (`/messages/read/{guid}`) verschijnt onder het bericht een blok
"Antwoorden (n)" met de antwoorden die op dat bericht zijn gestuurd.

## Installatie
1. Zet de map `messages_replies` in de `mod/`-map van je Elgg-installatie.
2. Activeer de plugin in Beheer > Plugins. De plugin moet ná `messages` laden.
3. Optioneel: Plugin-instellingen > "Na het versturen van een antwoord terug naar het originele bericht" (staat standaard aan).

## Werking
- Elk nieuw bericht (beide kopieën: postvak in én verzonden) krijgt metadata
  `conversation_id`. Een antwoord neemt het gesprek-id van het originele bericht over.
- Bij een inkomend bericht staat het hele gesprek: boven het bericht "Eerder in dit
  gesprek", eronder "Antwoorden". Berichten van beide partijen, oudste eerst, met
  afzender en tijd. Verwijderde berichten verdwijnen ook uit deze lijst.
- Er wordt niets in de core-plugin aangepast: de plugin werkt via een view-extensie
  op `object/messages` en een `response`-event op `action:messages/send`.

## Uitschakelen of verwijderen
De plugin wijzigt en verwijdert geen berichten. Hij voegt alleen de metadata
`conversation_id` toe aan nieuwe berichten. Schakel je de plugin uit, dan werkt de
Messages-plugin precies zoals voorheen en wordt die metadata genegeerd. Zet je de
plugin later weer aan, dan zijn de gesprekken er weer.

## Beperking
Berichten van vóór de installatie hebben geen gesprek-id. Daarbij toont de plugin
alleen de directe antwoorden die de eigenaar op dat bericht heeft gestuurd (de
koppeling die de core zelf al legt). Wordt er op zo'n oud bericht geantwoord, dan
start vanaf dat bericht alsnog een gesprek.

## Installatie via Composer
```
composer require valmiki/messages_replies
```
Het pakket heeft type `elgg-plugin` en wordt via `composer/installers` in `mod/messages_replies` gezet.

## Licentie
GPL-2.0-only, zie `LICENSE`.

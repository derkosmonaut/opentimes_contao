<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['tl_oh_schedule']['title'] = ['Bezeichnung', 'z. B. „Standard“ oder „Sommer“.'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['type'] = ['Art', 'Standardzeiten gelten immer, Saisonzeiten nur im angegebenen Zeitraum.'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['start'] = ['Saisonbeginn', 'Erster Tag der Saison (zählt mit).'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['stop'] = ['Saisonende', 'Letzter Tag der Saison (zählt mit).'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['recurring'] = ['Jährlich wiederholen', 'Die Saison gilt jedes Jahr im selben Zeitraum.'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['priority'] = ['Priorität', 'Bei überlappenden Saisons gewinnt die höhere Zahl.'];

$GLOBALS['TL_LANG']['tl_oh_schedule']['types'] = [
    'default' => 'Standardzeiten',
    'season' => 'Saisonzeiten',
];

$GLOBALS['TL_LANG']['tl_oh_schedule']['notice'] = ['Hinweise zur Saison', 'Gelten nur, solange diese Saison aktiv ist, z. B. „Witterungsabhängig“. Eine Zeile je Hinweis.'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['notice_legend'] = 'Hinweise';
$GLOBALS['TL_LANG']['tl_oh_schedule']['title_legend'] = 'Zeitplan';
$GLOBALS['TL_LANG']['tl_oh_schedule']['season_legend'] = 'Saison';

$GLOBALS['TL_LANG']['tl_oh_schedule']['edit'] = ['Zeitplan bearbeiten', 'Zeitplan ID %s bearbeiten'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['copy'] = ['Zeitplan duplizieren', 'Zeitplan ID %s duplizieren'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['copyChilds'] = ['Zeitplan mit Zeitfenstern duplizieren', 'Zeitplan mit Zeitfenstern duplizieren (ID %s)'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['slots'] = ['Zeitfenster', 'Zeitfenster von Zeitplan ID %s'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['delete'] = ['Zeitplan löschen', 'Zeitplan ID %s löschen'];
$GLOBALS['TL_LANG']['tl_oh_schedule']['show'] = ['Details', 'Details von Zeitplan ID %s'];

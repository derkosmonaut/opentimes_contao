<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Derkosmonaut\OpenTimesBundle\Security\AccessPolicy;

/*
 * Rechte für die Öffnungszeiten: welche Bereiche die Gruppe bearbeiten darf.
 * Ohne Auswahl gilt voller Zugriff (wie bisher).
 */
$GLOBALS['TL_DCA']['tl_user']['fields']['opentimes_permissions'] = [
    'inputType' => 'checkbox',
    'options' => AccessPolicy::ALL,
    'reference' => &$GLOBALS['TL_LANG']['tl_user']['opentimes_permission_names'],
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => 'blob NULL',
];

$manipulator = PaletteManipulator::create()
    ->addLegend('opentimes_legend')
    ->addField('opentimes_permissions', 'opentimes_legend', PaletteManipulator::POSITION_APPEND);

$manipulator
    ->applyToPalette('extend', 'tl_user')
    ->applyToPalette('custom', 'tl_user');

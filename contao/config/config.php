<?php

declare(strict_types=1);

// Rechte der Benutzergruppe (werden aus den Gruppen in den Benutzer übernommen)
$GLOBALS['TL_PERMISSIONS'][] = 'opentimes_permissions';

// Backend-Modul im Bereich "Inhalte"
$GLOBALS['BE_MOD']['content']['opentimes'] = [
    'tables' => [
        'tl_oh_location',
        'tl_oh_schedule',
        'tl_oh_slot',
        'tl_oh_exception',
        'tl_oh_closure',
    ],
];

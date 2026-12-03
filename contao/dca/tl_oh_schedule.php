<?php

declare(strict_types=1);

use Contao\DataContainer;
use Contao\DC_Table;

/*
 * Zeitplan = Wochenraster. Typ "default" ist der Standardplan des Ortes,
 * Typ "season" ein Saisonplan mit Gültigkeitszeitraum und Priorität.
 * Die eigentlichen Zeitfenster hängen als tl_oh_slot daran.
 */
$GLOBALS['TL_DCA']['tl_oh_schedule'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'ptable' => 'tl_oh_location',
        'ctable' => ['tl_oh_slot'],
        'sql' => [
            'keys' => ['id' => 'primary', 'pid' => 'index'],
        ],
    ],
    'list' => [
        'sorting' => [
            'mode' => DataContainer::MODE_PARENT,
            'fields' => ['type', 'start'],
            'headerFields' => ['title', 'city'],
            'panelLayout' => 'filter;search,limit',
        ],
        'global_operations' => [
            'all' => [
                'href' => 'act=select',
                'class' => 'header_edit_all',
                'attributes' => 'onclick="Backend.getScrollOffset()" accesskey="e"',
            ],
        ],
        'operations' => [
            'edit' => ['href' => 'act=edit', 'icon' => 'edit.svg'],
            'copy' => ['href' => 'act=copy', 'icon' => 'copy.svg'],
            'copyChilds' => ['href' => 'act=copy&amp;childs=1', 'icon' => 'copychilds.svg'],
            'slots' => ['href' => 'table=tl_oh_slot', 'icon' => 'children.svg'],
            'delete' => [
                'href' => 'act=delete',
                'icon' => 'delete.svg',
                'attributes' => 'onclick="if(!confirm(\''.($GLOBALS['TL_LANG']['MSC']['deleteConfirm'] ?? null).'\'))return false;Backend.getScrollOffset()"',
            ],
            'show' => ['href' => 'act=show', 'icon' => 'show.svg'],
        ],
    ],
    'palettes' => [
        '__selector__' => ['type'],
        'default' => '{title_legend},title,type',
        'season' => '{title_legend},title,type;{season_legend},start,stop,recurring,priority;{notice_legend},notice',
    ],
    'fields' => [
        'id' => [
            'sql' => 'int(10) unsigned NOT NULL auto_increment',
        ],
        'pid' => [
            'foreignKey' => 'tl_oh_location.title',
            'relation' => ['type' => 'belongsTo', 'load' => 'lazy'],
            'sql' => 'int(10) unsigned NOT NULL default 0',
        ],
        'tstamp' => [
            'sql' => 'int(10) unsigned NOT NULL default 0',
        ],
        'title' => [
            'inputType' => 'text',
            'search' => true,
            'eval' => ['mandatory' => true, 'maxlength' => 255, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''",
        ],
        // Hinweise, die nur gelten, solange die Saison aktiv ist; eine Zeile je Hinweis
        'notice' => [
            'inputType' => 'textarea',
            'eval' => ['rows' => 3, 'style' => 'height:auto', 'tl_class' => 'clr'],
            'sql' => 'text NULL',
        ],
        'type' => [
            'inputType' => 'select',
            'options' => ['default', 'season'],
            'reference' => &$GLOBALS['TL_LANG']['tl_oh_schedule']['types'],
            'filter' => true,
            'eval' => ['submitOnChange' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(16) NOT NULL default 'default'",
        ],
        'start' => [
            'inputType' => 'text',
            'eval' => ['rgxp' => 'date', 'datepicker' => true, 'mandatory' => true, 'tl_class' => 'w50 wizard'],
            'sql' => 'int(10) unsigned NULL',
        ],
        'stop' => [
            'inputType' => 'text',
            'eval' => ['rgxp' => 'date', 'datepicker' => true, 'mandatory' => true, 'tl_class' => 'w50 wizard'],
            'save_callback' => [['Derkosmonaut\\OpenTimesBundle\\Dca\\DateRangeCallback', 'validateStop']],
            'sql' => 'int(10) unsigned NULL',
        ],
        'recurring' => [
            'inputType' => 'checkbox',
            'eval' => ['tl_class' => 'w50 m12'],
            'sql' => "char(1) NOT NULL default ''",
        ],
        'priority' => [
            'inputType' => 'text',
            'default' => 0,
            'eval' => ['rgxp' => 'digit', 'maxlength' => 3, 'tl_class' => 'w50'],
            'sql' => 'smallint(5) unsigned NOT NULL default 0',
        ],
    ],
];

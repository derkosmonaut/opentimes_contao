<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['tl_oh_exception']['title'] = ['Title', 'e.g. "Christmas Eve".'];
$GLOBALS['TL_LANG']['tl_oh_exception']['start'] = ['Date / from', 'First day of the exception.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['stop'] = ['until', 'Last day; leave empty for a single day.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['recurring'] = ['Repeat yearly', 'e.g. for holidays.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['type'] = ['Type', 'An exception replaces the hours of the whole day.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['weekdays'] = ['Weekdays', 'Optional. Without a selection the hours apply on every day of the period. With a selection they apply only on these weekdays; the other days of the period are closed.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['weekday_names'] = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$GLOBALS['TL_LANG']['tl_oh_exception']['opens'] = ['Opens at', 'Time in the format HH:MM.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['closes'] = ['Closes at', 'Time in the format HH:MM.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['opens2'] = ['Second window: opens at', 'Optional, e.g. after a lunch break.'];
$GLOBALS['TL_LANG']['tl_oh_exception']['closes2'] = ['Second window: closes at', ''];

$GLOBALS['TL_LANG']['tl_oh_exception']['types'] = [
    'closed' => 'Closed',
    'hours' => 'Different hours',
];

$GLOBALS['TL_LANG']['tl_oh_exception']['title_legend'] = 'Exception';
$GLOBALS['TL_LANG']['tl_oh_exception']['date_legend'] = 'Date';
$GLOBALS['TL_LANG']['tl_oh_exception']['hours_legend'] = 'Hours';

$GLOBALS['TL_LANG']['tl_oh_exception']['edit'] = ['Edit exception', 'Edit exception ID %s'];
$GLOBALS['TL_LANG']['tl_oh_exception']['copy'] = ['Duplicate exception', 'Duplicate exception ID %s'];
$GLOBALS['TL_LANG']['tl_oh_exception']['delete'] = ['Delete exception', 'Delete exception ID %s'];
$GLOBALS['TL_LANG']['tl_oh_exception']['show'] = ['Details', 'Details of exception ID %s'];

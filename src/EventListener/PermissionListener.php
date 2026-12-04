<?php

declare(strict_types=1);

namespace Derkosmonaut\OpenTimesBundle\EventListener;

use Contao\BackendUser;
use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\CoreBundle\Exception\AccessDeniedException;
use Contao\DataContainer;
use Contao\Input;
use Contao\StringUtil;
use Derkosmonaut\OpenTimesBundle\Security\AccessPolicy;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Setzt die Rechte der Benutzergruppe im Backend durch: sperrt nicht erlaubte Bereiche
 * und blendet die zugehörigen Schaltflächen aus. Administratoren sind nicht eingeschränkt.
 */
class PermissionListener
{
    public function __construct(private readonly Security $security)
    {
    }

    #[AsCallback(table: 'tl_oh_location', target: 'config.onload')]
    #[AsCallback(table: 'tl_oh_schedule', target: 'config.onload')]
    #[AsCallback(table: 'tl_oh_slot', target: 'config.onload')]
    #[AsCallback(table: 'tl_oh_exception', target: 'config.onload')]
    #[AsCallback(table: 'tl_oh_closure', target: 'config.onload')]
    public function onLoad(DataContainer $dc): void
    {
        $user = $this->security->getUser();

        if (!$user instanceof BackendUser || $user->isAdmin) {
            return;
        }

        $granted = array_values(array_filter(array_map('strval', StringUtil::deserialize($user->__get('opentimes_permissions'), true))));
        $table = $dc->table;

        if (!AccessPolicy::allows($table, (string) Input::get('act'), $granted)) {
            throw new AccessDeniedException(\sprintf('Keine Berechtigung für "%s".', $table));
        }

        foreach (AccessPolicy::hiddenOperations($table, $granted) as $operation) {
            unset($GLOBALS['TL_DCA'][$table]['list']['operations'][$operation]);
        }

        if (AccessPolicy::isReadOnly($table, $granted)) {
            $GLOBALS['TL_DCA'][$table]['config']['notCreatable'] = true;
            $GLOBALS['TL_DCA'][$table]['config']['notEditable'] = true;
            $GLOBALS['TL_DCA'][$table]['config']['notDeletable'] = true;
            $GLOBALS['TL_DCA'][$table]['config']['notCopyable'] = true;
            unset($GLOBALS['TL_DCA'][$table]['list']['global_operations']['all']);
        }
    }
}

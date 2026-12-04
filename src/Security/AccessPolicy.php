<?php

declare(strict_types=1);

namespace Derkosmonaut\OpenTimesBundle\Security;

/**
 * Regeln für die Backend-Rechte: welcher Bereich der Öffnungszeiten darf bearbeitet werden.
 *
 * Die Rechte stehen in der Benutzergruppe ("opentimes_permissions"). Ohne Auswahl gilt voller
 * Zugriff, so verlieren bestehende Redakteure beim Update nichts. Das Backend-Modul selbst
 * wird weiterhin über "Backend-Module" der Gruppe freigegeben.
 */
final class AccessPolicy
{
    public const LOCATIONS = 'locations';
    public const SCHEDULES = 'schedules';
    public const EXCEPTIONS = 'exceptions';
    public const CLOSURES = 'closures';

    public const ALL = [self::LOCATIONS, self::SCHEDULES, self::EXCEPTIONS, self::CLOSURES];

    /** Tabelle => erforderliches Recht */
    private const TABLE_PERMISSION = [
        'tl_oh_location' => self::LOCATIONS,
        'tl_oh_schedule' => self::SCHEDULES,
        'tl_oh_slot' => self::SCHEDULES,
        'tl_oh_exception' => self::EXCEPTIONS,
        'tl_oh_closure' => self::CLOSURES,
    ];

    /** Schaltflächen der Ortsliste, die zu einem Bereich führen */
    private const LOCATION_LINKS = [
        'schedules' => self::SCHEDULES,
        'exceptions' => self::EXCEPTIONS,
        'closures' => self::CLOSURES,
    ];

    /**
     * Darf die Tabelle mit dieser Aktion geöffnet werden?
     *
     * Die Ortsliste dient als Einstieg zu allen Bereichen und ist lesend immer erreichbar;
     * Ändern, Anlegen und Löschen von Orten braucht das Recht "locations".
     *
     * @param string       $act     Wert von "act" (leer = Liste, "show" = Details)
     * @param list<string> $granted Rechte des Benutzers; leer = voller Zugriff
     */
    public static function allows(string $table, string $act, array $granted): bool
    {
        if ([] === $granted || !isset(self::TABLE_PERMISSION[$table])) {
            return true;
        }

        if ('tl_oh_location' === $table && \in_array($act, ['', 'show'], true)) {
            return true;
        }

        return \in_array(self::TABLE_PERMISSION[$table], $granted, true);
    }

    /**
     * Schaltflächen der Liste, die dem Benutzer nicht angeboten werden.
     *
     * @param list<string> $granted
     *
     * @return list<string>
     */
    public static function hiddenOperations(string $table, array $granted): array
    {
        if ([] === $granted || 'tl_oh_location' !== $table) {
            return [];
        }

        $hidden = [];

        if (!\in_array(self::LOCATIONS, $granted, true)) {
            array_push($hidden, 'edit', 'copy', 'delete');
        }

        foreach (self::LOCATION_LINKS as $operation => $permission) {
            if (!\in_array($permission, $granted, true)) {
                $hidden[] = $operation;
            }
        }

        return $hidden;
    }

    /**
     * Ist die Tabelle für den Benutzer nur lesbar (kein Anlegen, Bearbeiten, Löschen)?
     *
     * @param list<string> $granted
     */
    public static function isReadOnly(string $table, array $granted): bool
    {
        return [] !== $granted
            && 'tl_oh_location' === $table
            && !\in_array(self::LOCATIONS, $granted, true);
    }
}

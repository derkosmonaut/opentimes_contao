<?php

declare(strict_types=1);

namespace Derkosmonaut\OpenTimesBundle\Tests\Security;

use Derkosmonaut\OpenTimesBundle\Security\AccessPolicy;
use PHPUnit\Framework\TestCase;

final class AccessPolicyTest extends TestCase
{
    public function testNoSelectionMeansFullAccess(): void
    {
        foreach (['tl_oh_location', 'tl_oh_schedule', 'tl_oh_slot', 'tl_oh_exception', 'tl_oh_closure'] as $table) {
            self::assertTrue(AccessPolicy::allows($table, 'edit', []));
            self::assertTrue(AccessPolicy::allows($table, 'delete', []));
        }

        self::assertSame([], AccessPolicy::hiddenOperations('tl_oh_location', []));
        self::assertFalse(AccessPolicy::isReadOnly('tl_oh_location', []));
    }

    public function testExceptionsOnlyUser(): void
    {
        $granted = [AccessPolicy::EXCEPTIONS];

        self::assertTrue(AccessPolicy::allows('tl_oh_exception', '', $granted));
        self::assertTrue(AccessPolicy::allows('tl_oh_exception', 'edit', $granted));
        self::assertFalse(AccessPolicy::allows('tl_oh_schedule', '', $granted));
        self::assertFalse(AccessPolicy::allows('tl_oh_slot', '', $granted));
        self::assertFalse(AccessPolicy::allows('tl_oh_closure', '', $granted));
    }

    public function testLocationListIsReachableButNotEditableWithoutLocationsPermission(): void
    {
        $granted = [AccessPolicy::EXCEPTIONS];

        self::assertTrue(AccessPolicy::allows('tl_oh_location', '', $granted));
        self::assertTrue(AccessPolicy::allows('tl_oh_location', 'show', $granted));

        foreach (['edit', 'create', 'delete', 'copy', 'select', 'editAll'] as $act) {
            self::assertFalse(AccessPolicy::allows('tl_oh_location', $act, $granted), $act);
        }

        self::assertTrue(AccessPolicy::isReadOnly('tl_oh_location', $granted));
        self::assertSame(['edit', 'copy', 'delete', 'schedules', 'closures'], AccessPolicy::hiddenOperations('tl_oh_location', $granted));
    }

    public function testLocationsPermissionAllowsEditingLocations(): void
    {
        $granted = [AccessPolicy::LOCATIONS, AccessPolicy::SCHEDULES];

        self::assertTrue(AccessPolicy::allows('tl_oh_location', 'edit', $granted));
        self::assertTrue(AccessPolicy::allows('tl_oh_slot', 'edit', $granted));
        self::assertFalse(AccessPolicy::allows('tl_oh_exception', '', $granted));
        self::assertFalse(AccessPolicy::isReadOnly('tl_oh_location', $granted));
        self::assertSame(['exceptions', 'closures'], AccessPolicy::hiddenOperations('tl_oh_location', $granted));
    }

    public function testUnknownTableIsNotRestricted(): void
    {
        self::assertTrue(AccessPolicy::allows('tl_content', 'edit', [AccessPolicy::CLOSURES]));
    }
}

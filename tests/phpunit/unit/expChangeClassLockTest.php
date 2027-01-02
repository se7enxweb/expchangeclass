<?php
/**
 * Which object states count as the lock, on plain arrays (no kernel, no database).
 *
 * Run: php vendor/bin/phpunit --bootstrap tests/bootstrap.php extension/expchangeclass/tests/phpunit/unit/
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 * @package expchangeclass
 */

require_once dirname( __DIR__, 3 ) . '/classes/expchangeclassservice.php';

class expChangeClassLockTest extends PHPUnit\Framework\TestCase
{
    public function testLockedUnderBothNamesOfTheGroup(): void
    {
        self::assertTrue( expChangeClassService::isLocked( array( 'review/open', 'ez_lock/locked' ) ) );
        self::assertTrue( expChangeClassService::isLocked( array( 'ibexa_lock/locked', 'review/open' ) ) );
    }

    public function testNotLocked(): void
    {
        self::assertFalse( expChangeClassService::isLocked( array() ) );
        self::assertFalse( expChangeClassService::isLocked( array( 'ez_lock/not_locked' ) ) );
        self::assertFalse( expChangeClassService::isLocked( array( 'ibexa_lock/not_locked' ) ) );
        self::assertFalse( expChangeClassService::isLocked( array( 'review/locked' ) ) );
    }
}

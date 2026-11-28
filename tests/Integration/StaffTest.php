<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\User;

final class StaffTest extends IntegrationTestCase
{
    public function testCreateListAndFindStaff(): void
    {
        $users = new User($this->db);
        $id = $users->create('Dewi Lestari', 'dewi', password_hash('Staff#2026', PASSWORD_DEFAULT), 'staff');

        $found = $users->find($id);

        self::assertSame('Dewi Lestari', $found['name']);
        self::assertSame('staff', $found['role']);
        self::assertSame(1, (int) $found['is_active']);
        self::assertCount(1, $users->all());
    }

    public function testUpdateDetailsAndRole(): void
    {
        $users = new User($this->db);
        $id = $this->makeUser('dewi', 'staff');

        $users->updateDetails($id, 'Dewi Lestari', 'dewi.l', 'admin');
        $found = $users->find($id);

        self::assertSame('dewi.l', $found['username']);
        self::assertSame('admin', $found['role']);
    }

    public function testDeactivateAndReactivate(): void
    {
        $users = new User($this->db);
        $id = $this->makeUser('dewi', 'staff');

        $users->setActive($id, false);
        self::assertSame(0, (int) $users->find($id)['is_active']);

        $users->setActive($id, true);
        self::assertSame(1, (int) $users->find($id)['is_active']);
    }

    public function testResetPasswordReplacesHash(): void
    {
        $users = new User($this->db);
        $id = $this->makeUser('dewi', 'staff');

        $users->setPassword($id, password_hash('NewPassword#1', PASSWORD_DEFAULT));

        self::assertTrue(password_verify('NewPassword#1', $users->find($id)['password_hash']));
    }

    public function testListNeverExposesPasswordHash(): void
    {
        $this->makeUser('dewi', 'staff');

        self::assertArrayNotHasKey('password_hash', (new User($this->db))->all()[0]);
    }
}

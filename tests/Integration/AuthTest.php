<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Core\Auth;
use App\Models\User;

final class AuthTest extends IntegrationTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $_SESSION = [];
        Auth::logout();
    }

    public function testCorrectCredentialsLogIn(): void
    {
        $this->makeUser('siti', 'staff');

        self::assertTrue(Auth::attempt('siti', 'Password#123'));
        self::assertTrue(Auth::check());
        self::assertSame('siti', Auth::user()['username']);
    }

    public function testWrongPasswordIsRejected(): void
    {
        $this->makeUser('siti', 'staff');

        self::assertFalse(Auth::attempt('siti', 'wrong-password'));
        self::assertFalse(Auth::check());
    }

    public function testUnknownUsernameIsRejected(): void
    {
        self::assertFalse(Auth::attempt('nobody', 'Password#123'));
        self::assertFalse(Auth::check());
    }

    public function testDeactivatedUserCannotLogIn(): void
    {
        $this->makeUser('budi', 'staff', false);

        self::assertFalse(Auth::attempt('budi', 'Password#123'));
    }

    public function testDeactivatedUserIsLoggedOutOnNextRequest(): void
    {
        $id = $this->makeUser('budi', 'staff');
        self::assertTrue(Auth::attempt('budi', 'Password#123'));

        (new User($this->db))->setActive($id, false);
        Auth::user();
        Auth::logout();

        self::assertFalse(Auth::check());
    }

    public function testRoleDecidesAdminAccess(): void
    {
        $this->makeUser('admin1', 'admin');
        Auth::attempt('admin1', 'Password#123');
        self::assertTrue(Auth::isAdmin());

        Auth::logout();
        $this->makeUser('staff1', 'staff');
        Auth::attempt('staff1', 'Password#123');
        self::assertFalse(Auth::isAdmin());
    }

    public function testPasswordIsStoredAsHash(): void
    {
        $this->makeUser('rina', 'staff');

        $stored = (new User($this->db))->findByUsername('rina')['password_hash'];

        self::assertNotSame('Password#123', $stored);
        self::assertTrue(password_verify('Password#123', $stored));
    }

    public function testUsernameCanBeCheckedForDuplicates(): void
    {
        $id = $this->makeUser('rina', 'staff');
        $users = new User($this->db);

        self::assertTrue($users->usernameExists('rina'));
        self::assertFalse($users->usernameExists('rina', $id));
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Validator;
use PHPUnit\Framework\TestCase;

final class CirculationValidatorTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function validStaff(): array
    {
        return ['name' => 'Dewi Lestari', 'username' => 'dewi.l', 'role' => 'staff', 'password' => 'Staff#2026'];
    }

    /**
     * @return array<string, mixed>
     */
    private function validMember(): array
    {
        return [
            'member_code' => 'M-0100',
            'full_name' => 'Rina Wati',
            'phone' => '0812-1111-2222',
            'email' => 'rina@example.com',
            'address' => 'Jl. Kenanga 2',
            'status' => 'active',
        ];
    }

    public function testValidStaffPasses(): void
    {
        self::assertSame([], Validator::validateStaff($this->validStaff(), true));
    }

    public function testStaffRoleMustBeKnown(): void
    {
        $errors = Validator::validateStaff(array_merge($this->validStaff(), ['role' => 'superuser']), true);

        self::assertArrayHasKey('role', $errors);
    }

    public function testStaffUsernameFormatIsEnforced(): void
    {
        $errors = Validator::validateStaff(array_merge($this->validStaff(), ['username' => 'bad name!']), true);

        self::assertArrayHasKey('username', $errors);
    }

    public function testPasswordIsRequiredOnlyWhenCreating(): void
    {
        $withoutPassword = array_merge($this->validStaff(), ['password' => '']);

        self::assertArrayHasKey('password', Validator::validateStaff($withoutPassword, true));
        self::assertArrayNotHasKey('password', Validator::validateStaff($withoutPassword, false));
    }

    public function testPasswordMinimumLength(): void
    {
        self::assertArrayHasKey('password', Validator::validatePassword('short'));
        self::assertSame([], Validator::validatePassword('longenough'));
    }

    public function testValidMemberPasses(): void
    {
        self::assertSame([], Validator::validateMember($this->validMember(), true));
    }

    public function testMemberContactFieldsAreOptional(): void
    {
        $member = array_merge($this->validMember(), ['phone' => '', 'email' => '', 'address' => '']);

        self::assertSame([], Validator::validateMember($member, true));
    }

    public function testInvalidMemberContactsAreRejected(): void
    {
        $errors = Validator::validateMember(
            array_merge($this->validMember(), ['email' => 'not-an-email', 'phone' => 'call me']),
            true,
        );

        self::assertArrayHasKey('email', $errors);
        self::assertArrayHasKey('phone', $errors);
    }

    public function testStatusIsCheckedOnUpdateOnly(): void
    {
        $member = array_merge($this->validMember(), ['status' => 'banned']);

        self::assertArrayNotHasKey('status', Validator::validateMember($member, true));
        self::assertArrayHasKey('status', Validator::validateMember($member, false));
    }

    public function testMemberCodeFormat(): void
    {
        $errors = Validator::validateMember(array_merge($this->validMember(), ['member_code' => 'x']), true);

        self::assertArrayHasKey('member_code', $errors);
    }

    public function testShelfCodeAndNameAreRequired(): void
    {
        self::assertSame([], Validator::validateShelf(['code' => 'A-01', 'name' => 'Ground floor']));

        $errors = Validator::validateShelf(['code' => '', 'name' => '']);
        self::assertArrayHasKey('code', $errors);
        self::assertArrayHasKey('name', $errors);
    }

    public function testShelfCodeRejectsSpacesAndSymbols(): void
    {
        self::assertArrayHasKey('code', Validator::validateShelf(['code' => 'A 01/2', 'name' => 'Floor']));
    }
}

<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Member;

final class MemberTest extends IntegrationTestCase
{
    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function memberData(array $overrides = []): array
    {
        return array_merge([
            'member_code' => 'M-0100',
            'full_name' => 'Rina Wati',
            'phone' => '081211112222',
            'email' => 'rina@example.com',
            'address' => 'Jl. Kenanga 2',
            'status' => 'active',
        ], $overrides);
    }

    public function testRegisterAndFindMember(): void
    {
        $members = new Member($this->db);
        $id = $members->create($this->memberData());

        $found = $members->find($id);

        self::assertSame('M-0100', $found['member_code']);
        self::assertSame('active', $found['status']);
        self::assertSame('rina@example.com', $found['email']);
    }

    public function testOptionalContactFieldsStoreAsNull(): void
    {
        $members = new Member($this->db);
        $id = $members->create($this->memberData(['phone' => '', 'email' => '', 'address' => '']));

        $found = $members->find($id);

        self::assertNull($found['phone']);
        self::assertNull($found['email']);
        self::assertNull($found['address']);
    }

    public function testUpdateMemberDetailsAndStatus(): void
    {
        $members = new Member($this->db);
        $id = $members->create($this->memberData());

        $members->update($id, $this->memberData(['full_name' => 'Rina W.', 'status' => 'suspended']));
        $found = $members->find($id);

        self::assertSame('Rina W.', $found['full_name']);
        self::assertSame('suspended', $found['status']);
    }

    public function testSearchByNameCodeAndPhone(): void
    {
        $members = new Member($this->db);
        $members->create($this->memberData());
        $members->create($this->memberData(['member_code' => 'M-0200', 'full_name' => 'Budi', 'phone' => '0800000']));

        self::assertSame(1, $members->paginate('Rina', 1, 10)['total']);
        self::assertSame(1, $members->paginate('M-0200', 1, 10)['total']);
        self::assertSame(1, $members->paginate('081211', 1, 10)['total']);
        self::assertSame(0, $members->paginate('%', 1, 10)['total']);
    }

    public function testActiveMembersExcludeSuspended(): void
    {
        $members = new Member($this->db);
        $members->create($this->memberData());
        $members->create($this->memberData(['member_code' => 'M-0200', 'full_name' => 'Budi', 'status' => 'suspended']));

        $active = $members->allActive();

        self::assertCount(1, $active);
        self::assertSame('Rina Wati', $active[0]['full_name']);
    }

    public function testMemberCodeUniquenessIgnoresCurrentMember(): void
    {
        $members = new Member($this->db);
        $id = $members->create($this->memberData());

        self::assertTrue($members->codeExists('M-0100'));
        self::assertFalse($members->codeExists('M-0100', $id));
    }
}

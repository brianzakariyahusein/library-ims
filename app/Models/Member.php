<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Member
{
    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return array{items: list<array<string, mixed>>, total: int}
     */
    public function paginate(string $search, int $page, int $perPage): array
    {
        $where = '';
        $params = [];

        if ($search !== '') {
            $where = 'WHERE m.full_name LIKE :name OR m.member_code LIKE :code OR m.phone LIKE :phone';
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $params = ['name' => $like, 'code' => $like, 'phone' => $like];
        }

        $count = $this->db->prepare('SELECT COUNT(*) FROM members m ' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $this->db->prepare(
            'SELECT m.*,
                    (SELECT COUNT(*) FROM loans l WHERE l.member_id = m.id AND l.returned_at IS NULL) AS active_loans
             FROM members m
             ' . $where . '
             ORDER BY m.full_name, m.id
             LIMIT :limit OFFSET :offset'
        );

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', max(0, ($page - 1) * $perPage), PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    /**
     * Active members for select inputs.
     *
     * @return list<array<string, mixed>>
     */
    public function allActive(): array
    {
        return $this->db->query(
            "SELECT id, member_code, full_name FROM members WHERE status = 'active' ORDER BY full_name"
        )->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM members WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function codeExists(string $code, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM members WHERE member_code = :code';
        $params = ['code' => $code];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO members (member_code, full_name, phone, email, address, status)
             VALUES (:member_code, :full_name, :phone, :email, :address, :status)'
        );
        $stmt->execute($this->bindings($data));

        return (int) $this->db->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE members
             SET member_code = :member_code, full_name = :full_name, phone = :phone,
                 email = :email, address = :address, status = :status
             WHERE id = :id'
        );

        return $stmt->execute(['id' => $id] + $this->bindings($data));
    }

    public function setStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE members SET status = :status WHERE id = :id');

        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function bindings(array $data): array
    {
        return [
            'member_code' => $data['member_code'],
            'full_name' => $data['full_name'],
            'phone' => $this->nullable($data['phone'] ?? ''),
            'email' => $this->nullable($data['email'] ?? ''),
            'address' => $this->nullable($data['address'] ?? ''),
            'status' => $data['status'] ?? 'active',
        ];
    }

    private function nullable(string $value): ?string
    {
        return $value !== '' ? $value : null;
    }
}

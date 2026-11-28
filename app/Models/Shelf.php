<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Shelf
{
    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function allWithBookCounts(): array
    {
        return $this->db->query(
            'SELECT s.*, COUNT(b.id) AS book_count
             FROM shelves s
             LEFT JOIN books b ON b.shelf_id = s.id
             GROUP BY s.id
             ORDER BY s.code'
        )->fetchAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->db->query('SELECT id, code, name FROM shelves ORDER BY code')->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM shelves WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function exists(int $id): bool
    {
        return $this->find($id) !== null;
    }

    public function codeExists(string $code, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM shelves WHERE code = :code';
        $params = ['code' => $code];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $code, string $name): int
    {
        $stmt = $this->db->prepare('INSERT INTO shelves (code, name) VALUES (:code, :name)');
        $stmt->execute(['code' => $code, 'name' => $name]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $code, string $name): bool
    {
        $stmt = $this->db->prepare('UPDATE shelves SET code = :code, name = :name WHERE id = :id');

        return $stmt->execute(['id' => $id, 'code' => $code, 'name' => $name]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM shelves WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function bookCount(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM books WHERE shelf_id = :id');
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn();
    }
}

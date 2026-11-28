<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class User
{
    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->db->query(
            'SELECT id, name, username, role, is_active, created_at, updated_at
             FROM users
             ORDER BY name'
        )->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);

        return $stmt->fetch() ?: null;
    }

    public function usernameExists(string $username, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE username = :username';
        $params = ['username' => $username];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name, string $username, string $passwordHash, string $role): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, username, password_hash, role, is_active)
             VALUES (:name, :username, :password_hash, :role, 1)'
        );
        $stmt->execute([
            'name' => $name,
            'username' => $username,
            'password_hash' => $passwordHash,
            'role' => $role,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateDetails(int $id, string $name, string $username, string $role): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET name = :name, username = :username, role = :role WHERE id = :id'
        );

        return $stmt->execute(['id' => $id, 'name' => $name, 'username' => $username, 'role' => $role]);
    }

    public function setActive(int $id, bool $active): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET is_active = :active WHERE id = :id');

        return $stmt->execute(['id' => $id, 'active' => $active ? 1 : 0]);
    }

    public function setPassword(int $id, string $passwordHash): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');

        return $stmt->execute(['id' => $id, 'hash' => $passwordHash]);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Book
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
            $where = 'WHERE b.title LIKE :title OR b.author LIKE :author OR b.isbn LIKE :isbn';
            $params = [
                'title' => '%' . $search . '%',
                'author' => '%' . $search . '%',
                'isbn' => '%' . $search . '%',
            ];
        }

        $count = $this->db->prepare('SELECT COUNT(*) FROM books b ' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $this->db->prepare(
            'SELECT b.*, c.name AS category_name
             FROM books b
             JOIN categories c ON c.id = b.category_id
             ' . $where . '
             ORDER BY b.created_at DESC, b.id DESC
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
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, c.name AS category_name
             FROM books b
             JOIN categories c ON c.id = b.category_id
             WHERE b.id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function isbnExists(string $isbn, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM books WHERE isbn = :isbn';
        $params = ['isbn' => $isbn];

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
            'INSERT INTO books (isbn, title, author, category_id, publisher, publication_year, total_copies, description)
             VALUES (:isbn, :title, :author, :category_id, :publisher, :publication_year, :total_copies, :description)'
        );
        $stmt->execute([
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'category_id' => (int) $data['category_id'],
            'publisher' => $data['publisher'],
            'publication_year' => (int) $data['publication_year'],
            'total_copies' => (int) $data['total_copies'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE books
             SET isbn = :isbn, title = :title, author = :author, category_id = :category_id,
                 publisher = :publisher, publication_year = :publication_year,
                 total_copies = :total_copies, description = :description
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'category_id' => (int) $data['category_id'],
            'publisher' => $data['publisher'],
            'publication_year' => (int) $data['publication_year'],
            'total_copies' => (int) $data['total_copies'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM books WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }

    public function sumCopies(): int
    {
        return (int) $this->db->query('SELECT COALESCE(SUM(total_copies), 0) FROM books')->fetchColumn();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, c.name AS category_name
             FROM books b
             JOIN categories c ON c.id = b.category_id
             ORDER BY b.created_at DESC, b.id DESC
             LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}

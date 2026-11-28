<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Book
{
    /** Columns a user may sort by, mapped to their SQL expression. */
    public const SORTABLE = [
        'title' => 'b.title',
        'author' => 'b.author',
        'publication_year' => 'b.publication_year',
        'created_at' => 'b.created_at',
    ];

    private const AVAILABLE_SQL = '(b.total_copies - (SELECT COUNT(*) FROM loans l WHERE l.book_id = b.id AND l.returned_at IS NULL))';

    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return array{items: list<array<string, mixed>>, total: int}
     */
    public function paginate(string $search, string $sort, string $dir, int $page, int $perPage): array
    {
        [$where, $params] = $this->searchClause($search);

        $count = $this->db->prepare('SELECT COUNT(*) FROM books b ' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $this->db->prepare(
            'SELECT b.*, c.name AS category_name, s.code AS shelf_code, s.name AS shelf_name,
                    ' . self::AVAILABLE_SQL . ' AS available_copies
             FROM books b
             JOIN categories c ON c.id = b.category_id
             LEFT JOIN shelves s ON s.id = b.shelf_id
             ' . $where . '
             ORDER BY ' . $this->orderBy($sort, $dir) . '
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
     * Every matching book, for CSV export.
     *
     * @return list<array<string, mixed>>
     */
    public function allMatching(string $search, string $sort, string $dir): array
    {
        [$where, $params] = $this->searchClause($search);

        $stmt = $this->db->prepare(
            'SELECT b.*, c.name AS category_name, s.code AS shelf_code,
                    ' . self::AVAILABLE_SQL . ' AS available_copies
             FROM books b
             JOIN categories c ON c.id = b.category_id
             LEFT JOIN shelves s ON s.id = b.shelf_id
             ' . $where . '
             ORDER BY ' . $this->orderBy($sort, $dir)
        );
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, c.name AS category_name, s.code AS shelf_code, s.name AS shelf_name,
                    ' . self::AVAILABLE_SQL . ' AS available_copies
             FROM books b
             JOIN categories c ON c.id = b.category_id
             LEFT JOIN shelves s ON s.id = b.shelf_id
             WHERE b.id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Current copy count for a book, locked for the rest of the transaction.
     */
    public function lockTotalCopies(int $id): ?int
    {
        $stmt = $this->db->prepare('SELECT total_copies FROM books WHERE id = :id FOR UPDATE');
        $stmt->execute(['id' => $id]);
        $value = $stmt->fetchColumn();

        return $value === false ? null : (int) $value;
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
            'INSERT INTO books (isbn, title, author, category_id, shelf_id, publisher, publication_year,
                                total_copies, description, cover_image)
             VALUES (:isbn, :title, :author, :category_id, :shelf_id, :publisher, :publication_year,
                     :total_copies, :description, :cover_image)'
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
            'UPDATE books
             SET isbn = :isbn, title = :title, author = :author, category_id = :category_id,
                 shelf_id = :shelf_id, publisher = :publisher, publication_year = :publication_year,
                 total_copies = :total_copies, description = :description, cover_image = :cover_image
             WHERE id = :id'
        );

        return $stmt->execute(['id' => $id] + $this->bindings($data));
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

    /**
     * @return array{0: string, 1: array<string, string>}
     */
    private function searchClause(string $search): array
    {
        if ($search === '') {
            return ['', []];
        }

        $like = '%' . addcslashes($search, '%_\\') . '%';

        return [
            'WHERE b.title LIKE :title OR b.author LIKE :author OR b.isbn LIKE :isbn',
            ['title' => $like, 'author' => $like, 'isbn' => $like],
        ];
    }

    private function orderBy(string $sort, string $dir): string
    {
        $column = self::SORTABLE[$sort] ?? self::SORTABLE['created_at'];
        $direction = strtolower($dir) === 'asc' ? 'ASC' : 'DESC';

        return $column . ' ' . $direction . ', b.id DESC';
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function bindings(array $data): array
    {
        return [
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'category_id' => (int) $data['category_id'],
            'shelf_id' => isset($data['shelf_id']) && (int) $data['shelf_id'] > 0 ? (int) $data['shelf_id'] : null,
            'publisher' => $data['publisher'],
            'publication_year' => (int) $data['publication_year'],
            'total_copies' => (int) $data['total_copies'],
            'description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
            'cover_image' => $data['cover_image'] ?? null,
        ];
    }
}

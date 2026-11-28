<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Loan
{
    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT l.*, b.title AS book_title, b.isbn, m.full_name AS member_name, m.member_code,
                    m.status AS member_status
             FROM loans l
             JOIN books b ON b.id = l.book_id
             JOIN members m ON m.id = l.member_id
             WHERE l.id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Loans that have not been returned yet, with an overdue flag.
     *
     * @return array{items: list<array<string, mixed>>, total: int}
     */
    public function paginateActive(string $search, int $page, int $perPage): array
    {
        $where = 'WHERE l.returned_at IS NULL';
        $params = [];

        if ($search !== '') {
            $where .= ' AND (m.full_name LIKE :member OR m.member_code LIKE :code
                        OR b.title LIKE :title OR b.isbn LIKE :isbn)';
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $params = ['member' => $like, 'code' => $like, 'title' => $like, 'isbn' => $like];
        }

        $from = 'FROM loans l
                 JOIN books b ON b.id = l.book_id
                 JOIN members m ON m.id = l.member_id ';

        $count = $this->db->prepare('SELECT COUNT(*) ' . $from . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $this->db->prepare(
            'SELECT l.*, b.title AS book_title, b.isbn, m.full_name AS member_name, m.member_code,
                    (l.due_date < CURDATE()) AS is_overdue,
                    GREATEST(0, DATEDIFF(CURDATE(), l.due_date)) AS days_late
             ' . $from . $where . '
             ORDER BY l.due_date, l.id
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

    public function activeCountForMember(int $memberId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM loans WHERE member_id = :member AND returned_at IS NULL'
        );
        $stmt->execute(['member' => $memberId]);

        return (int) $stmt->fetchColumn();
    }

    public function hasActiveLoan(int $memberId, int $bookId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM loans
             WHERE member_id = :member AND book_id = :book AND returned_at IS NULL'
        );
        $stmt->execute(['member' => $memberId, 'book' => $bookId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function activeCountForBook(int $bookId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM loans WHERE book_id = :book AND returned_at IS NULL'
        );
        $stmt->execute(['book' => $bookId]);

        return (int) $stmt->fetchColumn();
    }

    public function totalCountForBook(int $bookId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM loans WHERE book_id = :book');
        $stmt->execute(['book' => $bookId]);

        return (int) $stmt->fetchColumn();
    }

    public function countActive(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM loans WHERE returned_at IS NULL')->fetchColumn();
    }

    public function countOverdue(): int
    {
        return (int) $this->db->query(
            'SELECT COUNT(*) FROM loans WHERE returned_at IS NULL AND due_date < CURDATE()'
        )->fetchColumn();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function historyForMember(int $memberId): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.*, b.title AS book_title, b.isbn
             FROM loans l
             JOIN books b ON b.id = l.book_id
             WHERE l.member_id = :member
             ORDER BY l.borrowed_at DESC, l.id DESC'
        );
        $stmt->execute(['member' => $memberId]);

        return $stmt->fetchAll();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function historyForBook(int $bookId): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.*, m.full_name AS member_name, m.member_code
             FROM loans l
             JOIN members m ON m.id = l.member_id
             WHERE l.book_id = :book
             ORDER BY l.borrowed_at DESC, l.id DESC'
        );
        $stmt->execute(['book' => $bookId]);

        return $stmt->fetchAll();
    }
}

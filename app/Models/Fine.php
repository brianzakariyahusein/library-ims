<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Fine
{
    public const STATUSES = ['unpaid', 'paid', 'waived'];

    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT f.*, l.member_id, l.book_id, b.title AS book_title, m.full_name AS member_name,
                    m.member_code
             FROM fines f
             JOIN loans l ON l.id = f.loan_id
             JOIN books b ON b.id = l.book_id
             JOIN members m ON m.id = l.member_id
             WHERE f.id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * @return array{items: list<array<string, mixed>>, total: int}
     */
    public function paginate(?string $status, int $page, int $perPage): array
    {
        $where = '';
        $params = [];

        if ($status !== null && in_array($status, self::STATUSES, true)) {
            $where = 'WHERE f.status = :status';
            $params = ['status' => $status];
        }

        $from = 'FROM fines f
                 JOIN loans l ON l.id = f.loan_id
                 JOIN books b ON b.id = l.book_id
                 JOIN members m ON m.id = l.member_id ';

        $count = $this->db->prepare('SELECT COUNT(*) ' . $from . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $stmt = $this->db->prepare(
            'SELECT f.*, b.title AS book_title, m.full_name AS member_name, m.member_code,
                    l.due_date, l.returned_at
             ' . $from . $where . '
             ORDER BY f.status = \'unpaid\' DESC, f.created_at DESC, f.id DESC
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

    public function createForLoan(int $loanId, int $daysOverdue, float $amount): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO fines (loan_id, days_overdue, amount, status)
             VALUES (:loan, :days, :amount, \'unpaid\')'
        );
        $stmt->execute(['loan' => $loanId, 'days' => $daysOverdue, 'amount' => number_format($amount, 2, '.', '')]);

        return (int) $this->db->lastInsertId();
    }

    public function unpaidCountForMember(int $memberId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM fines f
             JOIN loans l ON l.id = f.loan_id
             WHERE l.member_id = :member AND f.status = 'unpaid'"
        );
        $stmt->execute(['member' => $memberId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * @return array{count: int, amount: float}
     */
    public function unpaidTotals(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS count, COALESCE(SUM(amount), 0) AS amount FROM fines WHERE status = 'unpaid'"
        )->fetch();

        return ['count' => (int) $row['count'], 'amount' => (float) $row['amount']];
    }

    /**
     * Mark an unpaid fine as paid or waived. Returns false when the fine is not unpaid.
     */
    public function resolve(int $id, string $status): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE fines
             SET status = :status, paid_at = CASE WHEN :paid_status = 'paid' THEN NOW() ELSE NULL END
             WHERE id = :id AND status = 'unpaid'"
        );
        $stmt->execute(['id' => $id, 'status' => $status, 'paid_status' => $status]);

        return $stmt->rowCount() === 1;
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use DomainException;
use PDO;
use Throwable;

final class LoanService
{
    public function __construct(
        private readonly PDO $db,
        private readonly int $loanDays,
        private readonly int $maxActiveLoans,
        private readonly int $finePerDay,
    ) {
    }

    /**
     * Record a loan. All checks and the insert run in one transaction. The member row is
     * locked so the loan limit cannot be exceeded by two requests at the same time, and the
     * book row is locked so the last copy cannot be lent twice.
     *
     * @throws DomainException when a business rule is violated
     */
    public function borrow(int $memberId, int $bookId, int $staffUserId): int
    {
        $this->db->beginTransaction();

        try {
            $member = $this->lockRow('SELECT status FROM members WHERE id = :id FOR UPDATE', $memberId);
            if ($member === false) {
                throw new DomainException('Member not found.');
            }

            if ($member['status'] !== 'active') {
                throw new DomainException('This member is suspended and cannot borrow books.');
            }

            if ($this->unpaidFineCount($memberId) > 0) {
                throw new DomainException('This member has unpaid fines. Settle them before borrowing.');
            }

            $totalCopies = $this->lockRow('SELECT total_copies FROM books WHERE id = :id FOR UPDATE', $bookId);
            if ($totalCopies === false) {
                throw new DomainException('Book not found.');
            }

            if ($this->activeLoanCount($memberId) >= $this->maxActiveLoans) {
                throw new DomainException(sprintf(
                    'This member already has the maximum of %d active loans.',
                    $this->maxActiveLoans,
                ));
            }

            if ($this->hasActiveLoan($memberId, $bookId)) {
                throw new DomainException('This member already borrowed this book and has not returned it.');
            }

            if ($this->availableCopies((int) $totalCopies['total_copies'], $bookId) < 1) {
                throw new DomainException('No copies of this book are available right now.');
            }

            $stmt = $this->db->prepare(
                'INSERT INTO loans (book_id, member_id, borrowed_by, borrowed_at, due_date)
                 VALUES (:book, :member, :staff, NOW(), DATE_ADD(CURDATE(), INTERVAL :days DAY))'
            );
            $stmt->bindValue('book', $bookId, PDO::PARAM_INT);
            $stmt->bindValue('member', $memberId, PDO::PARAM_INT);
            $stmt->bindValue('staff', $staffUserId, PDO::PARAM_INT);
            $stmt->bindValue('days', $this->loanDays, PDO::PARAM_INT);
            $stmt->execute();

            $loanId = (int) $this->db->lastInsertId();
            $this->db->commit();

            return $loanId;
        } catch (Throwable $exception) {
            $this->db->rollBack();

            throw $exception;
        }
    }

    /**
     * Record a return. A late return creates an unpaid fine and suspends the member.
     *
     * @return array{days_late: int, fine: float|null}
     *
     * @throws DomainException when the loan does not exist or is already returned
     */
    public function returnLoan(int $loanId, int $staffUserId): array
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'SELECT id, member_id, returned_at, GREATEST(0, DATEDIFF(CURDATE(), due_date)) AS days_late
                 FROM loans WHERE id = :id FOR UPDATE'
            );
            $stmt->execute(['id' => $loanId]);
            $loan = $stmt->fetch();

            if ($loan === false) {
                throw new DomainException('Loan not found.');
            }

            if ($loan['returned_at'] !== null) {
                throw new DomainException('This book has already been returned.');
            }

            $update = $this->db->prepare(
                'UPDATE loans SET returned_at = NOW(), returned_by = :staff WHERE id = :id'
            );
            $update->execute(['staff' => $staffUserId, 'id' => $loanId]);

            $daysLate = (int) $loan['days_late'];
            $fine = null;

            if ($daysLate > 0) {
                $fine = (float) ($daysLate * $this->finePerDay);

                $insert = $this->db->prepare(
                    "INSERT INTO fines (loan_id, days_overdue, amount, status)
                     VALUES (:loan, :days, :amount, 'unpaid')"
                );
                $insert->execute([
                    'loan' => $loanId,
                    'days' => $daysLate,
                    'amount' => number_format($fine, 2, '.', ''),
                ]);

                $suspend = $this->db->prepare(
                    "UPDATE members SET status = 'suspended' WHERE id = :id AND status = 'active'"
                );
                $suspend->execute(['id' => (int) $loan['member_id']]);
            }

            $this->db->commit();

            return ['days_late' => $daysLate, 'fine' => $fine];
        } catch (Throwable $exception) {
            $this->db->rollBack();

            throw $exception;
        }
    }

    /**
     * @return array<string, mixed>|false
     */
    private function lockRow(string $sql, int $id): array|false
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    private function unpaidFineCount(int $memberId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM fines f JOIN loans l ON l.id = f.loan_id
             WHERE l.member_id = :member AND f.status = 'unpaid'"
        );
        $stmt->execute(['member' => $memberId]);

        return (int) $stmt->fetchColumn();
    }

    private function activeLoanCount(int $memberId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM loans WHERE member_id = :member AND returned_at IS NULL');
        $stmt->execute(['member' => $memberId]);

        return (int) $stmt->fetchColumn();
    }

    private function hasActiveLoan(int $memberId, int $bookId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM loans WHERE member_id = :member AND book_id = :book AND returned_at IS NULL'
        );
        $stmt->execute(['member' => $memberId, 'book' => $bookId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    private function availableCopies(int $totalCopies, int $bookId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM loans WHERE book_id = :book AND returned_at IS NULL');
        $stmt->execute(['book' => $bookId]);

        return $totalCopies - (int) $stmt->fetchColumn();
    }
}

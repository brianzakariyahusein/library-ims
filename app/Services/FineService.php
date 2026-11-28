<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Fine;
use App\Models\Member;
use DomainException;
use PDO;
use Throwable;

final class FineService
{
    public function __construct(private readonly PDO $db, private readonly int $finePerDay)
    {
    }

    public function calculate(int $daysOverdue): float
    {
        return (float) max(0, $daysOverdue) * $this->finePerDay;
    }

    public function pay(int $fineId): void
    {
        $this->resolve($fineId, 'paid');
    }

    public function waive(int $fineId): void
    {
        $this->resolve($fineId, 'waived');
    }

    /**
     * Mark a fine as paid or waived. A member who is suspended and has no unpaid fines left is
     * reactivated.
     *
     * @throws DomainException when the fine does not exist or is not unpaid
     */
    private function resolve(int $fineId, string $status): void
    {
        $fines = new Fine($this->db);
        $fine = $fines->find($fineId);

        if ($fine === null) {
            throw new DomainException('Fine not found.');
        }

        $this->db->beginTransaction();

        try {
            if (!$fines->resolve($fineId, $status)) {
                throw new DomainException('This fine is no longer unpaid.');
            }

            $memberId = (int) $fine['member_id'];
            $members = new Member($this->db);
            $member = $members->find($memberId);

            if ($member !== null && $member['status'] === 'suspended' && $fines->unpaidCountForMember($memberId) === 0) {
                $members->setStatus($memberId, 'active');
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            $this->db->rollBack();

            throw $exception;
        }
    }
}

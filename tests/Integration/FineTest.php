<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Fine;
use App\Services\FineService;
use DomainException;

final class FineTest extends IntegrationTestCase
{
    private FineService $service;
    private Fine $fines;
    private int $memberId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new FineService($this->db, 1000);
        $this->fines = new Fine($this->db);
        $this->memberId = $this->makeMember();
    }

    private function unpaidFineFor(int $memberId, int $days = 2): int
    {
        static $sequence = 0;
        $sequence++;

        $bookId = $this->makeBook($this->makeCategory('Category ' . $sequence), sprintf('97800000%05d', $sequence), 5);
        $staff = $this->makeUser('staff' . $sequence, 'staff');
        $this->db->exec("INSERT INTO loans (book_id, member_id, borrowed_by, borrowed_at, due_date, returned_at, returned_by)
                         VALUES ({$bookId}, {$memberId}, {$staff}, NOW(), CURDATE(), NOW(), {$staff})");
        $loanId = (int) $this->db->lastInsertId();

        return $this->fines->createForLoan($loanId, $days, $this->service->calculate($days));
    }

    public function testFineIsDaysTimesDailyRate(): void
    {
        self::assertSame(3000.0, $this->service->calculate(3));
        self::assertSame(0.0, $this->service->calculate(0));
        self::assertSame(0.0, $this->service->calculate(-4));
    }

    public function testPayingFineMarksPaidAndReactivatesMember(): void
    {
        $this->db->exec("UPDATE members SET status = 'suspended' WHERE id = {$this->memberId}");
        $fineId = $this->unpaidFineFor($this->memberId);

        $this->service->pay($fineId);

        self::assertSame('paid', $this->fines->find($fineId)['status']);
        self::assertNotNull($this->fines->find($fineId)['paid_at']);
        self::assertSame('active', $this->db->query("SELECT status FROM members WHERE id = {$this->memberId}")->fetchColumn());
    }

    public function testMemberStaysSuspendedWhileOtherFinesRemain(): void
    {
        $this->db->exec("UPDATE members SET status = 'suspended' WHERE id = {$this->memberId}");
        $first = $this->unpaidFineFor($this->memberId);
        $this->unpaidFineFor($this->memberId);

        $this->service->pay($first);

        self::assertSame('suspended', $this->db->query("SELECT status FROM members WHERE id = {$this->memberId}")->fetchColumn());
    }

    public function testWaivingFineClearsItWithoutPaidDate(): void
    {
        $fineId = $this->unpaidFineFor($this->memberId);

        $this->service->waive($fineId);

        $fine = $this->fines->find($fineId);
        self::assertSame('waived', $fine['status']);
        self::assertNull($fine['paid_at']);
    }

    public function testOnlyUnpaidFinesCanBeResolved(): void
    {
        $fineId = $this->unpaidFineFor($this->memberId);
        $this->service->pay($fineId);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('no longer unpaid');
        $this->service->waive($fineId);
    }

    public function testUnknownFineIsRejected(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Fine not found');
        $this->service->pay(9999);
    }

    public function testUnpaidTotalsSumOnlyUnpaidFines(): void
    {
        $this->unpaidFineFor($this->memberId, 2);
        $paid = $this->unpaidFineFor($this->memberId, 5);
        $this->service->pay($paid);

        $totals = $this->fines->unpaidTotals();

        self::assertSame(1, $totals['count']);
        self::assertSame(2000.0, $totals['amount']);
    }

    public function testListFiltersByStatus(): void
    {
        $this->unpaidFineFor($this->memberId);
        $waived = $this->unpaidFineFor($this->memberId);
        $this->service->waive($waived);

        self::assertSame(2, $this->fines->paginate(null, 1, 10)['total']);
        self::assertSame(1, $this->fines->paginate('unpaid', 1, 10)['total']);
        self::assertSame(1, $this->fines->paginate('waived', 1, 10)['total']);
        self::assertSame(0, $this->fines->paginate('paid', 1, 10)['total']);
    }
}

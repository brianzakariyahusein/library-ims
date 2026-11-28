<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Loan;
use App\Services\LoanService;
use DomainException;

final class LoanTest extends IntegrationTestCase
{
    private LoanService $service;
    private Loan $loans;
    private int $staffId;
    private int $categoryId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new LoanService($this->db, 14, 3, 1000);
        $this->loans = new Loan($this->db);
        $this->staffId = $this->makeUser('staff', 'staff');
        $this->categoryId = $this->makeCategory();
    }

    public function testBorrowRecordsLoanDueInConfiguredDays(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember();

        $loanId = $this->service->borrow($memberId, $bookId, $this->staffId);
        $loan = $this->loans->find($loanId);

        self::assertSame($memberId, (int) $loan['member_id']);
        self::assertSame($bookId, (int) $loan['book_id']);
        self::assertSame($this->staffId, (int) $loan['borrowed_by']);
        self::assertNull($loan['returned_at']);
        self::assertSame(14, (int) $this->db->query(
            "SELECT DATEDIFF(due_date, CURDATE()) FROM loans WHERE id = {$loanId}"
        )->fetchColumn());
    }

    public function testBorrowFailsWhenNoCopyIsAvailable(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 1);
        $first = $this->makeMember('M-0001');
        $second = $this->makeMember('M-0002');

        $this->service->borrow($first, $bookId, $this->staffId);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('No copies');
        $this->service->borrow($second, $bookId, $this->staffId);
    }

    public function testMemberCannotBorrowSameBookTwice(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 3);
        $memberId = $this->makeMember();
        $this->service->borrow($memberId, $bookId, $this->staffId);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('already borrowed');
        $this->service->borrow($memberId, $bookId, $this->staffId);
    }

    public function testMemberLoanLimitIsEnforced(): void
    {
        $memberId = $this->makeMember();
        $category = $this->categoryId;

        for ($i = 1; $i <= 3; $i++) {
            $bookId = $this->makeBook($category, '978000000000' . $i, 1);
            $this->service->borrow($memberId, $bookId, $this->staffId);
        }

        $fourth = $this->makeBook($category, '9780000000004', 1);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('maximum of 3');
        $this->service->borrow($memberId, $fourth, $this->staffId);
    }

    public function testSuspendedMemberCannotBorrow(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember('M-0001', 'suspended');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('suspended');
        $this->service->borrow($memberId, $bookId, $this->staffId);
    }

    public function testMemberWithUnpaidFineCannotBorrow(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember();
        $this->db->exec("INSERT INTO loans (book_id, member_id, borrowed_by, borrowed_at, due_date, returned_at, returned_by)
                         VALUES ({$bookId}, {$memberId}, {$this->staffId}, NOW(), CURDATE(), NOW(), {$this->staffId})");
        $loanId = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO fines (loan_id, days_overdue, amount, status) VALUES ({$loanId}, 2, 2000, 'unpaid')");

        $otherBook = $this->makeBook($this->categoryId, '9780261103573', 2);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('unpaid fines');
        $this->service->borrow($memberId, $otherBook, $this->staffId);
    }

    public function testOnTimeReturnCreatesNoFine(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember();
        $loanId = $this->service->borrow($memberId, $bookId, $this->staffId);

        $result = $this->service->returnLoan($loanId, $this->staffId);

        self::assertSame(0, $result['days_late']);
        self::assertNull($result['fine']);
        self::assertNotNull($this->loans->find($loanId)['returned_at']);
        self::assertSame(0, (int) $this->db->query('SELECT COUNT(*) FROM fines')->fetchColumn());
    }

    public function testLateReturnCreatesFineAndSuspendsMember(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember();
        $loanId = $this->service->borrow($memberId, $bookId, $this->staffId);
        $this->db->exec("UPDATE loans SET due_date = DATE_SUB(CURDATE(), INTERVAL 3 DAY) WHERE id = {$loanId}");

        $result = $this->service->returnLoan($loanId, $this->staffId);

        self::assertSame(3, $result['days_late']);
        self::assertSame(3000.0, $result['fine']);

        $fine = $this->db->query("SELECT days_overdue, amount, status FROM fines WHERE loan_id = {$loanId}")->fetch();
        self::assertSame(3, (int) $fine['days_overdue']);
        self::assertSame('3000.00', $fine['amount']);
        self::assertSame('unpaid', $fine['status']);

        $status = $this->db->query("SELECT status FROM members WHERE id = {$memberId}")->fetchColumn();
        self::assertSame('suspended', $status);
    }

    public function testReturningTheSameLoanTwiceIsRejected(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember();
        $loanId = $this->service->borrow($memberId, $bookId, $this->staffId);
        $this->service->returnLoan($loanId, $this->staffId);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('already been returned');
        $this->service->returnLoan($loanId, $this->staffId);
    }

    public function testReturnedCopyBecomesAvailableAgain(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 1);
        $first = $this->makeMember('M-0001');
        $second = $this->makeMember('M-0002');
        $loanId = $this->service->borrow($first, $bookId, $this->staffId);

        $this->service->returnLoan($loanId, $this->staffId);

        self::assertGreaterThan(0, $this->service->borrow($second, $bookId, $this->staffId));
    }

    public function testUnknownMemberOrBookIsRejected(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Member not found');
        $this->service->borrow(9999, $bookId, $this->staffId);
    }

    public function testFailedBorrowLeavesNoPartialRows(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 2);
        $memberId = $this->makeMember('M-0001', 'suspended');

        try {
            $this->service->borrow($memberId, $bookId, $this->staffId);
        } catch (DomainException) {
            // expected
        }

        self::assertSame(0, (int) $this->db->query('SELECT COUNT(*) FROM loans')->fetchColumn());
    }

    public function testActiveAndOverdueCounts(): void
    {
        $bookId = $this->makeBook($this->categoryId, '9780132350884', 3);
        $memberId = $this->makeMember();
        $loanId = $this->service->borrow($memberId, $bookId, $this->staffId);
        $this->db->exec("UPDATE loans SET due_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY) WHERE id = {$loanId}");

        self::assertSame(1, $this->loans->countActive());
        self::assertSame(1, $this->loans->countOverdue());
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Book;
use App\Models\Member;
use App\Services\LoanService;
use DomainException;
use PDO;

final class LoanController
{
    private readonly Member $members;
    private readonly Book $books;
    private readonly LoanService $loanService;

    public function __construct(PDO $db)
    {
        $this->members = new Member($db);
        $this->books = new Book($db);
        $this->loanService = new LoanService(
            $db,
            (int) config('app.loan_days', 14),
            (int) config('app.max_active_loans', 3),
            (int) config('app.fine_per_day', 1000),
        );
    }

    public function create(): void
    {
        $this->renderForm([], []);
    }

    public function store(): void
    {
        verify_csrf();

        $memberId = (int) ($_POST['member_id'] ?? 0);
        $bookId = (int) ($_POST['book_id'] ?? 0);

        if ($memberId <= 0 || $bookId <= 0) {
            http_response_code(422);
            $this->renderForm(
                ['form' => 'Choose a member and a book.'],
                ['member_id' => $memberId, 'book_id' => $bookId],
            );

            return;
        }

        try {
            $loanId = $this->loanService->borrow($memberId, $bookId, (int) Auth::id());
        } catch (DomainException $exception) {
            http_response_code(422);
            $this->renderForm(
                ['form' => $exception->getMessage()],
                ['member_id' => $memberId, 'book_id' => $bookId],
            );

            return;
        }

        flash('success', 'Book borrowed. The loan has been recorded.');
        redirect('returns?loan=' . $loanId);
    }

    /**
     * @param array<string, string> $errors
     * @param array<string, int> $values
     */
    private function renderForm(array $errors, array $values): void
    {
        render('loans/create', [
            'title' => 'Borrow Book',
            'styles' => ['pages/loans.css'],
            'members' => $this->members->allActive(),
            'books' => $this->books->paginate('', 'title', 'asc', 1, 1000)['items'],
            'errors' => $errors,
            'values' => $values,
            'loanDays' => (int) config('app.loan_days', 14),
        ]);
    }
}

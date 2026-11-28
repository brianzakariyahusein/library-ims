<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Loan;
use App\Services\LoanService;
use DomainException;
use PDO;

final class ReturnController
{
    private readonly Loan $loans;
    private readonly LoanService $loanService;

    public function __construct(PDO $db)
    {
        $this->loans = new Loan($db);
        $this->loanService = new LoanService(
            $db,
            (int) config('app.loan_days', 14),
            (int) config('app.max_active_loans', 3),
            (int) config('app.fine_per_day', 1000),
        );
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) config('app.per_page', 10);

        $result = $this->loans->paginateActive($search, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $result = $this->loans->paginateActive($search, $page, $perPage);
        }

        render('returns/index', [
            'title' => 'Returns',
            'styles' => ['pages/returns.css'],
            'loans' => $result['items'],
            'total' => $result['total'],
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'highlight' => (int) ($_GET['loan'] ?? 0),
        ]);
    }

    public function store(string $id): void
    {
        verify_csrf();

        try {
            $result = $this->loanService->returnLoan((int) $id, (int) Auth::id());
        } catch (DomainException $exception) {
            flash('error', $exception->getMessage());
            redirect('returns');
        }

        if ($result['fine'] !== null) {
            flash(
                'error',
                sprintf(
                    'Returned %d day(s) late. A fine of %s was recorded and the member is suspended until it is paid.',
                    $result['days_late'],
                    format_rupiah($result['fine']),
                ),
            );
        } else {
            flash('success', 'Book returned on time.');
        }

        redirect('returns');
    }
}

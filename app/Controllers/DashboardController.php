<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Loan;
use PDO;

final class DashboardController
{
    private readonly Book $books;
    private readonly Category $categories;
    private readonly Loan $loans;
    private readonly Fine $fines;

    public function __construct(PDO $db)
    {
        $this->books = new Book($db);
        $this->categories = new Category($db);
        $this->loans = new Loan($db);
        $this->fines = new Fine($db);
    }

    public function index(): void
    {
        $unpaid = $this->fines->unpaidTotals();

        render('dashboard/index', [
            'title' => 'Dashboard',
            'styles' => ['pages/dashboard.css'],
            'bookCount' => $this->books->countAll(),
            'categoryCount' => $this->categories->countAll(),
            'copyCount' => $this->books->sumCopies(),
            'activeLoans' => $this->loans->countActive(),
            'overdueLoans' => $this->loans->countOverdue(),
            'unpaidFineCount' => $unpaid['count'],
            'unpaidFineAmount' => $unpaid['amount'],
            'recent' => $this->books->recent(5),
        ]);
    }
}

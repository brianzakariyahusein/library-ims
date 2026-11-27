<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Book;
use App\Models\Category;
use PDO;

final class DashboardController
{
    private readonly Book $books;
    private readonly Category $categories;

    public function __construct(PDO $db)
    {
        $this->books = new Book($db);
        $this->categories = new Category($db);
    }

    public function index(): void
    {
        render('dashboard/index', [
            'title' => 'Dashboard',
            'bookCount' => $this->books->countAll(),
            'categoryCount' => $this->categories->countAll(),
            'copyCount' => $this->books->sumCopies(),
            'recent' => $this->books->recent(5),
        ]);
    }
}

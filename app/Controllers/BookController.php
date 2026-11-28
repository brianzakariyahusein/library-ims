<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Shelf;
use App\Services\CoverStorage;
use DomainException;
use PDO;

final class BookController
{
    private readonly Book $books;
    private readonly Category $categories;
    private readonly Shelf $shelves;
    private readonly Loan $loans;

    public function __construct(PDO $db)
    {
        $this->books = new Book($db);
        $this->categories = new Category($db);
        $this->shelves = new Shelf($db);
        $this->loans = new Loan($db);
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'created_at');
        $dir = strtolower((string) ($_GET['dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
        $sort = array_key_exists($sort, Book::SORTABLE) ? $sort : 'created_at';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) config('app.per_page', 10);

        $result = $this->books->paginate($search, $sort, $dir, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $result = $this->books->paginate($search, $sort, $dir, $page, $perPage);
        }

        render('books/index', [
            'title' => 'Books',
            'styles' => ['pages/books.css'],
            'books' => $result['items'],
            'total' => $result['total'],
            'search' => $search,
            'sort' => $sort,
            'dir' => $dir,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function export(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = array_key_exists((string) ($_GET['sort'] ?? ''), Book::SORTABLE) ? (string) $_GET['sort'] : 'created_at';
        $dir = strtolower((string) ($_GET['dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $filename = 'books-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');

        $out = fopen('php://output', 'wb');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ISBN', 'Title', 'Author', 'Category', 'Shelf', 'Publisher', 'Year', 'Total copies', 'Available copies', 'Description']);

        foreach ($this->books->allMatching($search, $sort, $dir) as $book) {
            fputcsv($out, array_map(self::csvSafe(...), [
                $book['isbn'],
                $book['title'],
                $book['author'],
                $book['category_name'],
                $book['shelf_code'] ?? '',
                $book['publisher'],
                $book['publication_year'],
                $book['total_copies'],
                $book['available_copies'],
                $book['description'] ?? '',
            ]));
        }

        fclose($out);
    }

    public function create(): void
    {
        $this->renderForm('books/create', [
            'title' => 'Add Book',
            'submitLabel' => 'Add book',
            'action' => url('books'),
            'errors' => [],
            'values' => [],
            'book' => null,
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        [$data, $errors] = $this->validated($_POST, null);
        $coverName = null;

        if ($errors === [] && isset($_FILES['cover']) && (int) $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $coverName = CoverStorage::store($_FILES['cover']);
            } catch (DomainException $exception) {
                $errors['cover'] = $exception->getMessage();
            }
        }

        if ($errors !== []) {
            if ($coverName !== null) {
                CoverStorage::delete($coverName);
            }

            http_response_code(422);
            $this->renderForm('books/create', [
                'title' => 'Add Book',
                'submitLabel' => 'Add book',
                'action' => url('books'),
                'errors' => $errors,
                'values' => $data,
                'book' => null,
            ]);

            return;
        }

        $data['cover_image'] = $coverName;
        $id = $this->books->create($data);
        flash('success', 'Book added successfully.');
        redirect('books/' . $id);
    }

    public function show(string $id): void
    {
        $book = $this->books->find((int) $id);

        if ($book === null) {
            abort(404, 'Book not found.');
        }

        $bookId = (int) $book['id'];

        render('books/detail', [
            'title' => 'Book Details',
            'styles' => ['pages/books.css'],
            'book' => $book,
            'coverUrl' => CoverStorage::url($book['cover_image'] ?? null),
            'loanHistory' => $this->loans->historyForBook($bookId),
            'activeLoans' => $this->loans->activeCountForBook($bookId),
        ]);
    }

    public function edit(string $id): void
    {
        $book = $this->books->find((int) $id);

        if ($book === null) {
            abort(404, 'Book not found.');
        }

        $this->renderForm('books/edit', [
            'title' => 'Edit Book',
            'submitLabel' => 'Save changes',
            'action' => url('books/' . $book['id']),
            'errors' => [],
            'values' => $book,
            'book' => $book,
        ]);
    }

    public function update(string $id): void
    {
        verify_csrf();

        $bookId = (int) $id;
        $book = $this->books->find($bookId);

        if ($book === null) {
            abort(404, 'Book not found.');
        }

        [$data, $errors] = $this->validated($_POST, $bookId);
        $newCover = null;

        if ($errors === []) {
            $this->ensureCopiesCoverActiveLoans($bookId, $data, $errors);
        }

        if ($errors === [] && isset($_FILES['cover']) && (int) $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $newCover = CoverStorage::store($_FILES['cover']);
            } catch (DomainException $exception) {
                $errors['cover'] = $exception->getMessage();
            }
        }

        if ($errors !== []) {
            if ($newCover !== null) {
                CoverStorage::delete($newCover);
            }

            http_response_code(422);
            $this->renderForm('books/edit', [
                'title' => 'Edit Book',
                'submitLabel' => 'Save changes',
                'action' => url('books/' . $bookId),
                'errors' => $errors,
                'values' => array_merge($book, $data),
                'book' => $book,
            ]);

            return;
        }

        $removeCover = isset($_POST['remove_cover']);
        $oldCover = $book['cover_image'] ?? null;

        if ($newCover !== null) {
            $data['cover_image'] = $newCover;
        } elseif ($removeCover) {
            $data['cover_image'] = null;
        } else {
            $data['cover_image'] = $oldCover;
        }

        $this->books->update($bookId, $data);

        if ($oldCover !== null && $oldCover !== $data['cover_image']) {
            CoverStorage::delete($oldCover);
        }

        flash('success', 'Book updated successfully.');
        redirect('books/' . $bookId);
    }

    public function destroy(string $id): void
    {
        verify_csrf();

        $bookId = (int) $id;
        $book = $this->books->find($bookId);

        if ($book === null) {
            abort(404, 'Book not found.');
        }

        if ($this->loans->activeCountForBook($bookId) > 0) {
            flash('error', 'This book is still on loan. Record its return before deleting it.');
            redirect('books/' . $bookId);
        }

        if ($this->loans->totalCountForBook($bookId) > 0) {
            flash('error', 'This book has loan records and cannot be deleted, so the borrowing history is kept.');
            redirect('books/' . $bookId);
        }

        $this->books->delete($bookId);
        CoverStorage::delete($book['cover_image'] ?? null);
        flash('success', 'Book deleted successfully.');
        redirect('books');
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function validated(array $input, ?int $ignoreId): array
    {
        $data = [
            'isbn' => Validator::normalizeIsbn((string) ($input['isbn'] ?? '')),
            'title' => trim((string) ($input['title'] ?? '')),
            'author' => trim((string) ($input['author'] ?? '')),
            'category_id' => (int) ($input['category_id'] ?? 0),
            'shelf_id' => (int) ($input['shelf_id'] ?? 0),
            'publisher' => trim((string) ($input['publisher'] ?? '')),
            'publication_year' => trim((string) ($input['publication_year'] ?? '')),
            'total_copies' => trim((string) ($input['total_copies'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
        ];

        $errors = Validator::validateBook($data, (int) date('Y'));

        if (!isset($errors['category_id']) && !$this->categories->exists($data['category_id'])) {
            $errors['category_id'] = 'Selected category does not exist.';
        }

        if ($data['shelf_id'] > 0 && !$this->shelves->exists($data['shelf_id'])) {
            $errors['shelf_id'] = 'Selected shelf does not exist.';
        }

        if (!isset($errors['isbn']) && $this->books->isbnExists($data['isbn'], $ignoreId)) {
            $errors['isbn'] = 'ISBN is already registered.';
        }

        return [$data, $errors];
    }

    /**
     * Total copies cannot drop below the number of copies currently on loan.
     *
     * @param array<string, mixed> $data
     * @param array<string, string> $errors
     */
    private function ensureCopiesCoverActiveLoans(int $bookId, array $data, array &$errors): void
    {
        $onLoan = $this->loans->activeCountForBook($bookId);

        if ((int) $data['total_copies'] < $onLoan) {
            $errors['total_copies'] = sprintf(
                'Total copies cannot be lower than the %d copies currently on loan.',
                $onLoan,
            );
        }
    }

    /**
     * @param array<string, mixed> $vars
     */
    private function renderForm(string $view, array $vars): void
    {
        render($view, $vars + [
            'styles' => ['pages/books.css'],
            'categories' => $this->categories->allWithBookCounts(),
            'shelves' => $this->shelves->all(),
            'coverUrl' => CoverStorage::url($vars['values']['cover_image'] ?? null),
        ]);
    }

    private static function csvSafe(mixed $value): string
    {
        $text = (string) $value;

        // Stop spreadsheet formula injection when the file is opened in Excel or Sheets.
        return preg_match('/^[=+\-@\t\r]/', $text) === 1 ? "'" . $text : $text;
    }
}

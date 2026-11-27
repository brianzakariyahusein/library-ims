<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Book;
use App\Models\Category;
use PDO;

final class BookController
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
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) config('app.per_page', 10);

        $result = $this->books->paginate($search, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $result = $this->books->paginate($search, $page, $perPage);
        }

        render('books/index', [
            'title' => 'Books',
            'books' => $result['items'],
            'total' => $result['total'],
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function create(): void
    {
        render('books/create', [
            'title' => 'Add Book',
            'categories' => $this->categories->allWithBookCounts(),
            'errors' => [],
            'values' => [],
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        [$data, $errors] = $this->validated($_POST, null);

        if ($errors !== []) {
            http_response_code(422);
            render('books/create', [
                'title' => 'Add Book',
                'categories' => $this->categories->allWithBookCounts(),
                'errors' => $errors,
                'values' => $data,
            ]);

            return;
        }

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

        render('books/detail', ['title' => 'Book Details', 'book' => $book]);
    }

    public function edit(string $id): void
    {
        $book = $this->books->find((int) $id);

        if ($book === null) {
            abort(404, 'Book not found.');
        }

        render('books/edit', [
            'title' => 'Edit Book',
            'book' => $book,
            'categories' => $this->categories->allWithBookCounts(),
            'errors' => [],
            'values' => $book,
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

        if ($errors !== []) {
            http_response_code(422);
            render('books/edit', [
                'title' => 'Edit Book',
                'book' => $book,
                'categories' => $this->categories->allWithBookCounts(),
                'errors' => $errors,
                'values' => array_merge($book, $data),
            ]);

            return;
        }

        $this->books->update($bookId, $data);
        flash('success', 'Book updated successfully.');
        redirect('books/' . $bookId);
    }

    public function destroy(string $id): void
    {
        verify_csrf();

        $bookId = (int) $id;
        if ($this->books->find($bookId) === null) {
            abort(404, 'Book not found.');
        }

        $this->books->delete($bookId);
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
            'publisher' => trim((string) ($input['publisher'] ?? '')),
            'publication_year' => trim((string) ($input['publication_year'] ?? '')),
            'total_copies' => trim((string) ($input['total_copies'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
        ];

        $errors = Validator::validateBook($data, (int) date('Y'));

        if (!isset($errors['category_id']) && !$this->categories->exists($data['category_id'])) {
            $errors['category_id'] = 'Selected category does not exist.';
        }

        if (!isset($errors['isbn']) && $this->books->isbnExists($data['isbn'], $ignoreId)) {
            $errors['isbn'] = 'ISBN is already registered.';
        }

        return [$data, $errors];
    }
}

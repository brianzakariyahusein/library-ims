<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Shelf;
use PDO;

final class ShelfController
{
    private readonly Shelf $shelves;

    public function __construct(PDO $db)
    {
        $this->shelves = new Shelf($db);
    }

    public function index(): void
    {
        $editId = (int) ($_GET['edit'] ?? 0);
        $shelf = $editId > 0 ? $this->shelves->find($editId) : null;

        if ($shelf === null) {
            $this->renderIndex([], [], null);

            return;
        }

        $this->renderIndex([], ['code' => $shelf['code'], 'name' => $shelf['name']], $editId);
    }

    public function store(): void
    {
        verify_csrf();

        $data = $this->input($_POST);
        $errors = Validator::validateShelf($data);

        if (!isset($errors['code']) && $this->shelves->codeExists($data['code'])) {
            $errors['code'] = 'Shelf code already exists.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->renderIndex($errors, $data);

            return;
        }

        $this->shelves->create($data['code'], $data['name']);
        flash('success', 'Shelf added successfully.');
        redirect('shelves');
    }

    public function update(string $id): void
    {
        verify_csrf();

        $shelfId = (int) $id;
        if ($this->shelves->find($shelfId) === null) {
            abort(404, 'Shelf not found.');
        }

        $data = $this->input($_POST);
        $errors = Validator::validateShelf($data);

        if (!isset($errors['code']) && $this->shelves->codeExists($data['code'], $shelfId)) {
            $errors['code'] = 'Shelf code already exists.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->renderIndex($errors, $data, $shelfId);

            return;
        }

        $this->shelves->update($shelfId, $data['code'], $data['name']);
        flash('success', 'Shelf updated successfully.');
        redirect('shelves');
    }

    public function destroy(string $id): void
    {
        verify_csrf();

        $shelfId = (int) $id;
        if ($this->shelves->find($shelfId) === null) {
            abort(404, 'Shelf not found.');
        }

        if ($this->shelves->bookCount($shelfId) > 0) {
            flash('error', 'Shelf still has books. Move those books to another shelf first.');
            redirect('shelves');
        }

        $this->shelves->delete($shelfId);
        flash('success', 'Shelf deleted successfully.');
        redirect('shelves');
    }

    /**
     * @param array<string, string> $errors
     * @param array<string, mixed> $values
     */
    private function renderIndex(array $errors, array $values, ?int $editingId = null): void
    {
        render('shelves/index', [
            'title' => 'Shelves',
            'styles' => ['pages/shelves.css'],
            'shelves' => $this->shelves->allWithBookCounts(),
            'errors' => $errors,
            'values' => $values,
            'editingId' => $editingId,
        ]);
    }

    /**
     * @param array<string, mixed> $input
     * @return array{code: string, name: string}
     */
    private function input(array $input): array
    {
        return [
            'code' => trim((string) ($input['code'] ?? '')),
            'name' => trim((string) ($input['name'] ?? '')),
        ];
    }
}

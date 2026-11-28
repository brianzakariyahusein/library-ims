<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Category;
use PDO;

final class CategoryController
{
    private readonly Category $categories;

    public function __construct(PDO $db)
    {
        $this->categories = new Category($db);
    }

    public function index(): void
    {
        render('categories/index', [
            'title' => 'Categories',
            'styles' => ['pages/categories.css'],
            'categories' => $this->categories->allWithBookCounts(),
            'errors' => [],
            'values' => [],
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        $data = ['name' => trim((string) ($_POST['name'] ?? ''))];
        $errors = Validator::validateCategory($data);

        if (!isset($errors['name']) && $this->categories->nameExists($data['name'])) {
            $errors['name'] = 'Category name already exists.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('categories/index', [
                'title' => 'Categories',
            'styles' => ['pages/categories.css'],
                'categories' => $this->categories->allWithBookCounts(),
                'errors' => $errors,
                'values' => $data,
            ]);

            return;
        }

        $this->categories->create($data['name']);
        flash('success', 'Category added successfully.');
        redirect('categories');
    }

    public function update(string $id): void
    {
        verify_csrf();

        $categoryId = (int) $id;
        if ($this->categories->find($categoryId) === null) {
            abort(404, 'Category not found.');
        }

        $data = ['name' => trim((string) ($_POST['name'] ?? ''))];
        $errors = Validator::validateCategory($data);

        if (!isset($errors['name']) && $this->categories->nameExists($data['name'], $categoryId)) {
            $errors['name'] = 'Category name already exists.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('categories/index', [
                'title' => 'Categories',
            'styles' => ['pages/categories.css'],
                'categories' => $this->categories->allWithBookCounts(),
                'errors' => $errors,
                'values' => $data,
            ]);

            return;
        }

        $this->categories->update($categoryId, $data['name']);
        flash('success', 'Category updated successfully.');
        redirect('categories');
    }

    public function destroy(string $id): void
    {
        verify_csrf();

        $categoryId = (int) $id;
        if ($this->categories->find($categoryId) === null) {
            abort(404, 'Category not found.');
        }

        if ($this->categories->bookCount($categoryId) > 0) {
            flash('error', 'Category still has books. Move or delete those books first.');
            redirect('categories');
        }

        $this->categories->delete($categoryId);
        flash('success', 'Category deleted successfully.');
        redirect('categories');
    }
}

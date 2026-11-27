<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public const ISBN_PATTERN = '/^(?:\d{9}[\dX]|\d{13})$/';

    /**
     * Strip separators and normalise the check digit so ISBNs are unique in one form.
     */
    public static function normalizeIsbn(string $isbn): string
    {
        return strtoupper((string) preg_replace('/[\s-]+/', '', $isbn));
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string> field => error message
     */
    public static function validateBook(array $data, int $currentYear): array
    {
        $errors = [];

        $isbn = (string) ($data['isbn'] ?? '');
        if ($isbn === '') {
            $errors['isbn'] = 'ISBN is required.';
        } elseif (preg_match(self::ISBN_PATTERN, $isbn) !== 1) {
            $errors['isbn'] = 'ISBN must be a valid ISBN-10 or ISBN-13.';
        }

        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') {
            $errors['title'] = 'Title is required.';
        } elseif (mb_strlen($title) > 255) {
            $errors['title'] = 'Title must be at most 255 characters.';
        }

        $author = trim((string) ($data['author'] ?? ''));
        if ($author === '') {
            $errors['author'] = 'Author is required.';
        } elseif (mb_strlen($author) > 255) {
            $errors['author'] = 'Author must be at most 255 characters.';
        }

        $categoryId = (int) ($data['category_id'] ?? 0);
        if ($categoryId <= 0) {
            $errors['category_id'] = 'Category is required.';
        }

        $publisher = trim((string) ($data['publisher'] ?? ''));
        if ($publisher === '') {
            $errors['publisher'] = 'Publisher is required.';
        } elseif (mb_strlen($publisher) > 255) {
            $errors['publisher'] = 'Publisher must be at most 255 characters.';
        }

        $year = trim((string) ($data['publication_year'] ?? ''));
        if ($year === '') {
            $errors['publication_year'] = 'Publication year is required.';
        } elseif (preg_match('/^\d{4}$/', $year) !== 1 || (int) $year < 1901 || (int) $year > $currentYear + 1) {
            $errors['publication_year'] = 'Publication year must be between 1901 and ' . ($currentYear + 1) . '.';
        }

        $copies = trim((string) ($data['total_copies'] ?? ''));
        if ($copies === '') {
            $errors['total_copies'] = 'Total copies is required.';
        } elseif (preg_match('/^\d+$/', $copies) !== 1) {
            $errors['total_copies'] = 'Total copies must be a non-negative integer.';
        }

        $description = (string) ($data['description'] ?? '');
        if (mb_strlen($description) > 5000) {
            $errors['description'] = 'Description must be at most 5000 characters.';
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    public static function validateCategory(array $data): array
    {
        $errors = [];
        $name = trim((string) ($data['name'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Category name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Category name must be at most 100 characters.';
        }

        return $errors;
    }
}

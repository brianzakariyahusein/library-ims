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

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    public static function validateStaff(array $data, bool $creating): array
    {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Name must be at most 100 characters.';
        }

        $username = trim((string) ($data['username'] ?? ''));
        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username) !== 1) {
            $errors['username'] = 'Username must be 3 to 50 characters: letters, digits, dot, dash, or underscore.';
        }

        $role = (string) ($data['role'] ?? '');
        if (!in_array($role, ['admin', 'staff'], true)) {
            $errors['role'] = 'Role must be admin or staff.';
        }

        if ($creating) {
            $errors = $errors + self::validatePassword((string) ($data['password'] ?? ''));
        }

        return $errors;
    }

    /**
     * @return array<string, string>
     */
    public static function validatePassword(string $password): array
    {
        if (strlen($password) < 8) {
            return ['password' => 'Password must be at least 8 characters.'];
        }

        if (strlen($password) > 255) {
            return ['password' => 'Password must be at most 255 characters.'];
        }

        return [];
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    public static function validateMember(array $data, bool $creating): array
    {
        $errors = [];

        $code = trim((string) ($data['member_code'] ?? ''));
        if ($code === '') {
            $errors['member_code'] = 'Member code is required.';
        } elseif (preg_match('/^[A-Za-z0-9-]{3,20}$/', $code) !== 1) {
            $errors['member_code'] = 'Member code must be 3 to 20 characters: letters, digits, or dash.';
        }

        $name = trim((string) ($data['full_name'] ?? ''));
        if ($name === '') {
            $errors['full_name'] = 'Full name is required.';
        } elseif (mb_strlen($name) > 255) {
            $errors['full_name'] = 'Full name must be at most 255 characters.';
        }

        $phone = trim((string) ($data['phone'] ?? ''));
        if ($phone !== '' && (preg_match('/^[0-9+\-\s()]{6,30}$/', $phone) !== 1)) {
            $errors['phone'] = 'Phone may only contain digits, spaces, +, -, and parentheses.';
        }

        $email = trim((string) ($data['email'] ?? ''));
        if ($email !== '' && (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 255)) {
            $errors['email'] = 'Email must be a valid address.';
        }

        $address = (string) ($data['address'] ?? '');
        if (mb_strlen($address) > 2000) {
            $errors['address'] = 'Address must be at most 2000 characters.';
        }

        if (!$creating) {
            $status = (string) ($data['status'] ?? '');
            if (!in_array($status, ['active', 'suspended'], true)) {
                $errors['status'] = 'Status must be active or suspended.';
            }
        }

        return $errors;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    public static function validateShelf(array $data): array
    {
        $errors = [];

        $code = trim((string) ($data['code'] ?? ''));
        if ($code === '') {
            $errors['code'] = 'Shelf code is required.';
        } elseif (preg_match('/^[A-Za-z0-9-]{1,20}$/', $code) !== 1) {
            $errors['code'] = 'Shelf code must be up to 20 characters: letters, digits, or dash.';
        }

        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Shelf name is required.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Shelf name must be at most 100 characters.';
        }

        return $errors;
    }
}

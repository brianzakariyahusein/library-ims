<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Validator;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function validBook(): array
    {
        return [
            'isbn' => '9780132350884',
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'category_id' => 1,
            'publisher' => 'Prentice Hall',
            'publication_year' => '2008',
            'total_copies' => '2',
            'description' => 'A handbook of agile software craftsmanship.',
        ];
    }

    public function testValidBookPasses(): void
    {
        self::assertSame([], Validator::validateBook($this->validBook(), 2026));
    }

    public function testIsbnIsNormalized(): void
    {
        self::assertSame('9780132350884', Validator::normalizeIsbn('978-0-13-235088-4'));
        self::assertSame('030640615X', Validator::normalizeIsbn('0 306 40615 x'));
    }

    public function testInvalidIsbnIsRejected(): void
    {
        $book = $this->validBook();
        $book['isbn'] = '12345';

        self::assertArrayHasKey('isbn', Validator::validateBook($book, 2026));
    }

    public function testRequiredFieldsAreRejectedWhenEmpty(): void
    {
        $errors = Validator::validateBook([], 2026);

        foreach (['isbn', 'title', 'author', 'category_id', 'publisher', 'publication_year', 'total_copies'] as $field) {
            self::assertArrayHasKey($field, $errors);
        }
    }

    public function testPublicationYearMustBeReasonable(): void
    {
        $book = $this->validBook();
        $book['publication_year'] = '1800';
        self::assertArrayHasKey('publication_year', Validator::validateBook($book, 2026));

        $book['publication_year'] = '3000';
        self::assertArrayHasKey('publication_year', Validator::validateBook($book, 2026));
    }

    public function testCopiesMustBeNonNegativeInteger(): void
    {
        $book = $this->validBook();
        $book['total_copies'] = '-1';
        self::assertArrayHasKey('total_copies', Validator::validateBook($book, 2026));

        $book['total_copies'] = '2.5';
        self::assertArrayHasKey('total_copies', Validator::validateBook($book, 2026));

        $book['total_copies'] = '0';
        self::assertArrayNotHasKey('total_copies', Validator::validateBook($book, 2026));
    }

    public function testTitleLengthIsLimited(): void
    {
        $book = $this->validBook();
        $book['title'] = str_repeat('a', 256);

        self::assertArrayHasKey('title', Validator::validateBook($book, 2026));
    }

    public function testCategoryNameValidation(): void
    {
        self::assertSame([], Validator::validateCategory(['name' => 'Fiction']));
        self::assertArrayHasKey('name', Validator::validateCategory(['name' => '  ']));
    }
}

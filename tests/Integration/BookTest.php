<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Book;
use App\Models\Category;
use PDO;
use PDOException;

final class BookTest extends IntegrationTestCase
{
    private Book $books;
    private Category $categories;
    private int $categoryId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->books = new Book($this->db);
        $this->categories = new Category($this->db);
        $this->categoryId = $this->categories->create('Fiction');
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function bookData(array $overrides = []): array
    {
        return array_merge([
            'isbn' => '9780132350884',
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'category_id' => $this->categoryId,
            'shelf_id' => 0,
            'publisher' => 'Prentice Hall',
            'publication_year' => '2008',
            'total_copies' => '2',
            'description' => 'A handbook of agile software craftsmanship.',
        ], $overrides);
    }

    public function testCreateAndFindBook(): void
    {
        $id = $this->books->create($this->bookData());
        $book = $this->books->find($id);

        self::assertNotNull($book);
        self::assertSame('Clean Code', $book['title']);
        self::assertSame('9780132350884', $book['isbn']);
        self::assertSame('Fiction', $book['category_name']);
        self::assertSame(2, (int) $book['total_copies']);
        self::assertSame(2, (int) $book['available_copies']);
        self::assertNull($book['shelf_id']);
    }

    public function testDuplicateIsbnIsRejectedByDatabase(): void
    {
        $this->books->create($this->bookData());

        $this->expectException(PDOException::class);
        $this->books->create($this->bookData(['title' => 'Another Book']));
    }

    public function testUpdateBook(): void
    {
        $id = $this->books->create($this->bookData());
        $this->books->update($id, $this->bookData(['title' => 'Clean Architecture', 'isbn' => '9780134494166']));

        $book = $this->books->find($id);

        self::assertSame('Clean Architecture', $book['title']);
        self::assertSame('9780134494166', $book['isbn']);
    }

    public function testDeleteBook(): void
    {
        $id = $this->books->create($this->bookData());

        self::assertTrue($this->books->delete($id));
        self::assertNull($this->books->find($id));
    }

    public function testSearchMatchesTitleAuthorAndIsbn(): void
    {
        $this->books->create($this->bookData());
        $this->books->create($this->bookData([
            'isbn' => '9780261103573',
            'title' => 'The Fellowship of the Ring',
            'author' => 'J. R. R. Tolkien',
        ]));

        self::assertSame(1, $this->books->paginate('Clean', 'title', 'asc', 1, 10)['total']);
        self::assertSame(1, $this->books->paginate('Tolkien', 'title', 'asc', 1, 10)['total']);
        self::assertSame(1, $this->books->paginate('9780261103573', 'title', 'asc', 1, 10)['total']);
        self::assertSame(0, $this->books->paginate('Nothing Here', 'title', 'asc', 1, 10)['total']);
    }

    public function testSearchTreatsWildcardCharactersLiterally(): void
    {
        $this->books->create($this->bookData());

        self::assertSame(0, $this->books->paginate('%', 'title', 'asc', 1, 10)['total']);
        self::assertSame(0, $this->books->paginate('_lean', 'title', 'asc', 1, 10)['total']);
    }

    public function testSortingUsesWhitelistedColumns(): void
    {
        $this->books->create($this->bookData(['isbn' => '9780261103573', 'title' => 'Zeta', 'publication_year' => '1954']));
        $this->books->create($this->bookData(['isbn' => '9780132350884', 'title' => 'Alpha', 'publication_year' => '2008']));

        $byTitle = $this->books->paginate('', 'title', 'asc', 1, 10)['items'];
        self::assertSame(['Alpha', 'Zeta'], array_column($byTitle, 'title'));

        $byYearDesc = $this->books->paginate('', 'publication_year', 'desc', 1, 10)['items'];
        self::assertSame(['Alpha', 'Zeta'], array_column($byYearDesc, 'title'));

        $unknown = $this->books->paginate('', 'password; DROP TABLE books', 'asc', 1, 10)['items'];
        self::assertCount(2, $unknown);
    }

    public function testPaginationReportsTotalAndRespectsLimit(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->books->create($this->bookData([
                'isbn' => '97800000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'title' => 'Book ' . $i,
            ]));
        }

        $result = $this->books->paginate('', 'created_at', 'desc', 2, 5);

        self::assertSame(12, $result['total']);
        self::assertCount(5, $result['items']);
    }

    public function testIsbnExistsCanIgnoreCurrentBook(): void
    {
        $id = $this->books->create($this->bookData());

        self::assertTrue($this->books->isbnExists('9780132350884'));
        self::assertFalse($this->books->isbnExists('9780132350884', $id));
    }

    public function testCategoryWithBooksCannotBeDeleted(): void
    {
        $this->books->create($this->bookData());

        self::assertSame(1, $this->categories->bookCount($this->categoryId));

        $this->expectException(PDOException::class);
        $this->categories->delete($this->categoryId);
    }

    public function testBookCanBeAssignedToShelf(): void
    {
        $this->db->exec("INSERT INTO shelves (code, name) VALUES ('A-01', 'Ground floor')");
        $shelfId = (int) $this->db->lastInsertId();

        $id = $this->books->create($this->bookData(['shelf_id' => $shelfId]));
        $book = $this->books->find($id);

        self::assertSame('A-01', $book['shelf_code']);
    }

    public function testAllMatchingReturnsEveryRowWithoutPaging(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->books->create($this->bookData([
                'isbn' => '97800000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'title' => 'Book ' . $i,
            ]));
        }

        self::assertCount(12, $this->books->allMatching('', 'title', 'asc'));
    }
}

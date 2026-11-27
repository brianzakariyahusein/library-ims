<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Core\Database;
use App\Models\Book;
use App\Models\Category;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

final class BookTest extends TestCase
{
    private PDO $db;
    private Book $books;
    private Category $categories;
    private int $categoryId;

    protected function setUp(): void
    {
        $config = [
            'host' => getenv('DB_HOST') ?: '127.0.0.1',
            'port' => (int) (getenv('DB_PORT') ?: 3307),
            'name' => getenv('DB_NAME') ?: 'library_test',
            'user' => getenv('DB_USER') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: 'rootsecret',
        ];

        try {
            $this->db = Database::connect($config);
        } catch (PDOException $exception) {
            self::markTestSkipped('MySQL is not available: ' . $exception->getMessage());
        }

        $schema = (string) file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql');
        foreach (preg_split('/;\s*\n/', $schema) ?: [] as $statement) {
            if (trim($statement) !== '') {
                $this->db->exec($statement);
            }
        }

        $this->db->exec('DELETE FROM books');
        $this->db->exec('DELETE FROM categories');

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

        self::assertSame(1, $this->books->paginate('Clean', 1, 10)['total']);
        self::assertSame(1, $this->books->paginate('Tolkien', 1, 10)['total']);
        self::assertSame(1, $this->books->paginate('9780261103573', 1, 10)['total']);
        self::assertSame(0, $this->books->paginate('Nothing Here', 1, 10)['total']);
    }

    public function testPaginationReportsTotalAndRespectsLimit(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->books->create($this->bookData([
                'isbn' => '97800000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'title' => 'Book ' . $i,
            ]));
        }

        $result = $this->books->paginate('', 2, 5);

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
}

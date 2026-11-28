<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Models\Shelf;
use PDOException;

final class ShelfTest extends IntegrationTestCase
{
    public function testCreateFindAndUpdateShelf(): void
    {
        $shelves = new Shelf($this->db);
        $id = $shelves->create('A-01', 'Ground floor');

        self::assertTrue($shelves->exists($id));
        self::assertTrue($shelves->codeExists('A-01'));

        $shelves->update($id, 'A-02', 'First floor');
        $found = $shelves->find($id);

        self::assertSame('A-02', $found['code']);
        self::assertSame('First floor', $found['name']);
    }

    public function testCodeUniquenessIgnoresCurrentShelf(): void
    {
        $shelves = new Shelf($this->db);
        $id = $shelves->create('A-01', 'Ground floor');

        self::assertFalse($shelves->codeExists('A-01', $id));
    }

    public function testShelfWithBooksCannotBeDeletedByDatabase(): void
    {
        $shelves = new Shelf($this->db);
        $shelfId = $shelves->create('A-01', 'Ground floor');
        $this->makeBook($this->makeCategory(), '9780132350884', 1, $shelfId);

        self::assertSame(1, $shelves->bookCount($shelfId));

        $this->expectException(PDOException::class);
        $shelves->delete($shelfId);
    }

    public function testEmptyShelfCanBeDeleted(): void
    {
        $shelves = new Shelf($this->db);
        $id = $shelves->create('B-01', 'Empty');

        self::assertTrue($shelves->delete($id));
        self::assertFalse($shelves->exists($id));
    }

    public function testBookCountsAreIncludedInListing(): void
    {
        $shelves = new Shelf($this->db);
        $id = $shelves->create('A-01', 'Ground floor');
        $category = $this->makeCategory();
        $this->makeBook($category, '9780132350884', 1, $id);
        $this->makeBook($category, '9780261103573', 1, $id);

        $row = $shelves->allWithBookCounts()[0];

        self::assertSame(2, (int) $row['book_count']);
    }
}

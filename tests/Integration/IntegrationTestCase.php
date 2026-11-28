<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Core\Database;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

abstract class IntegrationTestCase extends TestCase
{
    /** @var list<string> */
    private const TABLES = ['fines', 'loans', 'books', 'members', 'shelves', 'categories', 'users'];

    protected PDO $db;

    private static bool $schemaReady = false;

    protected function setUp(): void
    {
        parent::setUp();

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

        if (!self::$schemaReady) {
            $this->resetSchema();
            self::$schemaReady = true;
        }

        $this->truncateAll();
    }

    /**
     * Drop and recreate every table from database/schema.sql so that the test database
     * always matches the current schema.
     */
    private function resetSchema(): void
    {
        $this->db->exec('SET FOREIGN_KEY_CHECKS = 0');

        foreach (self::TABLES as $table) {
            $this->db->exec('DROP TABLE IF EXISTS ' . $table);
        }

        $this->db->exec('SET FOREIGN_KEY_CHECKS = 1');

        $schema = (string) file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql');
        foreach (preg_split('/;\s*\n/', $schema) ?: [] as $statement) {
            if (trim($statement) !== '') {
                $this->db->exec($statement);
            }
        }
    }

    private function truncateAll(): void
    {
        $this->db->exec('SET FOREIGN_KEY_CHECKS = 0');

        foreach (self::TABLES as $table) {
            $this->db->exec('TRUNCATE TABLE ' . $table);
        }

        $this->db->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    protected function makeUser(string $username, string $role = 'staff', bool $active = true): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, username, password_hash, role, is_active)
             VALUES (:name, :username, :hash, :role, :active)'
        );
        $stmt->execute([
            'name' => ucfirst($username),
            'username' => $username,
            'hash' => password_hash('Password#123', PASSWORD_DEFAULT),
            'role' => $role,
            'active' => $active ? 1 : 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    protected function makeCategory(string $name = 'Fiction'): int
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);

        return (int) $this->db->lastInsertId();
    }

    protected function makeBook(int $categoryId, string $isbn = '9780132350884', int $copies = 2, ?int $shelfId = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO books (isbn, title, author, category_id, shelf_id, publisher, publication_year, total_copies)
             VALUES (:isbn, :title, :author, :category, :shelf, :publisher, 2008, :copies)'
        );
        $stmt->execute([
            'isbn' => $isbn,
            'title' => 'Book ' . $isbn,
            'author' => 'Test Author',
            'category' => $categoryId,
            'shelf' => $shelfId,
            'publisher' => 'Test Publisher',
            'copies' => $copies,
        ]);

        return (int) $this->db->lastInsertId();
    }

    protected function makeMember(string $code = 'M-0001', string $status = 'active'): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO members (member_code, full_name, status) VALUES (:code, :name, :status)'
        );
        $stmt->execute(['code' => $code, 'name' => 'Member ' . $code, 'status' => $status]);

        return (int) $this->db->lastInsertId();
    }
}

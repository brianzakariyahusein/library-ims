<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\CoverStorage;
use DomainException;
use PHPUnit\Framework\TestCase;

final class CoverStorageTest extends TestCase
{
    public function testUrlIsNullWithoutCover(): void
    {
        self::assertNull(CoverStorage::url(null));
        self::assertNull(CoverStorage::url(''));
    }

    public function testUrlPointsIntoCoversDirectory(): void
    {
        self::assertStringEndsWith('/assets/images/covers/abc.png', CoverStorage::url('abc.png'));
    }

    public function testDeleteIgnoresPathTraversal(): void
    {
        CoverStorage::delete('../../config/config.php');

        self::assertFileExists(dirname(__DIR__, 2) . '/config/config.php');
    }

    public function testMissingUploadIsReported(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('No cover image was selected');

        CoverStorage::store(['error' => UPLOAD_ERR_NO_FILE, 'tmp_name' => '']);
    }

    public function testNonUploadedFileIsRejected(): void
    {
        $this->expectException(DomainException::class);

        CoverStorage::store(['error' => UPLOAD_ERR_OK, 'tmp_name' => __FILE__]);
    }
}

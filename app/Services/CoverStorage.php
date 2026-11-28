<?php

declare(strict_types=1);

namespace App\Services;

use DomainException;
use finfo;

final class CoverStorage
{
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validate an uploaded image and move it into the covers directory.
     *
     * @param array<string, mixed> $file one entry of $_FILES
     * @return string the stored file name
     *
     * @throws DomainException when the upload is missing, too large, or not an allowed image
     */
    public static function store(array $file): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error !== UPLOAD_ERR_OK) {
            throw new DomainException(match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Cover image is too large.',
                UPLOAD_ERR_NO_FILE => 'No cover image was selected.',
                default => 'Cover image could not be uploaded.',
            });
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmp)) {
            throw new DomainException('Cover image could not be uploaded.');
        }

        $maxBytes = (int) config('upload.cover_max_bytes', 2 * 1024 * 1024);
        if ((int) filesize($tmp) > $maxBytes) {
            throw new DomainException('Cover image must be 2 MB or smaller.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset(self::ALLOWED_TYPES[$mime])) {
            throw new DomainException('Cover image must be a JPG, PNG, or WebP file.');
        }

        $directory = (string) config('upload.cover_dir');
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new DomainException('Cover directory could not be created.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mime];

        if (!move_uploaded_file($tmp, $directory . DIRECTORY_SEPARATOR . $name)) {
            throw new DomainException('Cover image could not be saved.');
        }

        return $name;
    }

    public static function delete(?string $name): void
    {
        if ($name === null || $name === '' || basename($name) !== $name) {
            return;
        }

        $path = (string) config('upload.cover_dir') . DIRECTORY_SEPARATOR . $name;

        if (is_file($path)) {
            unlink($path);
        }
    }

    public static function url(?string $name): ?string
    {
        return $name === null || $name === '' ? null : url('assets/images/covers/' . rawurlencode($name));
    }
}

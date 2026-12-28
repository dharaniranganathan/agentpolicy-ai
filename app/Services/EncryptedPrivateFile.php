<?php

namespace App\\Services;

use Illuminate\\Http\\UploadedFile;
use Illuminate\\Support\\Facades\\Crypt;
use Illuminate\\Support\\Facades\\Storage;
use RuntimeException;

class EncryptedPrivateFile
{
    /**
     * Encrypt the complete file payload with Laravel's APP_KEY before writing it.
     * The encrypted envelope also preserves the original MIME type for private previews.
     */
    public function store(UploadedFile $file, string $directory, string $disk = 'local'): string
    {
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Unable to read uploaded file.');
        }

        $payload = json_encode([
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'contents' => base64_encode($contents),
        ], JSON_THROW_ON_ERROR);

        $path = trim($directory, '/') . '/' . str()->uuid() . '.enc';
        Storage::disk($disk)->put($path, Crypt::encryptString($payload));

        return $path;
    }

    /**
     * Return the decrypted bytes and original MIME type. Decryption failures
     * intentionally fail closed; ciphertext is never served as a file.
     *
     * @return array{contents: string, mime_type: string}
     */
    public function read(string $path, string $disk = 'local'): array
    {
        $ciphertext = Storage::disk($disk)->get($path);
        $payload = json_decode(Crypt::decryptString($ciphertext), true, 512, JSON_THROW_ON_ERROR);
        $contents = base64_decode($payload['contents'] ?? '', true);

        if (! is_string($contents) || ! is_string($payload['mime_type'] ?? null)) {
            throw new RuntimeException('Encrypted file payload is invalid.');
        }

        return ['contents' => $contents, 'mime_type' => $payload['mime_type']];
    }

    public function delete(string $path, string $disk = 'local'): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    public function exists(string $path, string $disk = 'local'): bool
    {
        return Storage::disk($disk)->exists($path);
    }
}

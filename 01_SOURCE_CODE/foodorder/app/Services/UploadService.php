<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

final class UploadService
{
    private const ALLOWED_MIME = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @return array{ok: bool, filename: ?string, error: ?string}
     */
    public function storeImage(?UploadedFile $file, string $subFolder, string $prefix, int $maxMb = 3): array
    {
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'filename' => null, 'error' => null];
        }
        if (! $file->isValid()) {
            return ['ok' => false, 'filename' => null, 'error' => 'Berkas gambar tidak valid saat diunggah.'];
        }
        if ($file->getSize() > $maxMb * 1024 * 1024) {
            return ['ok' => false, 'filename' => null, 'error' => "Ukuran gambar maksimal {$maxMb} MB."];
        }
        $ext = self::ALLOWED_MIME[$file->getMimeType()] ?? null;
        if ($ext === null) {
            return ['ok' => false, 'filename' => null, 'error' => 'Format gambar harus JPG, PNG, atau WEBP.'];
        }

        $dir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $subFolder;
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            return ['ok' => false, 'filename' => null, 'error' => 'Direktori penyimpanan upload tidak tersedia.'];
        }

        $filename = $prefix . '_' . bin2hex(random_bytes(10)) . '.' . $ext;
        if (! $file->move($dir, $filename)) {
            return ['ok' => false, 'filename' => null, 'error' => 'Gagal menyimpan berkas gambar ke server.'];
        }

        return ['ok' => true, 'filename' => $filename, 'error' => null];
    }
}

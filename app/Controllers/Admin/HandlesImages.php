<?php

namespace App\Controllers\Admin;

trait HandlesImages
{
    // Hanya ubah kolom yang diunggah. Foto lama bisa dipakai halaman lain.
    private function uploadedImages(array $fields, string $directory = 'web_naila_residence/images'): array
    {
        $images = [];
        foreach ($fields as $field) {
            $file = $this->request->getFile($field);
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if (!$file->isValid()) {
                throw new \RuntimeException('Unggahan gambar gagal.');
            }
            $extension = match ($file->getMimeType()) {
                'image/jpeg', 'image/jpg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                default => throw new \RuntimeException('Format gambar tidak didukung.'),
            };
            $file->move(FCPATH . $directory, bin2hex(random_bytes(16)) . '.' . $extension);
            $images[$field] = $file->getName();
        }

        return $images;
    }
}

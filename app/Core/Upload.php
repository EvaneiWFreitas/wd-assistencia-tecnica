<?php

namespace App\Core;

/** Manipulação segura de uploads de arquivos. */
class Upload
{
    public const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    public const DOC_TYPES = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

    public static function store(array $file, string $subdir = '', int $maxBytes = 5242880, array $allowed = self::IMAGE_TYPES): ?string
    {
        if (!isset($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Falha no upload do arquivo.');
        }
        if ($file['size'] > $maxBytes) {
            throw new \RuntimeException('Arquivo excede o tamanho máximo permitido (' . round($maxBytes / 1048576, 1) . ' MB).');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Tipo de arquivo não permitido.');
        }

        $ext = $allowed[$mime];
        $subdir = trim($subdir, '/');
        $dir = PUBLIC_PATH . '/uploads' . ($subdir ? '/' . $subdir : '');
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Não foi possível criar o diretório de upload.');
        }

        $name = date('YmdHis') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $target = $dir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new \RuntimeException('Não foi possível salvar o arquivo enviado.');
        }

        return 'uploads' . ($subdir ? '/' . $subdir : '') . '/' . $name;
    }

    public static function delete(?string $relative): void
    {
        if (!$relative) {
            return;
        }
        $path = PUBLIC_PATH . '/' . ltrim($relative, '/');
        $real = realpath($path);
        $base = realpath(PUBLIC_PATH . '/uploads');
        if ($real && $base && str_starts_with($real, $base) && is_file($real)) {
            @unlink($real);
        }
    }
}

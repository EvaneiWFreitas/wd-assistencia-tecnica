<?php

namespace App\Core;

/** Mensagens flash (sucesso/erro) entre requisições. */
class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash'][$type][] = $message;
    }

    public static function all(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }

    public static function has(): bool
    {
        return !empty($_SESSION['_flash']);
    }
}

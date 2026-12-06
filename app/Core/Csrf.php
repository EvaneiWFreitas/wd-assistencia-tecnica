<?php

namespace App\Core;

/** Proteção CSRF. */
class Csrf
{
    public static function ensureToken(): void
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
    }

    public static function token(): string
    {
        self::ensureToken();
        return $_SESSION['_csrf'];
    }

    public static function validate(?string $token): bool
    {
        return !empty($_SESSION['_csrf'])
            && is_string($token)
            && hash_equals($_SESSION['_csrf'], $token);
    }

    /** Valida ou aborta a requisição. */
    public static function check(): void
    {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!self::validate($token)) {
            http_response_code(419);
            if (is_ajax()) {
                json_response(['success' => false, 'message' => 'Token de segurança inválido. Recarregue a página.'], 419);
            }
            exit('Sessão expirada ou token CSRF inválido. Recarregue a página e tente novamente.');
        }
    }
}

<?php

namespace App\Core;

/** Autenticação, sessão e controle de permissões. */
class Auth
{
    private static ?array $user = null;

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        if (self::$user === null) {
            self::$user = Database::first(
                'SELECT u.*, p.nome AS perfil_nome, p.slug AS perfil_slug
                 FROM usuarios u LEFT JOIN perfis p ON p.id = u.perfil_id
                 WHERE u.id = ? AND u.status = 1',
                [$_SESSION['user_id']]
            );
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['user_id'] : null;
    }

    public static function perfilSlug(): ?string
    {
        return self::user()['perfil_slug'] ?? null;
    }

    public static function isSuperAdmin(): bool
    {
        return self::perfilSlug() === 'super_admin';
    }

    public static function isAdmin(): bool
    {
        return in_array(self::perfilSlug(), ['super_admin', 'admin'], true);
    }

    public static function can(string $permission): bool
    {
        if (!self::check()) {
            return false;
        }
        if (self::isSuperAdmin()) {
            return true;
        }
        $perms = $_SESSION['permissions'] ?? [];
        return in_array($permission, $perms, true);
    }

    public static function requirePermission(string $permission): void
    {
        if (!self::can($permission)) {
            http_response_code(403);
            if (is_ajax()) {
                json_response(['success' => false, 'message' => 'Acesso negado.'], 403);
            }
            View::renderError(403, 'Você não tem permissão para acessar este recurso.');
            exit;
        }
    }

    /** Carrega as permissões efetivas do usuário na sessão. */
    public static function loadPermissions(int $userId, int $perfilId): array
    {
        $perms = Database::select(
            'SELECT DISTINCT p.chave
             FROM permissoes p
             WHERE p.id IN (
                SELECT permissao_id FROM perfil_permissoes WHERE perfil_id = ?
                UNION
                SELECT permissao_id FROM usuarios_permissoes WHERE usuario_id = ?
             )',
            [$perfilId, $userId]
        );
        $list = array_column($perms, 'chave');
        $_SESSION['permissions'] = $list;
        return $list;
    }

    public static function attemptAllowed(string $email): bool
    {
        $max = config('security.login_max_attempts', 5);
        $minutes = config('security.login_lock_minutes', 15);
        try {
            $count = Database::value(
                "SELECT COUNT(*) FROM login_tentativas
                 WHERE (email = ? OR ip = ?) AND sucesso = 0 AND criado_em > (NOW() - INTERVAL ? MINUTE)",
                [$email, Audit::ip(), $minutes],
                0
            );
        } catch (\Throwable $e) {
            return true;
        }
        return (int) $count < $max;
    }

    public static function recordAttempt(string $email, bool $success): void
    {
        try {
            Database::execute(
                'INSERT INTO login_tentativas (email, ip, sucesso, criado_em) VALUES (?, ?, ?, NOW())',
                [$email, Audit::ip(), $success ? 1 : 0]
            );
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Tenta autenticar. Retorna [bool sucesso, string mensagem].
     */
    public static function attempt(string $email, string $senha): array
    {
        if (!self::attemptAllowed($email)) {
            return [false, 'Muitas tentativas. Aguarde alguns minutos e tente novamente.'];
        }

        $user = Database::first(
            'SELECT u.*, p.slug AS perfil_slug FROM usuarios u
             LEFT JOIN perfis p ON p.id = u.perfil_id
             WHERE u.email = ? LIMIT 1',
            [$email]
        );

        if (!$user || $user['status'] != 1 || !password_verify($senha, $user['senha'])) {
            self::recordAttempt($email, false);
            return [false, 'E-mail ou senha inválidos.'];
        }

        self::recordAttempt($email, true);

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_perfil_id'] = (int) $user['perfil_id'];
        $_SESSION['user_perfil_slug'] = $user['perfil_slug'];
        $_SESSION['last_activity'] = time();

        self::loadPermissions((int) $user['id'], (int) $user['perfil_id']);
        Database::execute('UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?', [$user['id']]);
        Audit::log('login', 'usuarios', $user['id'], 'Login realizado');
        self::$user = null;

        return [true, 'ok'];
    }

    public static function logout(): void
    {
        if (self::check()) {
            Audit::log('logout', 'usuarios', self::id(), 'Logout realizado');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    /** Expira a sessão por inatividade. */
    public static function checkTimeout(): void
    {
        $lifetime = config('session.lifetime', 7200);
        if (self::check() && isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > $lifetime) {
                self::logout();
                session_start();
                Flash::set('warning', 'Sessão expirada por inatividade. Faça login novamente.');
            } else {
                $_SESSION['last_activity'] = time();
            }
        }
    }
}

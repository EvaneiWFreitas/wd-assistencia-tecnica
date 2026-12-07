<?php
/*
 * Funções auxiliares globais do sistema W&D ERP.
 */

use App\Core\Csrf;
use App\Core\Flash;

if (!function_exists('e')) {
    /** Escapa saída para evitar XSS. */
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('base_path')) {
    /** Caminho relativo base da aplicação (ex.: /wd-assistencia-tecnica). */
    function base_path(): string
    {
        static $base = null;
        if ($base !== null) {
            return $base;
        }
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($script));
        if ($dir === '.' || $dir === '/') {
            $dir = '';
        }
        $base = rtrim($dir, '/');
        return $base;
    }
}

if (!function_exists('url')) {
    /** Monta URL absoluta/relativa da aplicação. */
    function url(string $path = ''): string
    {
        $path = '/' . ltrim($path, '/');
        if ($path === '/') {
            return base_path() . '/';
        }
        return base_path() . $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('public/assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path, int $status = 302): void
    {
        $target = preg_match('#^https?://#', $path) ? $path : url($path);
        header('Location: ' . $target, true, $status);
        exit;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $token = Csrf::token();
        return '<input type="hidden" name="_token" value="' . e($token) . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('flash')) {
    function flash(string $type, string $message): void
    {
        Flash::set($type, $message);
    }
}

if (!function_exists('old')) {
    /** Recupera valor antigo de formulário após erro de validação (consome a chave). */
    function old(string $key, $default = '')
    {
        if (isset($_SESSION['_old']) && is_array($_SESSION['_old']) && array_key_exists($key, $_SESSION['_old'])) {
            $value = $_SESSION['_old'][$key];
            unset($_SESSION['_old'][$key]);
            return $value;
        }
        return $default;
    }
}

if (!function_exists('money')) {
    function money($value): string
    {
        return 'R$ ' . number_format((float) ($value ?? 0), 2, ',', '.');
    }
}

if (!function_exists('number_br')) {
    function number_br($value, int $decimals = 2): string
    {
        return number_format((float) ($value ?? 0), $decimals, ',', '.');
    }
}

if (!function_exists('parse_money')) {
    /** Converte "1.234,56" ou "1234.56" para float. */
    function parse_money($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        $value = str_replace(['R$', ' ', '.'], '', (string) $value);
        $value = str_replace(',', '.', $value);
        return (float) $value;
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $date, string $format = 'd/m/Y'): string
    {
        if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '-';
        }
        $ts = strtotime($date);
        return $ts ? date($format, $ts) : '-';
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime(?string $date): string
    {
        return format_date($date, 'd/m/Y H:i');
    }
}

if (!function_exists('only_digits')) {
    function only_digits(?string $value): string
    {
        return preg_replace('/\D+/', '', (string) $value);
    }
}

if (!function_exists('format_document')) {
    function format_document(?string $doc): string
    {
        $d = only_digits($doc);
        if (strlen($d) === 11) {
            return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $d);
        }
        if (strlen($d) === 14) {
            return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $d);
        }
        return (string) $doc;
    }
}

if (!function_exists('format_phone')) {
    function format_phone(?string $phone): string
    {
        $p = only_digits($phone);
        if (strlen($p) === 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $p);
        }
        if (strlen($p) === 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $p);
        }
        return (string) $phone;
    }
}

if (!function_exists('input')) {
    function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}

if (!function_exists('is_post')) {
    function is_post(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}

if (!function_exists('is_ajax')) {
    function is_ajax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }
}

if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('config')) {
    function config(string $key, $default = null)
    {
        $parts = explode('.', $key);
        $value = $GLOBALS['config'] ?? [];
        foreach ($parts as $part) {
            if (is_array($value) && array_key_exists($part, $value)) {
                $value = $value[$part];
            } else {
                return $default;
            }
        }
        return $value;
    }
}

if (!function_exists('random_code')) {
    function random_code(string $prefix, int $length = 6): string
    {
        return $prefix . strtoupper(substr(bin2hex(random_bytes(6)), 0, $length));
    }
}

if (!function_exists('status_os_label')) {
    function status_os_list(): array
    {
        return [
            'aberta'                     => ['Aberta', 'primary'],
            'aguardando_avaliacao'       => ['Aguardando Avaliação', 'info'],
            'em_diagnostico'             => ['Em Diagnóstico', 'info'],
            'aguardando_aprovacao'       => ['Aguardando Aprovação', 'warning'],
            'orcamento_aprovado'         => ['Orçamento Aprovado', 'success'],
            'orcamento_recusado'         => ['Orçamento Recusado', 'danger'],
            'aguardando_pecas'           => ['Aguardando Peças', 'warning'],
            'em_manutencao'              => ['Em Manutenção', 'warning'],
            'em_testes'                  => ['Em Testes', 'info'],
            'aguardando_retirada'        => ['Aguardando Retirada', 'primary'],
            'entregue'                   => ['Entregue', 'success'],
            'cancelada'                  => ['Cancelada', 'dark'],
            'sem_conserto'               => ['Sem Conserto', 'secondary'],
        ];
    }
}

if (!function_exists('status_os_info')) {
    function status_os_info(string $status): array
    {
        $list = status_os_list();
        $info = $list[$status] ?? ['Desconhecido', 'secondary'];
        return ['label' => $info[0], 'color' => $info[1]];
    }
}

if (!function_exists('tema_padrao_opcoes')) {
    /** Temas disponíveis para o sistema (chave => rótulo). */
    function tema_padrao_opcoes(): array
    {
        return [
            'light'        => 'Claro (padrão)',
            'dark'         => 'Escuro',
            'light-green'  => 'Claro · Verde',
            'dark-green'   => 'Escuro · Verde',
            'light-purple' => 'Claro · Roxo',
            'dark-purple'  => 'Escuro · Roxo',
            'light-orange' => 'Claro · Laranja',
            'dark-orange'  => 'Escuro · Laranja',
        ];
    }
}

if (!function_exists('setting')) {
    /** Lê uma configuração do sistema (tabela configuracoes) com cache. */
    function setting(string $chave, $default = null)
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $rows = \App\Core\Database::select('SELECT chave, valor FROM configuracoes');
                foreach ($rows as $row) {
                    $cache[$row['chave']] = $row['valor'];
                }
            } catch (\Throwable $e) {
                return $default;
            }
        }
        return $cache[$chave] ?? $default;
    }
}

if (!function_exists('favicon_info')) {
    /** Resolve o ícone do navegador (favicon) ativo com fallback e cache-busting. */
    function favicon_info(?array $empresa = null): array
    {
        $candidates = [];
        if (is_array($empresa) && !empty($empresa['favicon'])) {
            $candidates[] = $empresa['favicon'];
        }
        $candidates[] = setting('site_favicon', '');
        $candidates[] = setting('empresa_logo', '');
        $candidates[] = 'favicon.ico';

        $mimeMap = [
            'png'  => 'image/png',
            'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
        ];

        foreach ($candidates as $candidate) {
            $raw = trim((string) $candidate);
            if ($raw === '') {
                continue;
            }
            if (preg_match('#^https?://#i', $raw)) {
                $ext = strtolower(pathinfo((string) parse_url($raw, PHP_URL_PATH), PATHINFO_EXTENSION));
                return [
                    'path'    => $raw,
                    'fs_path' => '',
                    'url'     => $raw,
                    'type'    => $mimeMap[$ext] ?? 'image/x-icon',
                ];
            }
            $rel = ltrim(str_replace('\\', '/', $raw), '/');
            $fsPath = PUBLIC_PATH . '/' . $rel;
            if (!is_file($fsPath)) {
                continue;
            }
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
            return [
                'path'    => $rel,
                'fs_path' => $fsPath,
                'url'     => url('public/' . $rel) . '?v=' . filemtime($fsPath),
                'type'    => $mimeMap[$ext] ?? 'image/x-icon',
            ];
        }

        return [
            'path'    => '',
            'fs_path' => '',
            'url'     => '',
            'type'    => 'image/x-icon',
        ];
    }
}

if (!function_exists('favicon_tags')) {
    /** Gera as tags HTML <link> para o favicon no <head>. */
    function favicon_tags(?array $empresa = null): string
    {
        $info = favicon_info($empresa);
        if ($info['url'] === '') {
            return '';
        }
        $href = e($info['url']);
        $type = e($info['type']);
        return '<link rel="icon" href="' . $href . '" type="' . $type . '">' . "\n"
            . '    <link rel="shortcut icon" href="' . $href . '" type="' . $type . '">' . "\n"
            . '    <link rel="apple-touch-icon" href="' . $href . '">';
    }
}

if (!function_exists('audit')) {
    /** Registra ação na auditoria. */
    function audit(string $acao, ?string $tabela = null, $registroId = null, ?string $detalhes = null): void
    {
        try {
            \App\Core\Audit::log($acao, $tabela, $registroId, $detalhes);
        } catch (\Throwable $e) {
            // auditoria nunca deve quebrar a operação principal
        }
    }
}

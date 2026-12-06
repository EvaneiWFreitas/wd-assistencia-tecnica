<?php

namespace App\Core;

/** Sistema de licenciamento com bloqueio real no backend. */
class License
{
    /** Rotas acessíveis mesmo com licença inválida. */
    public const ALLOWED_ROUTES = ['login', 'logout', 'licenca', 'licenca/ativar', 'licenca/renovar'];

    public static function current(): ?array
    {
        static $cache = false;
        if ($cache === false) {
            $cache = Database::first('SELECT * FROM licencas ORDER BY id DESC LIMIT 1');
        }
        return $cache;
    }

    public static function isActive(): bool
    {
        // Se ainda não instalado (sem licenças), libera para permitir configuração inicial.
        $lic = self::current();
        if ($lic === null) {
            return true;
        }
        if ((int) $lic['bloqueado'] === 1) {
            return false;
        }
        if (in_array($lic['status'], ['bloqueada', 'cancelada'], true)) {
            return false;
        }
        if (!empty($lic['data_vencimento']) && $lic['data_vencimento'] < date('Y-m-d')) {
            return false;
        }
        return true;
    }

    public static function daysRemaining(): ?int
    {
        $lic = self::current();
        if ($lic === null) {
            return null;
        }
        if (empty($lic['data_vencimento'])) {
            return null; // ilimitada
        }
        $diff = strtotime($lic['data_vencimento']) - strtotime(date('Y-m-d'));
        return (int) floor($diff / 86400);
    }

    public static function isExpiringSoon(int $days = 7): bool
    {
        $remaining = self::daysRemaining();
        return $remaining !== null && $remaining >= 0 && $remaining <= $days;
    }

    public static function typeLabel(?string $tipo): string
    {
        return [
            'demo'         => 'Demonstração',
            'mensal'       => 'Mensal',
            'trimestral'   => 'Trimestral',
            'semestral'    => 'Semestral',
            'anual'        => 'Anual',
            'vitalicia'    => 'Vitalícia',
            'personalizada' => 'Personalizada',
        ][$tipo] ?? 'Personalizada';
    }

    public static function activate(string $tipo, ?string $inicio = null, ?string $vencimento = null, ?string $chave = null): int
    {
        $inicio = $inicio ?: date('Y-m-d');
        if ($tipo === 'vitalicia') {
            $vencimento = null;
        }
        if ($vencimento === null && in_array($tipo, ['mensal', 'trimestral', 'semestral', 'anual', 'demo'], true)) {
            $add = ['demo' => 7, 'mensal' => 30, 'trimestral' => 90, 'semestral' => 180, 'anual' => 365][$tipo];
            $vencimento = date('Y-m-d', strtotime($inicio . " +{$add} days"));
        }
        $status = ($vencimento !== null && $vencimento < date('Y-m-d')) ? 'expirada' : 'ativa';

        $id = Database::insert(
            'INSERT INTO licencas (tipo, data_inicio, data_vencimento, chave, status, bloqueado, criado_por, criado_em)
             VALUES (?, ?, ?, ?, ?, 0, ?, NOW())',
            [$tipo, $inicio, $vencimento, $chave, $status, Auth::id()]
        );
        Audit::log('licenca_ativar', 'licencas', $id, "Licença {$tipo} ativada até " . ($vencimento ?: 'ilimitado'));
        return $id;
    }

    public static function block(): void
    {
        $lic = self::current();
        if ($lic) {
            Database::execute("UPDATE licencas SET bloqueado = 1, status = 'bloqueada', atualizado_em = NOW() WHERE id = ?", [$lic['id']]);
            Audit::log('licenca_bloquear', 'licencas', $lic['id'], 'Licença bloqueada');
        }
    }

    public static function unblock(): void
    {
        $lic = self::current();
        if ($lic) {
            $status = (!empty($lic['data_vencimento']) && $lic['data_vencimento'] < date('Y-m-d')) ? 'expirada' : 'ativa';
            Database::execute("UPDATE licencas SET bloqueado = 0, status = ?, atualizado_em = NOW() WHERE id = ?", [$status, $lic['id']]);
            Audit::log('licenca_desbloquear', 'licencas', $lic['id'], 'Licença desbloqueada');
        }
    }

    public static function extend(int $days): void
    {
        $lic = self::current();
        if (!$lic) {
            return;
        }
        $base = (!empty($lic['data_vencimento']) && $lic['data_vencimento'] >= date('Y-m-d'))
            ? $lic['data_vencimento'] : date('Y-m-d');
        $novo = date('Y-m-d', strtotime($base . " +{$days} days"));
        Database::execute("UPDATE licencas SET data_vencimento = ?, status = 'ativa', bloqueado = 0, atualizado_em = NOW() WHERE id = ?", [$novo, $lic['id']]);
        Audit::log('licenca_renovar', 'licencas', $lic['id'], "Licença renovada +{$days} dias até {$novo}");
    }
}

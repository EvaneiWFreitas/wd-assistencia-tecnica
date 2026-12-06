<?php

namespace App\Core;

/** Registro de auditoria das operações. */
class Audit
{
    public static function log(string $acao, ?string $tabela = null, $registroId = null, ?string $detalhes = null): void
    {
        $usuarioId = $_SESSION['user_id'] ?? null;
        Database::execute(
            'INSERT INTO logs_auditoria (usuario_id, acao, tabela_afetada, registro_id, detalhes, ip, criado_em)
             VALUES (?, ?, ?, ?, ?, ?, NOW())',
            [$usuarioId, $acao, $tabela, $registroId, $detalhes, self::ip()]
        );
    }

    public static function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}

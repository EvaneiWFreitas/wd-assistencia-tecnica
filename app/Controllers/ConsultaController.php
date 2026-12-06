<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ConsultaController extends Controller
{
    public function index($codigo = null): void
    {
        $os = null;
        $erro = null;
        $codigo = $codigo ?: ($_GET['codigo'] ?? '');

        if ($codigo !== '') {
            $os = $this->buscarOs($codigo, null);
            if (!$os) $erro = 'Ordem de serviço não encontrada.';
        }

        $this->view('consulta/index', [
            'pageTitle' => 'Consulta de OS',
            'os' => $os,
            'codigo' => $codigo,
            'erro' => $erro,
            'historico' => $os ? Database::select('SELECT * FROM historico_os WHERE os_id = ? ORDER BY id DESC', [$os['id']]) : [],
        ], 'auth');
    }

    public function buscar(): void
    {
        $codigo = trim($_POST['codigo'] ?? '');
        $doc = trim($_POST['documento'] ?? '');
        $os = $this->buscarOs($codigo, $doc ?: null);

        $this->view('consulta/index', [
            'pageTitle' => 'Consulta de OS',
            'os' => $os,
            'codigo' => $codigo,
            'erro' => $os ? null : 'Nenhuma ordem de serviço encontrada com os dados informados.',
            'historico' => $os ? Database::select('SELECT * FROM historico_os WHERE os_id = ? ORDER BY id DESC', [$os['id']]) : [],
        ], 'auth');
    }

    private function buscarOs(string $codigo, ?string $documento): ?array
    {
        $codigo = trim($codigo);
        if ($codigo === '') return null;
        $sql = 'SELECT o.*, c.nome AS cliente_nome, c.cpf_cnpj, e.tipo_equipamento, e.modelo, e.marca_id, e.numero_serie, t.nome AS tecnico_nome
                FROM ordens_servico o
                JOIN clientes c ON c.id = o.cliente_id
                LEFT JOIN equipamentos e ON e.id = o.equipamento_id
                LEFT JOIN tecnicos t ON t.id = o.tecnico_id
                WHERE (o.numero = ? OR o.id = ?)';
        $params = [$codigo, (int) $codigo];
        if ($documento !== null && $documento !== '') {
            $sql .= " AND REPLACE(REPLACE(REPLACE(c.cpf_cnpj,'.',''),'-',''),'/','') = ?";
            $params[] = preg_replace('/\D+/', '', $documento);
        }
        return Database::first($sql, $params);
    }
}

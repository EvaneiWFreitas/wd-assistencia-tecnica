<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class SolicitacoesController extends Controller
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $sql = "SELECT o.id, o.numero, o.status, o.data_abertura, o.defeito_informado, o.observacoes,
                       c.nome AS cliente_nome, c.telefone, c.whatsapp, c.email,
                       e.tipo_equipamento, e.modelo,
                       m.nome AS marca_nome
                FROM ordens_servico o
                JOIN clientes c ON c.id = o.cliente_id
                LEFT JOIN equipamentos e ON e.id = o.equipamento_id
                LEFT JOIN marcas m ON m.id = e.marca_id
                WHERE (o.observacoes LIKE '%site%' OR EXISTS (
                    SELECT 1 FROM historico_os h WHERE h.os_id = o.id AND h.observacao LIKE '%site%'
                ))";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (o.numero LIKE ? OR c.nome LIKE ? OR c.telefone LIKE ? OR c.email LIKE ? OR o.defeito_informado LIKE ?)";
            $like = "%{$q}%";
            $params = array_merge($params, [$like, $like, $like, $like, $like]);
        }
        if ($status !== '') {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY o.id DESC";

        $solicitacoes = Database::select($sql, $params);

        $this->view('solicitacoes/index', [
            'pageTitle' => 'Solicitações do Site',
            'solicitacoes' => $solicitacoes,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;

        $os = Database::first('SELECT id, numero FROM ordens_servico WHERE id = ?', [$id]);
        if (!$os) {
            $this->flashError('Solicitação não encontrada.');
            $this->redirect('solicitacoes');
        }

        Database::transaction(function () use ($id) {
            foreach (Database::select("SELECT * FROM os_itens WHERE os_id = ? AND tipo = 'peca'", [$id]) as $item) {
                if (!empty($item['peca_id'])) {
                    Database::execute('UPDATE pecas SET quantidade = quantidade + ? WHERE id = ?', [$item['quantidade'], $item['peca_id']]);
                }
            }
            Database::execute('DELETE FROM garantias WHERE os_id = ?', [$id]);
            Database::execute("UPDATE contas_receber SET status = 'cancelado' WHERE os_id = ? AND status <> 'pago'", [$id]);
            Database::execute('DELETE FROM ordens_servico WHERE id = ?', [$id]);
        });

        Audit::log('excluir', 'ordens_servico', $id, 'Solicitação do site excluída: ' . ($os['numero'] ?? $id));
        $this->flashSuccess('Solicitação excluída com sucesso.');
        $this->redirect('solicitacoes');
    }
}

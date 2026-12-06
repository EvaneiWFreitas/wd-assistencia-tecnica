<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class GarantiasController extends Controller
{
    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        $q = trim($_GET['q'] ?? '');
        $sql = 'SELECT g.*, c.nome AS cliente_nome, e.tipo_equipamento, e.modelo
                FROM garantias g
                LEFT JOIN clientes c ON c.id = g.cliente_id
                LEFT JOIN equipamentos e ON e.id = g.equipamento_id
                WHERE 1=1';
        $params = [];
        if ($status !== '') { $sql .= ' AND g.status = ?'; $params[] = $status; }
        if ($q !== '') {
            $like = "%{$q}%";
            $sql .= ' AND (c.nome LIKE ? OR g.numero_os LIKE ?)';
            array_push($params, $like, $like);
        }
        $sql .= ' ORDER BY g.id DESC';
        $garantias = Database::select($sql, $params);

        $this->view('garantias/index', [
            'pageTitle' => 'Garantias',
            'garantias' => $garantias,
            'status' => $status,
            'q' => $q,
            'ativas' => (int) Database::value("SELECT COUNT(*) FROM garantias WHERE status='ativa'", [], 0),
            'vencidas' => (int) Database::value("SELECT COUNT(*) FROM garantias WHERE status='ativa' AND data_vencimento < CURDATE()", [], 0),
            'acionadas' => (int) Database::value("SELECT COUNT(*) FROM garantias WHERE status='acionada'", [], 0),
        ]);
    }

    public function changeStatus($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $novo = $_POST['status'] ?? '';
        if (!in_array($novo, ['ativa', 'acionada', 'cancelada', 'expirada'], true)) {
            $this->flashError('Status inválido.');
            $this->redirect('garantias');
        }
        $g = Database::first('SELECT * FROM garantias WHERE id = ?', [$id]);
        if (!$g) { $this->flashError('Garantia não encontrada.'); $this->redirect('garantias'); }
        Database::execute('UPDATE garantias SET status = ?, observacoes = CONCAT(COALESCE(observacoes, ""), ?) WHERE id = ?',
            [$novo, "\n[" . date('d/m/Y H:i') . "] Status alterado para {$novo}.", $id]);
        Audit::log('status_garantia', 'garantias', $id, 'Garantia ' . $novo);
        $this->flashSuccess('Garantia atualizada.');
        $this->redirect('garantias');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $g = Database::first('SELECT * FROM garantias WHERE id = ?', [$id]);
        if (!$g) {
            $this->flashError('Garantia não encontrada.');
            $this->redirect('garantias');
        }
        Database::execute('DELETE FROM garantias WHERE id = ?', [$id]);
        Audit::log('excluir', 'garantias', $id, 'Garantia excluída (OS ' . $g['numero_os'] . ')');
        $this->flashSuccess('Garantia excluída.');
        $this->redirect('garantias');
    }
}

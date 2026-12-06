<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class OrcamentosController extends Controller
{
    public function index(): void
    {
$orcamentos = Database::select(
    'SELECT 
        o.id,
        o.os_id,
        o.numero, 
        c.nome AS cliente_nome, 
        os.numero AS os_numero, 
        o.validade, 
        o.status, 
        o.valor_total
     FROM orcamentos o
     JOIN clientes c ON c.id = o.cliente_id
     LEFT JOIN ordens_servico os ON os.id = o.os_id
     ORDER BY o.id DESC'
);
        $this->view('orcamentos/index', [
            'pageTitle' => 'Orçamentos',
            'orcamentos' => $orcamentos,
        ]);
    }

    public function create(): void
    {
        $osId = (int) ($_GET['os_id'] ?? 0);
        $os = $osId ? Database::first(
            'SELECT o.*, c.nome AS cliente_nome FROM ordens_servico o JOIN clientes c ON c.id = o.cliente_id WHERE o.id = ?',
            [$osId]
        ) : null;
        $ordens = Database::select(
            "SELECT o.id, o.numero, c.nome AS cliente_nome FROM ordens_servico o JOIN clientes c ON c.id = o.cliente_id
             WHERE o.status NOT IN ('entregue','cancelada','sem_conserto') ORDER BY o.id DESC"
        );
        $this->view('orcamentos/form', [
            'pageTitle' => 'Novo Orçamento',
            'os' => $os,
            'ordens' => $ordens,
            'errors' => $this->errors(),
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $osId = (int) ($_POST['os_id'] ?? 0);
        $os = $osId ? Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$osId]) : null;
        if (!$os) {
            $this->flashError('Selecione uma ordem de serviço válida.');
            $this->redirect('orcamentos/cadastro');
        }

        $maoObra = parse_money($_POST['valor_mao_obra'] ?? $os['valor_mao_obra']);
        $desconto = parse_money($_POST['desconto'] ?? 0);
        $validade = $_POST['validade'] ?: date('Y-m-d', strtotime('+7 days'));
        $obs = trim($_POST['observacoes'] ?? '');

        $itens = Database::select('SELECT * FROM os_itens WHERE os_id = ?', [$osId]);
        $pecas = 0.0;
        foreach ($itens as $it) {
            if ($it['tipo'] === 'peca') $pecas += (float) $it['valor_total'];
        }
        $total = max(0, $maoObra + $pecas - $desconto);
        $numero = 'ORC' . str_pad((string) ((int) Database::value('SELECT COALESCE(MAX(id),0) FROM orcamentos', [], 0) + 1), 5, '0', STR_PAD_LEFT);

        $id = Database::transaction(function () use ($os, $numero, $maoObra, $pecas, $desconto, $total, $validade, $obs, $itens) {
            $id = Database::insert(
                'INSERT INTO orcamentos (numero, os_id, cliente_id, status, validade, valor_mao_obra, valor_pecas, desconto, valor_total, observacoes)
                 VALUES (?,?,?,?,?,?,?,?,?,?)',
                [$numero, $os['id'], $os['cliente_id'], 'pendente', $validade, $maoObra, $pecas, $desconto, $total, $obs]
            );
            foreach ($itens as $it) {
                Database::execute(
                    'INSERT INTO itens_orcamentos (orcamento_id, descricao, quantidade, valor_unitario, valor_total) VALUES (?,?,?,?,?)',
                    [$id, ($it['tipo'] === 'peca' ? '[Peça] ' : '[Serviço] ') . $it['descricao'], $it['quantidade'], $it['valor_unitario'], $it['valor_total']]
                );
            }
            Database::execute("UPDATE ordens_servico SET status = 'aguardando_aprovacao' WHERE id = ? AND status = 'aberta'", [$os['id']]);
            Database::execute('INSERT INTO historico_os (os_id, status_anterior, status_novo, usuario_id, observacao) VALUES (?,?,?,?,?)',
                [$os['id'], $os['status'], 'aguardando_aprovacao', $_SESSION['user_id'] ?? null, 'Orçamento ' . $numero . ' enviado']);
            return $id;
        });

        Audit::log('criar', 'orcamentos', $id, 'Orçamento gerado: ' . $numero);
        $this->flashSuccess('Orçamento ' . $numero . ' gerado.');
        $this->redirect('orcamentos/ver/' . $id);
    }

    public function show($id): void
    {
        $orcamento = Database::first(
            'SELECT o.*, c.nome AS cliente_nome, c.cpf_cnpj, c.telefone, c.endereco, c.numero, c.bairro, c.cidade, c.estado,
                    os.numero AS os_numero, os.id AS os_ref
             FROM orcamentos o
             JOIN clientes c ON c.id = o.cliente_id
             LEFT JOIN ordens_servico os ON os.id = o.os_id
             WHERE o.id = ?',
            [$id]
        );
        if (!$orcamento) {
            $this->flashError('Orçamento não encontrado.');
            $this->redirect('orcamentos');
        }
        $itens = Database::select('SELECT * FROM itens_orcamentos WHERE orcamento_id = ?', [$id]);
        $this->view('orcamentos/show', [
            'pageTitle' => 'Orçamento ' . $orcamento['numero'],
            'orcamento' => $orcamento,
            'itens' => $itens,
        ]);
    }

    public function changeStatus($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['aprovado', 'recusado', 'cancelado'], true)) {
            $this->flashError('Status inválido.');
            $this->redirect('orcamentos/ver/' . $id);
        }
        $orc = Database::first('SELECT * FROM orcamentos WHERE id = ?', [$id]);
        if (!$orc) { $this->flashError('Orçamento não encontrado.'); $this->redirect('orcamentos'); }

        $dataAprov = $status === 'aprovado' ? date('Y-m-d H:i:s') : null;
        Database::execute('UPDATE orcamentos SET status = ?, data_aprovacao = ?, atualizado_em = NOW() WHERE id = ?', [$status, $dataAprov, $id]);

        if ($orc['os_id']) {
            $novoStatus = $status === 'aprovado' ? 'orcamento_aprovado' : ($status === 'recusado' ? 'orcamento_recusado' : null);
            if ($novoStatus) {
                $os = Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$orc['os_id']]);
                Database::execute('UPDATE ordens_servico SET status = ?, atualizado_em = NOW() WHERE id = ?', [$novoStatus, $orc['os_id']]);
                Database::execute('INSERT INTO historico_os (os_id, status_anterior, status_novo, usuario_id, observacao) VALUES (?,?,?,?,?)',
                    [$orc['os_id'], $os['status'] ?? null, $novoStatus, $_SESSION['user_id'] ?? null, 'Orçamento ' . $orc['numero'] . ' ' . $status]);
            }
        }
        Audit::log('status_orcamento', 'orcamentos', $id, 'Orçamento ' . $status);
        $this->flashSuccess('Orçamento marcado como ' . $status . '.');
        $this->redirect('orcamentos/ver/' . $id);
    }

    public function print($id): void
    {
        $orcamento = Database::first(
            'SELECT o.*, c.nome AS cliente_nome, c.cpf_cnpj, c.telefone, c.endereco, c.numero, c.bairro, c.cidade, c.estado, os.numero AS os_numero
             FROM orcamentos o JOIN clientes c ON c.id = o.cliente_id
             LEFT JOIN ordens_servico os ON os.id = o.os_id WHERE o.id = ?',
            [$id]
        );
        if (!$orcamento) { $this->flashError('Orçamento não encontrado.'); $this->redirect('orcamentos'); }
        $itens = Database::select('SELECT * FROM itens_orcamentos WHERE orcamento_id = ?', [$id]);
        $this->view('orcamentos/print', [
            'pageTitle' => 'Orçamento ' . $orcamento['numero'],
            'orcamento' => $orcamento,
            'itens' => $itens,
        ], 'print');
    }
}

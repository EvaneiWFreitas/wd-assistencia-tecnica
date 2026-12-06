<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class OrdensServicoController extends Controller
{
    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        $q = trim($_GET['q'] ?? '');
        $de = $_GET['de'] ?? '';
        $ate = $_GET['ate'] ?? '';

$sql = 'SELECT 
    o.id,
    o.numero, 
    c.nome AS cliente_nome, 
    e.codigo AS equipamento_codigo, 
    o.data_abertura, 
    t.nome AS tecnico_nome, 
    o.status, 
    o.valor_total
    FROM ordens_servico o
    JOIN clientes c ON c.id = o.cliente_id
    LEFT JOIN equipamentos e ON e.id = o.equipamento_id
    LEFT JOIN tecnicos t ON t.id = o.tecnico_id
    WHERE 1=1';
        $params = [];
        if ($status !== '') { $sql .= ' AND o.status = ?'; $params[] = $status; }
        if ($q !== '') {
            $like = "%{$q}%";
            $sql .= ' AND (o.numero LIKE ? OR c.nome LIKE ? OR e.codigo LIKE ? OR e.numero_serie LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        if ($de !== '') { $sql .= ' AND DATE(o.data_abertura) >= ?'; $params[] = $de; }
        if ($ate !== '') { $sql .= ' AND DATE(o.data_abertura) <= ?'; $params[] = $ate; }
        $sql .= ' ORDER BY o.id DESC';
        $ordens = Database::select($sql, $params);

        $totais = [];
        foreach (Database::select("SELECT status, COUNT(*) q FROM ordens_servico GROUP BY status") as $r) {
            $totais[$r['status']] = (int) $r['q'];
        }

        $this->view('os/index', [
            'pageTitle' => 'Ordens de Serviço',
            'ordens' => $ordens,
            'status' => $status,
            'q' => $q,
            'de' => $de,
            'ate' => $ate,
            'totais' => $totais,
        ]);
    }

    public function create(): void
    {
        $clienteSel = (int) ($_GET['cliente_id'] ?? 0);
        $equipamentos = $clienteSel > 0
            ? Database::select('SELECT id, codigo, tipo_equipamento, modelo FROM equipamentos WHERE cliente_id = ? ORDER BY codigo', [$clienteSel])
            : [];
        $this->view('os/form', [
            'pageTitle' => 'Nova Ordem de Serviço',
            'os' => null,
            'clientes' => Database::select('SELECT id, codigo, nome FROM clientes WHERE status=1 ORDER BY nome'),
            'equipamentos' => $equipamentos,
            'tecnicos' => Database::select("SELECT id, nome FROM tecnicos WHERE situacao='ativo' ORDER BY nome"),
            'clienteSelecionado' => (int) ($_GET['cliente_id'] ?? 0),
            'equipamentoSelecionado' => (int) ($_GET['equipamento_id'] ?? 0),
            'nextNumero' => $this->nextNumero(),
            'errors' => $this->errors(),
            'old' => $this->oldData(),
        ]);
    }

    public function edit($id): void
    {
        $os = Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$id]);
        if (!$os) {
            $this->flashError('OS não encontrada.');
            $this->redirect('os');
        }
        $equipamentos = Database::select('SELECT id, codigo, tipo_equipamento, modelo FROM equipamentos WHERE cliente_id = ? ORDER BY codigo', [$os['cliente_id']]);
        $this->view('os/form', [
            'pageTitle' => 'Editar OS ' . $os['numero'],
            'os' => $os,
            'clientes' => Database::select('SELECT id, codigo, nome FROM clientes WHERE status=1 ORDER BY nome'),
            'equipamentos' => $equipamentos,
            'tecnicos' => Database::select("SELECT id, nome FROM tecnicos WHERE situacao='ativo' ORDER BY nome"),
            'clienteSelecionado' => (int) $os['cliente_id'],
            'equipamentoSelecionado' => (int) $os['equipamento_id'],
            'nextNumero' => $os['numero'],
            'errors' => $this->errors(),
            'old' => [],
        ]);
    }

    public function show($id): void
    {
        $os = $this->loadOs($id);
        if (!$os) {
            $this->flashError('OS não encontrada.');
            $this->redirect('os');
        }
        $itens = Database::select('SELECT * FROM os_itens WHERE os_id = ? ORDER BY tipo, id', [$id]);
        $historico = Database::select(
            'SELECT h.*, u.nome AS usuario_nome FROM historico_os h
             LEFT JOIN usuarios u ON u.id = h.usuario_id WHERE h.os_id = ? ORDER BY h.id DESC',
            [$id]
        );
        $pecas = Database::select('SELECT id, codigo, descricao, preco_venda, quantidade FROM pecas WHERE status=1 ORDER BY descricao');
        $servicos = Database::select('SELECT id, nome, valor_padrao FROM servicos WHERE ativo=1 ORDER BY nome');
        $garantia = Database::first('SELECT * FROM garantias WHERE os_id = ? ORDER BY id DESC LIMIT 1', [$id]);

        $this->view('os/show', [
            'pageTitle' => 'OS ' . $os['numero'],
            'os' => $os,
            'itens' => $itens,
            'historico' => $historico,
            'pecas' => $pecas,
            'servicos' => $servicos,
            'garantia' => $garantia,
            'statusList' => status_os_list(),
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);

        $data = [
            'cliente_id' => (int) ($_POST['cliente_id'] ?? 0),
            'equipamento_id' => (int) ($_POST['equipamento_id'] ?? 0) ?: null,
            'tecnico_id' => (int) ($_POST['tecnico_id'] ?? 0) ?: null,
            'defeito_informado' => trim($_POST['defeito_informado'] ?? ''),
            'defeito_constatado' => trim($_POST['defeito_constatado'] ?? ''),
            'diagnostico' => trim($_POST['diagnostico'] ?? ''),
            'procedimento_reparo' => trim($_POST['procedimento_reparo'] ?? ''),
            'prioridade' => in_array($_POST['prioridade'] ?? '', ['baixa', 'normal', 'alta', 'urgente'], true) ? $_POST['prioridade'] : 'normal',
            'prazo_estimado' => $_POST['prazo_estimado'] ?: null,
            'status' => array_key_exists($_POST['status'] ?? '', status_os_list()) ? $_POST['status'] : 'aberta',
            'valor_mao_obra' => parse_money($_POST['valor_mao_obra'] ?? 0),
            'desconto' => parse_money($_POST['desconto'] ?? 0),
            'forma_pagamento' => trim($_POST['forma_pagamento'] ?? ''),
            'garantia_dias' => (int) ($_POST['garantia_dias'] ?? 90),
            'acessorios_recebidos' => trim($_POST['acessorios_recebidos'] ?? ''),
            'condicoes_entrada' => trim($_POST['condicoes_entrada'] ?? ''),
            'observacoes' => trim($_POST['observacoes'] ?? ''),
        ];

        $errors = [];
        if (!$data['cliente_id']) $errors[] = 'Selecione o cliente.';
        if (!$data['equipamento_id']) $errors[] = 'Selecione o equipamento.';
        if ($data['defeito_informado'] === '') $errors[] = 'Informe o defeito relatado pelo cliente.';
        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'os/editar/' . $id : 'os/cadastro?cliente_id=' . $data['cliente_id']);
        }

        if ($id) {
            $old = Database::first('SELECT status FROM ordens_servico WHERE id = ?', [$id]);
            $data['valor_pecas'] = (float) Database::value('SELECT COALESCE(SUM(valor_total),0) FROM os_itens WHERE os_id = ? AND tipo = ?', [$id, 'peca'], 0);
            $data['valor_total'] = max(0, $data['valor_mao_obra'] + $data['valor_pecas'] - $data['desconto']);
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $params = array_values($data);
            $params[] = $id;
            Database::execute("UPDATE ordens_servico SET {$sets}, atualizado_em = NOW() WHERE id = ?", $params);

            if ($old && $old['status'] !== $data['status']) {
                $this->registrarHistorico($id, $old['status'], $data['status'], 'Status alterado na edição');
                $this->posMudancaStatus($id, $data['status'], (float) $data['valor_total'], $data['garantia_dias']);
            } elseif ($data['status'] === 'entregue') {
                $this->posMudancaStatus($id, 'entregue', (float) $data['valor_total'], $data['garantia_dias'], false);
            }
            Audit::log('editar', 'ordens_servico', $id, 'OS atualizada');
        } else {
            $numero = $this->nextNumero();
            $data['valor_pecas'] = 0;
            $data['valor_total'] = max(0, $data['valor_mao_obra'] - $data['desconto']);
            $data['numero'] = $numero;
            $data['criado_por'] = $_SESSION['user_id'] ?? null;
            $cols = array_keys($data);
            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $id = Database::insert('INSERT INTO ordens_servico (' . implode(', ', $cols) . ', data_abertura) VALUES (' . $placeholders . ', NOW())', array_values($data));
            $this->registrarHistorico($id, null, $data['status'], 'OS aberta');
            $this->incrementarNumero();
            Audit::log('criar', 'ordens_servico', $id, 'OS criada: ' . $numero);
            if ($data['status'] === 'entregue') {
                $this->posMudancaStatus($id, 'entregue', (float) $data['valor_total'], $data['garantia_dias']);
            }
        }

        $this->flashSuccess('Ordem de serviço salva com sucesso.');
        $this->redirect('os/ver/' . $id);
    }

    public function changeStatus($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $novo = $_POST['status'] ?? '';
        if (!array_key_exists($novo, status_os_list())) {
            $this->flashError('Status inválido.');
            $this->redirect('os/ver/' . $id);
        }
        $os = Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$id]);
        if (!$os) {
            $this->flashError('OS não encontrada.');
            $this->redirect('os');
        }
        Database::execute('UPDATE ordens_servico SET status = ?, atualizado_em = NOW() WHERE id = ?', [$novo, $id]);
        $this->registrarHistorico($id, $os['status'], $novo, trim($_POST['observacao'] ?? ''));
        $this->posMudancaStatus($id, $novo, (float) $os['valor_total'], (int) $os['garantia_dias']);
        Audit::log('status_os', 'ordens_servico', $id, "Status de {$os['status']} para {$novo}");
        $this->flashSuccess('Status atualizado para ' . status_os_info($novo)['label'] . '.');
        $this->redirect('os/ver/' . $id);
    }

    public function addPeca($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $os = Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$id]);
        if (!$os) { $this->flashError('OS não encontrada.'); $this->redirect('os'); }

        $pecaId = (int) ($_POST['peca_id'] ?? 0);
        $qtd = max(0.01, (float) str_replace(',', '.', $_POST['quantidade'] ?? '1'));
        $peca = Database::first('SELECT * FROM pecas WHERE id = ?', [$pecaId]);
        if (!$peca) { $this->flashError('Peça inválida.'); $this->redirect('os/ver/' . $id); }
        if ((float) $peca['quantidade'] < $qtd) {
            $this->flashError('Estoque insuficiente. Saldo: ' . number_br($peca['quantidade']));
            $this->redirect('os/ver/' . $id);
        }

        $valorUnit = parse_money($_POST['valor_unitario'] ?? $peca['preco_venda']);
        Database::transaction(function () use ($id, $peca, $qtd, $valorUnit) {
            Database::execute('INSERT INTO os_itens (os_id, tipo, peca_id, descricao, quantidade, valor_unitario, valor_total) VALUES (?,?,?,?,?,?,?)',
                [$id, 'peca', $peca['id'], $peca['descricao'], $qtd, $valorUnit, $qtd * $valorUnit]);
            Database::execute('UPDATE pecas SET quantidade = quantidade - ? WHERE id = ?', [$qtd, $peca['id']]);
            Database::execute('INSERT INTO estoque_movimentacoes (peca_id, tipo, quantidade, valor_unitario, motivo, os_id, usuario_id) VALUES (?,?,?,?,?,?,?)',
                [$peca['id'], 'saida', $qtd, $valorUnit, 'Uso em OS ' . $id, $id, $_SESSION['user_id'] ?? null]);
        });
        $this->recalcularTotais($id);
        Audit::log('os_add_peca', 'ordens_servico', $id, 'Peça adicionada: ' . $peca['descricao']);
        $this->flashSuccess('Peça adicionada e baixa no estoque realizada.');
        $this->redirect('os/ver/' . $id);
    }

    public function addServico($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $os = Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$id]);
        if (!$os) { $this->flashError('OS não encontrada.'); $this->redirect('os'); }

        $servicoId = (int) ($_POST['servico_id'] ?? 0) ?: null;
        $descricao = trim($_POST['descricao'] ?? '');
        $qtd = max(0.01, (float) str_replace(',', '.', $_POST['quantidade'] ?? '1'));
        $valorUnit = parse_money($_POST['valor_unitario'] ?? 0);

        if ($servicoId) {
            $servico = Database::first('SELECT * FROM servicos WHERE id = ?', [$servicoId]);
            if ($servico) {
                $descricao = $descricao ?: $servico['nome'];
                if ($valorUnit <= 0) $valorUnit = (float) $servico['valor_padrao'];
            }
        }
        if ($descricao === '') { $this->flashError('Informe a descrição do serviço.'); $this->redirect('os/ver/' . $id); }

        Database::execute('INSERT INTO os_itens (os_id, tipo, servico_id, descricao, quantidade, valor_unitario, valor_total) VALUES (?,?,?,?,?,?,?)',
            [$id, 'servico', $servicoId, $descricao, $qtd, $valorUnit, $qtd * $valorUnit]);
        $this->recalcularTotais($id);
        Audit::log('os_add_servico', 'ordens_servico', $id, 'Serviço adicionado: ' . $descricao);
        $this->flashSuccess('Serviço adicionado.');
        $this->redirect('os/ver/' . $id);
    }

    public function removeItem($id): void
    {
        $this->verifyCsrf();
        $item = Database::first('SELECT * FROM os_itens WHERE id = ?', [$id]);
        if (!$item) { $this->flashError('Item não encontrado.'); $this->redirect('os'); }
        Database::transaction(function () use ($item) {
            if ($item['tipo'] === 'peca' && $item['peca_id']) {
                Database::execute('UPDATE pecas SET quantidade = quantidade + ? WHERE id = ?', [$item['quantidade'], $item['peca_id']]);
                Database::execute('INSERT INTO estoque_movimentacoes (peca_id, tipo, quantidade, valor_unitario, motivo, os_id, usuario_id) VALUES (?,?,?,?,?,?,?)',
                    [$item['peca_id'], 'devolucao', $item['quantidade'], $item['valor_unitario'], 'Estorno de item da OS ' . $item['os_id'], $item['os_id'], $_SESSION['user_id'] ?? null]);
            }
            Database::execute('DELETE FROM os_itens WHERE id = ?', [$item['id']]);
        });
        $this->recalcularTotais($item['os_id']);
        Audit::log('os_remove_item', 'ordens_servico', $item['os_id'], 'Item removido');
        $this->flashSuccess('Item removido.');
        $this->redirect('os/ver/' . $item['os_id']);
    }

    public function print($id): void
    {
        $os = $this->loadOs($id);
        if (!$os) { $this->flashError('OS não encontrada.'); $this->redirect('os'); }
        $itens = Database::select('SELECT * FROM os_itens WHERE os_id = ? ORDER BY tipo, id', [$id]);
        $this->view('os/print', [
            'pageTitle' => 'OS ' . $os['numero'],
            'os' => $os,
            'itens' => $itens,
            'compact' => ($_GET['formato'] ?? '') === 'termica',
        ], 'print');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        Database::transaction(function () use ($id) {
            foreach (Database::select("SELECT * FROM os_itens WHERE os_id = ? AND tipo = 'peca'", [$id]) as $item) {
                if ($item['peca_id']) {
                    Database::execute('UPDATE pecas SET quantidade = quantidade + ? WHERE id = ?', [$item['quantidade'], $item['peca_id']]);
                }
            }
            Database::execute('DELETE FROM ordens_servico WHERE id = ?', [$id]);
        });
        Audit::log('excluir', 'ordens_servico', $id, 'OS excluída');
        $this->flashSuccess('Ordem de serviço excluída.');
        $this->redirect('os');
    }

    // ------------------------------------------------------------------
    private function loadOs($id): ?array
    {
        return Database::first(
            'SELECT o.*, c.nome AS cliente_nome, c.cpf_cnpj, c.telefone, c.whatsapp, c.email AS cliente_email,
                    c.endereco, c.numero, c.bairro, c.cidade, c.estado, c.cep,
                    e.codigo AS equip_codigo, e.tipo_equipamento, e.marca_id, e.modelo, e.numero_serie, e.polegadas,
                    e.fabricante, e.acessorios_recebidos AS equip_acessorios,
                    m.nome AS marca_nome, t.nome AS tecnico_nome
             FROM ordens_servico o
             JOIN clientes c ON c.id = o.cliente_id
             LEFT JOIN equipamentos e ON e.id = o.equipamento_id
             LEFT JOIN marcas m ON m.id = e.marca_id
             LEFT JOIN tecnicos t ON t.id = o.tecnico_id
             WHERE o.id = ?',
            [$id]
        );
    }

    private function recalcularTotais($osId): void
    {
        $pecas = (float) Database::value('SELECT COALESCE(SUM(valor_total),0) FROM os_itens WHERE os_id = ? AND tipo = ?', [$osId, 'peca'], 0);
        $os = Database::first('SELECT valor_mao_obra, desconto FROM ordens_servico WHERE id = ?', [$osId]);
        if (!$os) return;
        $total = max(0, (float) $os['valor_mao_obra'] + $pecas - (float) $os['desconto']);
        Database::execute('UPDATE ordens_servico SET valor_pecas = ?, valor_total = ?, atualizado_em = NOW() WHERE id = ?', [$pecas, $total, $osId]);
    }

    private function registrarHistorico($osId, $anterior, $novo, $obs = ''): void
    {
        Database::execute('INSERT INTO historico_os (os_id, status_anterior, status_novo, usuario_id, observacao) VALUES (?,?,?,?,?)',
            [$osId, $anterior, $novo, $_SESSION['user_id'] ?? null, $obs]);
    }

    private function posMudancaStatus($osId, $status, $valorTotal, $garantiaDias, $setDatas = true): void
    {
        if (in_array($status, ['entregue'], true)) {
            if ($setDatas) {
                Database::execute("UPDATE ordens_servico SET data_conclusao = COALESCE(data_conclusao, NOW()), data_entrega = COALESCE(data_entrega, NOW()) WHERE id = ?", [$osId]);
            }
            $os = Database::first('SELECT * FROM ordens_servico WHERE id = ?', [$osId]);
            $this->criarGarantia($os, $garantiaDias ?: 90);
            $this->criarContaReceber($os, $valorTotal);
        }
        if ($status === 'cancelada' || $status === 'sem_conserto') {
            Database::execute('UPDATE garantias SET status = ? WHERE os_id = ?', ['cancelada', $osId]);
        }
    }

    private function criarGarantia(array $os, int $dias): void
    {
        $existe = Database::first('SELECT id FROM garantias WHERE os_id = ?', [$os['id']]);
        if ($existe) return;
        $dataEntrega = date('Y-m-d');
        $venc = date('Y-m-d', strtotime("+{$dias} days"));
        Database::execute(
            'INSERT INTO garantias (os_id, cliente_id, equipamento_id, numero_os, servico_executado, data_entrega, prazo_dias, data_vencimento, status)
             VALUES (?,?,?,?,?,?,?,?,?)',
            [$os['id'], $os['cliente_id'], $os['equipamento_id'], $os['numero'], $os['procedimento_reparo'] ?: $os['defeito_informado'], $dataEntrega, $dias, $venc, 'ativa']
        );
    }

    private function criarContaReceber(array $os, float $valor): void
    {
        if ($valor <= 0) return;
        $existe = Database::first("SELECT id FROM contas_receber WHERE os_id = ? AND status <> 'cancelado'", [$os['id']]);
        if ($existe) return;
        Database::execute(
            'INSERT INTO contas_receber (os_id, cliente_id, descricao, valor, data_vencimento, status, forma_pagamento)
             VALUES (?,?,?,?,?,?,?)',
            [$os['id'], $os['cliente_id'], 'OS ' . $os['numero'], $valor, date('Y-m-d'), 'pendente', $os['forma_pagamento'] ?? null]
        );
    }

    private function nextNumero(): string
    {
        $prefixo = setting('os_prefixo', 'OS');
        $seq = (int) setting('os_proximo_numero', 1);
        return $prefixo . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }

    private function incrementarNumero(): void
    {
        $seq = (int) setting('os_proximo_numero', 1);
        Database::execute('UPDATE configuracoes SET valor = ? WHERE chave = ?', [(string) ($seq + 1), 'os_proximo_numero']);
    }
}

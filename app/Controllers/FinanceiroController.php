<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class FinanceiroController extends Controller
{
    public function index(): void
    {
        $inicioMes = date('Y-m-01');
        $fimMes = date('Y-m-t');

        $aReceber = (float) Database::value("SELECT COALESCE(SUM(valor - valor_pago),0) FROM contas_receber WHERE status IN ('pendente','vencido','parcial')", [], 0);
        $aPagar = (float) Database::value("SELECT COALESCE(SUM(valor - valor_pago),0) FROM contas_pagar WHERE status IN ('pendente','vencido','parcial')", [], 0);
        $recebidoMes = (float) Database::value("SELECT COALESCE(SUM(valor_pago),0) FROM contas_receber WHERE data_pagamento BETWEEN ? AND ?", [$inicioMes, $fimMes], 0);
        $pagoMes = (float) Database::value("SELECT COALESCE(SUM(valor_pago),0) FROM contas_pagar WHERE data_pagamento BETWEEN ? AND ?", [$inicioMes, $fimMes], 0);

        $vencidasReceber = (int) Database::value("SELECT COUNT(*) FROM contas_receber WHERE status IN ('pendente','parcial') AND data_vencimento < CURDATE()", [], 0);
        $vencidasPagar = (int) Database::value("SELECT COUNT(*) FROM contas_pagar WHERE status IN ('pendente','parcial') AND data_vencimento < CURDATE()", [], 0);

        $meses = [];
        for ($i = 5; $i >= 0; $i--) {
            $mes = date('Y-m', strtotime("-{$i} months"));
            $meses[] = [
                'label' => date('m/Y', strtotime($mes . '-01')),
                'receber' => (float) Database::value("SELECT COALESCE(SUM(valor_pago),0) FROM contas_receber WHERE DATE_FORMAT(data_pagamento,'%Y-%m') = ?", [$mes], 0),
                'pagar' => (float) Database::value("SELECT COALESCE(SUM(valor_pago),0) FROM contas_pagar WHERE DATE_FORMAT(data_pagamento,'%Y-%m') = ?", [$mes], 0),
            ];
        }

        $this->view('financeiro/index', [
            'pageTitle' => 'Financeiro',
            'aReceber' => $aReceber,
            'aPagar' => $aPagar,
            'recebidoMes' => $recebidoMes,
            'pagoMes' => $pagoMes,
            'saldoMes' => $recebidoMes - $pagoMes,
            'vencidasReceber' => $vencidasReceber,
            'vencidasPagar' => $vencidasPagar,
            'meses' => $meses,
            'ultimasReceber' => Database::select("SELECT cr.*, c.nome AS cliente_nome FROM contas_receber cr LEFT JOIN clientes c ON c.id = cr.cliente_id ORDER BY cr.id DESC LIMIT 8"),
            'ultimasPagar' => Database::select("SELECT cp.*, f.nome AS fornecedor_nome FROM contas_pagar cp LEFT JOIN fornecedores f ON f.id = cp.fornecedor_id ORDER BY cp.id DESC LIMIT 8"),
        ]);
    }

    public function contasReceber(): void
    {
        $status = $_GET['status'] ?? '';
        $sql = "SELECT cr.*, c.nome AS cliente_nome, o.numero AS os_numero FROM contas_receber cr
                LEFT JOIN clientes c ON c.id = cr.cliente_id
                LEFT JOIN ordens_servico o ON o.id = cr.os_id WHERE 1=1";
        $params = [];
        if ($status !== '') { $sql .= ' AND cr.status = ?'; $params[] = $status; }
        $sql .= ' ORDER BY cr.data_vencimento, cr.id DESC';
        $this->view('financeiro/contas-receber', [
            'pageTitle' => 'Contas a Receber',
            'contas' => Database::select($sql, $params),
            'status' => $status,
            'clientes' => Database::select('SELECT id, nome FROM clientes WHERE status=1 ORDER BY nome'),
            'totalPendente' => (float) Database::value("SELECT COALESCE(SUM(valor-valor_pago),0) FROM contas_receber WHERE status IN ('pendente','parcial','vencido')", [], 0),
        ]);
    }

    public function contasPagar(): void
    {
        $status = $_GET['status'] ?? '';
        $sql = "SELECT cp.*, f.nome AS fornecedor_nome FROM contas_pagar cp
                LEFT JOIN fornecedores f ON f.id = cp.fornecedor_id WHERE 1=1";
        $params = [];
        if ($status !== '') { $sql .= ' AND cp.status = ?'; $params[] = $status; }
        $sql .= ' ORDER BY cp.data_vencimento, cp.id DESC';
        $this->view('financeiro/contas-pagar', [
            'pageTitle' => 'Contas a Pagar',
            'contas' => Database::select($sql, $params),
            'status' => $status,
            'fornecedores' => Database::select('SELECT id, nome FROM fornecedores WHERE status=1 ORDER BY nome'),
            'totalPendente' => (float) Database::value("SELECT COALESCE(SUM(valor-valor_pago),0) FROM contas_pagar WHERE status IN ('pendente','parcial','vencido')", [], 0),
        ]);
    }

    public function salvarContaReceber(): void
    {
        $this->verifyCsrf();
        $valor = parse_money($_POST['valor'] ?? 0);
        $descricao = trim($_POST['descricao'] ?? '');
        if ($descricao === '' || $valor <= 0) {
            $this->flashError('Informe descrição e valor válido.');
            $this->redirect('financeiro/contas-receber');
        }
        $id = Database::insert(
            'INSERT INTO contas_receber (os_id, cliente_id, descricao, valor, data_vencimento, status, forma_pagamento, observacoes)
             VALUES (?,?,?,?,?,?,?,?)',
            [(int) ($_POST['os_id'] ?? 0) ?: null, (int) ($_POST['cliente_id'] ?? 0) ?: null, $descricao, $valor,
             $_POST['data_vencimento'] ?: date('Y-m-d'), 'pendente', trim($_POST['forma_pagamento'] ?? ''), trim($_POST['observacoes'] ?? '')]
        );
        Audit::log('criar', 'contas_receber', $id, 'Conta a receber: ' . $descricao);
        $this->flashSuccess('Conta a receber registrada.');
        $this->redirect('financeiro/contas-receber');
    }

    public function salvarContaPagar(): void
    {
        $this->verifyCsrf();
        $valor = parse_money($_POST['valor'] ?? 0);
        $descricao = trim($_POST['descricao'] ?? '');
        if ($descricao === '' || $valor <= 0) {
            $this->flashError('Informe descrição e valor válido.');
            $this->redirect('financeiro/contas-pagar');
        }
        $id = Database::insert(
            'INSERT INTO contas_pagar (fornecedor_id, descricao, categoria, valor, data_vencimento, status, observacoes)
             VALUES (?,?,?,?,?,?,?)',
            [(int) ($_POST['fornecedor_id'] ?? 0) ?: null, $descricao, trim($_POST['categoria'] ?? ''), $valor,
             $_POST['data_vencimento'] ?: date('Y-m-d'), 'pendente', trim($_POST['observacoes'] ?? '')]
        );
        Audit::log('criar', 'contas_pagar', $id, 'Conta a pagar: ' . $descricao);
        $this->flashSuccess('Conta a pagar registrada.');
        $this->redirect('financeiro/contas-pagar');
    }

    public function baixarReceber($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $conta = Database::first('SELECT * FROM contas_receber WHERE id = ?', [$id]);
        if (!$conta) { $this->flashError('Conta não encontrada.'); $this->redirect('financeiro/contas-receber'); }
        $pago = parse_money($_POST['valor_pago'] ?? ($conta['valor'] - $conta['valor_pago']));
        if ($pago <= 0) { $this->flashError('Valor inválido.'); $this->redirect('financeiro/contas-receber'); }
        $totalPago = (float) $conta['valor_pago'] + $pago;
        $status = $totalPago >= (float) $conta['valor'] ? 'pago' : 'parcial';
        $dataPag = $_POST['data_pagamento'] ?: date('Y-m-d');

        Database::transaction(function () use ($conta, $totalPago, $status, $dataPag, $pago) {
            Database::execute('UPDATE contas_receber SET valor_pago = ?, status = ?, data_pagamento = ? WHERE id = ?', [$totalPago, $status, $dataPag, $conta['id']]);
            Database::execute('INSERT INTO pagamentos (os_id, conta_receber_id, valor, forma_pagamento, data_pagamento, usuario_id) VALUES (?,?,?,?,?,?)',
                [$conta['os_id'], $conta['id'], $pago, $conta['forma_pagamento'], $dataPag, $_SESSION['user_id'] ?? null]);
            $caixa = Database::first("SELECT id FROM caixa WHERE status='aberto' ORDER BY id DESC LIMIT 1");
            if ($caixa) {
                Database::execute('INSERT INTO caixa_movimentacoes (caixa_id, tipo, valor, descricao, usuario_id) VALUES (?,?,?,?,?)',
                    [$caixa['id'], 'entrada', $pago, 'Recebimento: ' . $conta['descricao'], $_SESSION['user_id'] ?? null]);
            }
        });
        Audit::log('baixar', 'contas_receber', $id, 'Recebimento: ' . $pago);
        $this->flashSuccess('Recebimento registrado.');
        $this->redirect('financeiro/contas-receber');
    }

    public function baixarPagar($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $conta = Database::first('SELECT * FROM contas_pagar WHERE id = ?', [$id]);
        if (!$conta) { $this->flashError('Conta não encontrada.'); $this->redirect('financeiro/contas-pagar'); }
        $pago = parse_money($_POST['valor_pago'] ?? ($conta['valor'] - $conta['valor_pago']));
        if ($pago <= 0) { $this->flashError('Valor inválido.'); $this->redirect('financeiro/contas-pagar'); }
        $totalPago = (float) $conta['valor_pago'] + $pago;
        $status = $totalPago >= (float) $conta['valor'] ? 'pago' : 'parcial';
        $dataPag = $_POST['data_pagamento'] ?: date('Y-m-d');

        Database::transaction(function () use ($conta, $totalPago, $status, $dataPag, $pago) {
            Database::execute('UPDATE contas_pagar SET valor_pago = ?, status = ?, data_pagamento = ? WHERE id = ?', [$totalPago, $status, $dataPag, $conta['id']]);
            Database::execute('INSERT INTO pagamentos (conta_pagar_id, valor, data_pagamento, usuario_id) VALUES (?,?,?,?)',
                [$conta['id'], $pago, $dataPag, $_SESSION['user_id'] ?? null]);
            $caixa = Database::first("SELECT id FROM caixa WHERE status='aberto' ORDER BY id DESC LIMIT 1");
            if ($caixa) {
                Database::execute('INSERT INTO caixa_movimentacoes (caixa_id, tipo, valor, descricao, usuario_id) VALUES (?,?,?,?,?)',
                    [$caixa['id'], 'saida', $pago, 'Pagamento: ' . $conta['descricao'], $_SESSION['user_id'] ?? null]);
            }
        });
        Audit::log('baixar', 'contas_pagar', $id, 'Pagamento: ' . $pago);
        $this->flashSuccess('Pagamento registrado.');
        $this->redirect('financeiro/contas-pagar');
    }

    public function caixa(): void
    {
        $aberto = Database::first("SELECT * FROM caixa WHERE status='aberto' ORDER BY id DESC LIMIT 1");
        $movs = $aberto ? Database::select('SELECT * FROM caixa_movimentacoes WHERE caixa_id = ? ORDER BY id DESC', [$aberto['id']]) : [];
        $entradas = 0.0; $saidas = 0.0;
        foreach ($movs as $m) {
            if ($m['tipo'] === 'entrada') $entradas += (float) $m['valor'];
            elseif ($m['tipo'] === 'saida') $saidas += (float) $m['valor'];
        }
        $historico = Database::select(
            'SELECT c.*, ua.nome AS usuario_abriu, uf.nome AS usuario_fechou FROM caixa c
             LEFT JOIN usuarios ua ON ua.id = c.usuario_abertura
             LEFT JOIN usuarios uf ON uf.id = c.usuario_fechamento
             WHERE c.status = "fechado" ORDER BY c.id DESC LIMIT 20'
        );
        $this->view('financeiro/caixa', [
            'pageTitle' => 'Caixa',
            'caixa' => $aberto,
            'movs' => $movs,
            'entradas' => $entradas,
            'saidas' => $saidas,
            'saldo' => $aberto ? (float) $aberto['valor_abertura'] + $entradas - $saidas : 0,
            'historico' => $historico,
        ]);
    }

    public function abrirCaixa(): void
    {
        $this->verifyCsrf();
        $aberto = Database::first("SELECT id FROM caixa WHERE status='aberto' LIMIT 1");
        if ($aberto) {
            $this->flashWarning('Já existe um caixa aberto.');
            $this->redirect('financeiro/caixa');
        }
        $id = Database::insert('INSERT INTO caixa (usuario_abertura, valor_abertura, status, observacoes) VALUES (?,?,?,?)',
            [$_SESSION['user_id'] ?? null, parse_money($_POST['valor_abertura'] ?? 0), 'aberto', trim($_POST['observacoes'] ?? '')]);
        Audit::log('abrir_caixa', 'caixa', $id, 'Caixa aberto');
        $this->flashSuccess('Caixa aberto.');
        $this->redirect('financeiro/caixa');
    }

    public function movimentarCaixa(): void
    {
        $this->verifyCsrf();
        $caixa = Database::first("SELECT * FROM caixa WHERE status='aberto' ORDER BY id DESC LIMIT 1");
        if (!$caixa) { $this->flashError('Nenhum caixa aberto.'); $this->redirect('financeiro/caixa'); }
        $tipo = ($_POST['tipo'] ?? '') === 'saida' ? 'saida' : 'entrada';
        $valor = parse_money($_POST['valor'] ?? 0);
        if ($valor <= 0) { $this->flashError('Valor inválido.'); $this->redirect('financeiro/caixa'); }
        Database::execute('INSERT INTO caixa_movimentacoes (caixa_id, tipo, valor, descricao, usuario_id) VALUES (?,?,?,?,?)',
            [$caixa['id'], $tipo, $valor, trim($_POST['descricao'] ?? ''), $_SESSION['user_id'] ?? null]);
        Audit::log('movimentar_caixa', 'caixa', $caixa['id'], "{$tipo}: {$valor}");
        $this->flashSuccess('Movimentação registrada.');
        $this->redirect('financeiro/caixa');
    }

    public function fecharCaixa(): void
    {
        $this->verifyCsrf();
        $caixa = Database::first("SELECT * FROM caixa WHERE status='aberto' ORDER BY id DESC LIMIT 1");
        if (!$caixa) { $this->flashError('Nenhum caixa aberto.'); $this->redirect('financeiro/caixa'); }
        $entradas = (float) Database::value("SELECT COALESCE(SUM(valor),0) FROM caixa_movimentacoes WHERE caixa_id = ? AND tipo='entrada'", [$caixa['id']], 0);
        $saidas = (float) Database::value("SELECT COALESCE(SUM(valor),0) FROM caixa_movimentacoes WHERE caixa_id = ? AND tipo='saida'", [$caixa['id']], 0);
        $saldo = (float) $caixa['valor_abertura'] + $entradas - $saidas;
        Database::execute('UPDATE caixa SET status = ?, data_fechamento = NOW(), usuario_fechamento = ?, valor_fechamento = ?, saldo_sistema = ?, observacoes = CONCAT(COALESCE(observacoes,""), ?) WHERE id = ?',
            ['fechado', $_SESSION['user_id'] ?? null, parse_money($_POST['valor_fechamento'] ?? $saldo), $saldo, "\n" . trim($_POST['observacoes'] ?? ''), $caixa['id']]);
        Audit::log('fechar_caixa', 'caixa', $caixa['id'], 'Caixa fechado. Saldo: ' . $saldo);
        $this->flashSuccess('Caixa fechado. Saldo do sistema: ' . money($saldo));
        $this->redirect('financeiro/caixa');
    }
}

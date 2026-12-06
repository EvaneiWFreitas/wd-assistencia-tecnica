<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class PecasController extends Controller
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $cat = (int) ($_GET['categoria'] ?? 0);
        $filtro = $_GET['filtro'] ?? '';

        $sql = 'SELECT p.*, m.nome AS marca_nome, f.nome AS fornecedor_nome, c.nome AS categoria_nome
                FROM pecas p
                LEFT JOIN marcas m ON m.id = p.marca_id
                LEFT JOIN fornecedores f ON f.id = p.fornecedor_id
                LEFT JOIN categorias_pecas c ON c.id = p.categoria_id
                WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $like = "%{$q}%";
            $sql .= ' AND (p.descricao LIKE ? OR p.codigo LIKE ?)';
            array_push($params, $like, $like);
        }
        if ($cat > 0) { $sql .= ' AND p.categoria_id = ?'; $params[] = $cat; }
        if ($filtro === 'baixo') { $sql .= ' AND p.quantidade <= p.estoque_minimo'; }
        if ($filtro === 'zerado') { $sql .= ' AND p.quantidade <= 0'; }
        $sql .= ' ORDER BY p.descricao';
        $pecas = Database::select($sql, $params);

        $this->view('pecas/index', [
            'pageTitle' => 'Peças e Estoque',
            'pecas' => $pecas,
            'q' => $q,
            'cat' => $cat,
            'filtro' => $filtro,
            'categorias' => Database::select('SELECT * FROM categorias_pecas ORDER BY nome'),
            'totalItens' => (int) Database::value('SELECT COUNT(*) FROM pecas WHERE status=1', [], 0),
            'totalBaixo' => (int) Database::value('SELECT COUNT(*) FROM pecas WHERE quantidade <= estoque_minimo', [], 0),
            'valorEstoque' => (float) Database::value('SELECT COALESCE(SUM(quantidade * custo_aquisicao),0) FROM pecas', [], 0),
        ]);
    }

    public function create(): void
    {
        $this->view('pecas/form', [
            'pageTitle' => 'Nova Peça',
            'peca' => null,
            'nextCodigo' => $this->nextCodigo(),
            'marcas' => Database::select('SELECT id, nome FROM marcas ORDER BY nome'),
            'fornecedores' => Database::select('SELECT id, nome FROM fornecedores WHERE status=1 ORDER BY nome'),
            'categorias' => Database::select('SELECT * FROM categorias_pecas ORDER BY nome'),
            'errors' => $this->errors(),
        ]);
    }

    public function edit($id): void
    {
        $peca = Database::first('SELECT * FROM pecas WHERE id = ?', [$id]);
        if (!$peca) { $this->flashError('Peça não encontrada.'); $this->redirect('pecas'); }
        $this->view('pecas/form', [
            'pageTitle' => 'Editar Peça',
            'peca' => $peca,
            'nextCodigo' => $peca['codigo'],
            'marcas' => Database::select('SELECT id, nome FROM marcas ORDER BY nome'),
            'fornecedores' => Database::select('SELECT id, nome FROM fornecedores WHERE status=1 ORDER BY nome'),
            'categorias' => Database::select('SELECT * FROM categorias_pecas ORDER BY nome'),
            'errors' => $this->errors(),
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $marcaId = (int) ($_POST['marca_id'] ?? 0) ?: null;
        $marcaNome = trim($_POST['marca_nome'] ?? '');
        if (!$marcaId && $marcaNome !== '') {
            $exist = Database::first('SELECT id FROM marcas WHERE nome = ?', [$marcaNome]);
            $marcaId = $exist ? (int) $exist['id'] : Database::insert('INSERT INTO marcas (nome) VALUES (?)', [$marcaNome]);
        }

        $data = [
            'descricao' => trim($_POST['descricao'] ?? ''),
            'marca_id' => $marcaId,
            'fornecedor_id' => (int) ($_POST['fornecedor_id'] ?? 0) ?: null,
            'categoria_id' => (int) ($_POST['categoria_id'] ?? 0) ?: null,
            'estoque_minimo' => parse_money($_POST['estoque_minimo'] ?? 0),
            'custo_aquisicao' => parse_money($_POST['custo_aquisicao'] ?? 0),
            'preco_venda' => parse_money($_POST['preco_venda'] ?? 0),
            'localizacao' => trim($_POST['localizacao'] ?? ''),
        ];
        $data['quantidade'] = $id ? (float) Database::value('SELECT quantidade FROM pecas WHERE id = ?', [$id], 0) : parse_money($_POST['quantidade'] ?? 0);
        $codigo = trim($_POST['codigo'] ?? '');

        $errors = [];
        if ($data['descricao'] === '') $errors[] = 'Informe a descrição da peça.';
        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'pecas/editar/' . $id : 'pecas/cadastro');
        }

        if ($id) {
            $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
            $params = array_values($data);
            $params[] = $id;
            Database::execute("UPDATE pecas SET {$sets}, atualizado_em = NOW() WHERE id = ?", $params);
            Audit::log('editar', 'pecas', $id, 'Peça atualizada: ' . $data['descricao']);
            $this->flashSuccess('Peça atualizada.');
        } else {
            $codigo = $codigo ?: $this->nextCodigo();
            $cols = array_merge(['codigo', 'status'], array_keys($data));
            $values = array_merge([$codigo, 1], array_values($data));
            $newId = Database::insert('INSERT INTO pecas (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', $values);
            $qtd = (float) $data['quantidade'];
            if ($qtd > 0) {
                Database::execute('INSERT INTO estoque_movimentacoes (peca_id, tipo, quantidade, valor_unitario, motivo, usuario_id) VALUES (?,?,?,?,?,?)',
                    [$newId, 'entrada', $qtd, $data['custo_aquisicao'], 'Saldo inicial', $_SESSION['user_id'] ?? null]);
            }
            Audit::log('criar', 'pecas', $newId, 'Peça criada: ' . $data['descricao']);
            $this->flashSuccess('Peça cadastrada.');
        }
        $this->redirect('pecas');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        $emUso = (int) Database::value('SELECT COUNT(*) FROM os_itens WHERE peca_id = ?', [$id], 0);
        if ($emUso > 0) {
            $this->flashError('Não é possível excluir: peça já utilizada em ordens de serviço.');
            $this->redirect('pecas');
        }
        Database::execute('DELETE FROM pecas WHERE id = ?', [$id]);
        Audit::log('excluir', 'pecas', $id, 'Peça excluída');
        $this->flashSuccess('Peça excluída.');
        $this->redirect('pecas');
    }

    public function movimentacoes(): void
    {
        $pecaId = (int) ($_GET['peca'] ?? 0);
        $sql = 'SELECT m.*, p.codigo, p.descricao, u.nome AS usuario_nome
                FROM estoque_movimentacoes m
                JOIN pecas p ON p.id = m.peca_id
                LEFT JOIN usuarios u ON u.id = m.usuario_id
                WHERE 1=1';
        $params = [];
        if ($pecaId) { $sql .= ' AND m.peca_id = ?'; $params[] = $pecaId; }
        $sql .= ' ORDER BY m.id DESC LIMIT 500';
        $this->view('pecas/movimentacoes', [
            'pageTitle' => 'Movimentações de Estoque',
            'movimentacoes' => Database::select($sql, $params),
            'pecas' => Database::select('SELECT id, codigo, descricao, quantidade FROM pecas ORDER BY descricao'),
            'pecaId' => $pecaId,
        ]);
    }

    public function movimentar(): void
    {
        $this->verifyCsrf();
        $pecaId = (int) ($_POST['peca_id'] ?? 0);
        $tipo = $_POST['tipo'] ?? '';
        $qtd = abs((float) str_replace(',', '.', $_POST['quantidade'] ?? '0'));
        $valor = parse_money($_POST['valor_unitario'] ?? 0);
        $motivo = trim($_POST['motivo'] ?? '');

        $peca = Database::first('SELECT * FROM pecas WHERE id = ?', [$pecaId]);
        if (!$peca || !in_array($tipo, ['entrada', 'saida', 'ajuste'], true) || $qtd <= 0) {
            $this->flashError('Dados de movimentação inválidos.');
            $this->redirect('pecas/movimentacoes');
        }

        Database::transaction(function () use ($peca, $tipo, $qtd, $valor, $motivo) {
            if ($tipo === 'entrada') {
                Database::execute('UPDATE pecas SET quantidade = quantidade + ?, atualizado_em = NOW() WHERE id = ?', [$qtd, $peca['id']]);
            } elseif ($tipo === 'saida') {
                $nova = max(0, (float) $peca['quantidade'] - $qtd);
                Database::execute('UPDATE pecas SET quantidade = ?, atualizado_em = NOW() WHERE id = ?', [$nova, $peca['id']]);
            } else {
                Database::execute('UPDATE pecas SET quantidade = ?, atualizado_em = NOW() WHERE id = ?', [$qtd, $peca['id']]);
            }
            Database::execute('INSERT INTO estoque_movimentacoes (peca_id, tipo, quantidade, valor_unitario, motivo, usuario_id) VALUES (?,?,?,?,?,?)',
                [$peca['id'], $tipo, $qtd, $valor ?: $peca['custo_aquisicao'], $motivo, $_SESSION['user_id'] ?? null]);
        });
        Audit::log('movimentar_estoque', 'pecas', $peca['id'], "{$tipo}: {$qtd} - {$peca['descricao']}");
        $this->flashSuccess('Movimentação registrada.');
        $this->redirect('pecas/movimentacoes?peca=' . $peca['id']);
    }

    private function nextCodigo(): string
    {
        $max = (int) Database::value('SELECT COALESCE(MAX(id),0) FROM pecas', [], 0);
        return 'P' . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }
}

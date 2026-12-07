<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class DefeitosController extends Controller
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $sql = 'SELECT d.*, c.nome AS categoria_nome FROM defeitos d
                LEFT JOIN categorias_defeitos c ON c.id = d.categoria_id WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (d.descricao LIKE ? OR d.solucao LIKE ?)';
            $params = ["%{$q}%", "%{$q}%"];
        }
        $sql .= ' ORDER BY c.nome, d.descricao';
        $defeitos = Database::select($sql, $params);
        $categorias = Database::select('SELECT * FROM categorias_defeitos ORDER BY nome');

        $this->view('defeitos/index', [
            'pageTitle' => 'Defeitos',
            'defeitos' => $defeitos,
            'categorias' => $categorias,
            'q' => $q,
            'errors' => $this->errors(),
            'old' => $this->oldData(),
        ]);
    }

    public function show($id): void
    {
        $defeito = Database::first(
            'SELECT d.*, c.nome AS categoria_nome
             FROM defeitos d
             LEFT JOIN categorias_defeitos c ON c.id = d.categoria_id
             WHERE d.id = ?',
            [(int) $id]
        );
        if (!$defeito) {
            $this->flashError('Defeito não encontrado.');
            $this->redirect('defeitos');
        }

        $termo = '%' . $defeito['descricao'] . '%';
        $ordens = Database::select(
            'SELECT o.id, o.numero, o.data_abertura, o.status, o.valor_total, o.defeito_informado, o.defeito_constatado, c.nome AS cliente_nome
             FROM ordens_servico o
             JOIN clientes c ON c.id = o.cliente_id
             WHERE o.defeito_informado LIKE ? OR o.defeito_constatado LIKE ?
             ORDER BY o.id DESC
             LIMIT 25',
            [$termo, $termo]
        );
        $categorias = Database::select('SELECT * FROM categorias_defeitos ORDER BY nome');

        $this->view('defeitos/show', [
            'pageTitle' => 'Defeito: ' . $defeito['descricao'],
            'defeito' => $defeito,
            'ordens' => $ordens,
            'categorias' => $categorias,
        ]);
    }

    public function create(): void
    {
        $this->redirect('defeitos');
    }

    public function edit($id): void
    {
        $this->redirect('defeitos');
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $descricao = trim($_POST['descricao'] ?? '');
        $categoriaId = (int) ($_POST['categoria_id'] ?? 0) ?: null;
        $solucao = trim($_POST['solucao'] ?? '');
        $novaCategoria = trim($_POST['nova_categoria'] ?? '');

        if ($novaCategoria !== '') {
            $cat = Database::first('SELECT id FROM categorias_defeitos WHERE nome = ?', [$novaCategoria]);
            $categoriaId = $cat ? (int) $cat['id'] : Database::insert('INSERT INTO categorias_defeitos (nome) VALUES (?)', [$novaCategoria]);
        }

        if ($descricao === '') {
            $this->flashError('Informe a descrição do defeito.');
            $this->redirect('defeitos');
        }

        if ($id) {
            Database::execute('UPDATE defeitos SET categoria_id=?, descricao=?, solucao=? WHERE id=?', [$categoriaId, $descricao, $solucao, $id]);
            Audit::log('editar', 'defeitos', $id, 'Defeito atualizado');
        } else {
            $id = Database::insert('INSERT INTO defeitos (categoria_id, descricao, solucao) VALUES (?, ?, ?)', [$categoriaId, $descricao, $solucao]);
            Audit::log('criar', 'defeitos', $id, 'Defeito criado');
        }
        $this->flashSuccess('Defeito salvo.');
        if (($_POST['return_to'] ?? '') === 'show' && $id) {
            $this->redirect('defeitos/ver/' . $id);
        }
        $this->redirect('defeitos');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        Database::execute('DELETE FROM defeitos WHERE id = ?', [(int) $id]);
        Audit::log('excluir', 'defeitos', (int) $id, 'Defeito excluído');
        $this->flashSuccess('Defeito excluído.');
        $this->redirect('defeitos');
    }
}

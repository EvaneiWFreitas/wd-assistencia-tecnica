<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;

class MarcasModelosController extends Controller
{
    public function index(): void
    {
        $marcas = Database::select(
            'SELECT m.*,
                (SELECT COUNT(*) FROM modelos mo WHERE mo.marca_id = m.id) AS total_modelos,
                (SELECT COUNT(*) FROM equipamentos e WHERE e.marca_id = m.id) AS total_equipamentos
             FROM marcas m
             ORDER BY m.nome'
        );
        $modelos = Database::select(
            'SELECT mo.*, m.nome AS marca_nome, c.nome AS categoria_nome
             FROM modelos mo
             LEFT JOIN marcas m ON m.id = mo.marca_id
             LEFT JOIN categorias_equipamentos c ON c.id = mo.categoria_id
             ORDER BY m.nome, mo.nome'
        );
        $categorias = Database::select('SELECT id, nome FROM categorias_equipamentos ORDER BY nome');

        $this->view('marcas_modelos/index', [
            'pageTitle' => 'Marcas e Modelos',
            'marcas' => $marcas,
            'modelos' => $modelos,
            'categorias' => $categorias,
        ]);
    }

    public function saveMarca(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');

        if ($nome === '') {
            $this->flashError('Informe o nome da marca.');
            $this->redirect('marcas-modelos');
        }
        if (mb_strlen($nome) > 100) {
            $this->flashError('O nome da marca deve ter no máximo 100 caracteres.');
            $this->redirect('marcas-modelos');
        }
        if ($id && !Database::first('SELECT id FROM marcas WHERE id = ?', [$id])) {
            $this->flashError('Marca não encontrada.');
            $this->redirect('marcas-modelos');
        }

        $sql = 'SELECT id FROM marcas WHERE nome = ?';
        $params = [$nome];
        if ($id) {
            $sql .= ' AND id <> ?';
            $params[] = $id;
        }
        if (Database::first($sql, $params)) {
            $this->flashError('Já existe uma marca cadastrada com esse nome.');
            $this->redirect('marcas-modelos');
        }

        if ($id) {
            Database::execute('UPDATE marcas SET nome = ? WHERE id = ?', [$nome, $id]);
            Audit::log('editar', 'marcas', $id, 'Marca atualizada: ' . $nome);
            $this->flashSuccess('Marca atualizada.');
        } else {
            $id = Database::insert('INSERT INTO marcas (nome) VALUES (?)', [$nome]);
            Audit::log('criar', 'marcas', $id, 'Marca criada: ' . $nome);
            $this->flashSuccess('Marca cadastrada.');
        }
        $this->redirect('marcas-modelos');
    }

    public function destroyMarca($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;

        $marca = Database::first('SELECT id, nome FROM marcas WHERE id = ?', [$id]);
        if (!$marca) {
            $this->flashError('Marca não encontrada.');
            $this->redirect('marcas-modelos');
        }

        $modelos = (int) Database::value('SELECT COUNT(*) FROM modelos WHERE marca_id = ?', [$id], 0);
        $equipamentos = (int) Database::value('SELECT COUNT(*) FROM equipamentos WHERE marca_id = ?', [$id], 0);
        $pecas = (int) Database::value('SELECT COUNT(*) FROM pecas WHERE marca_id = ?', [$id], 0);
        if ($modelos + $equipamentos + $pecas > 0) {
            $this->flashError('Não é possível excluir: marca possui vínculos (modelos, equipamentos ou peças).');
            $this->redirect('marcas-modelos');
        }

        Database::execute('DELETE FROM marcas WHERE id = ?', [$id]);
        Audit::log('excluir', 'marcas', $id, 'Marca excluída: ' . ($marca['nome'] ?? ''));
        $this->flashSuccess('Marca excluída.');
        $this->redirect('marcas-modelos');
    }

    public function saveModelo(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $marcaId = (int) ($_POST['marca_id'] ?? 0) ?: null;
        $categoriaId = (int) ($_POST['categoria_id'] ?? 0) ?: null;

        if ($nome === '') {
            $this->flashError('Informe o nome do modelo.');
            $this->redirect('marcas-modelos');
        }
        if (mb_strlen($nome) > 120) {
            $this->flashError('O nome do modelo deve ter no máximo 120 caracteres.');
            $this->redirect('marcas-modelos');
        }
        if ($id && !Database::first('SELECT id FROM modelos WHERE id = ?', [$id])) {
            $this->flashError('Modelo não encontrado.');
            $this->redirect('marcas-modelos');
        }
        if ($marcaId !== null && !Database::first('SELECT id FROM marcas WHERE id = ?', [$marcaId])) {
            $this->flashError('Marca selecionada não encontrada.');
            $this->redirect('marcas-modelos');
        }
        if ($categoriaId !== null && !Database::first('SELECT id FROM categorias_equipamentos WHERE id = ?', [$categoriaId])) {
            $this->flashError('Categoria selecionada não encontrada.');
            $this->redirect('marcas-modelos');
        }

        if ($id) {
            Database::execute(
                'UPDATE modelos SET nome = ?, marca_id = ?, categoria_id = ? WHERE id = ?',
                [$nome, $marcaId, $categoriaId, $id]
            );
            Audit::log('editar', 'modelos', $id, 'Modelo atualizado: ' . $nome);
            $this->flashSuccess('Modelo atualizado.');
        } else {
            $id = Database::insert(
                'INSERT INTO modelos (nome, marca_id, categoria_id) VALUES (?, ?, ?)',
                [$nome, $marcaId, $categoriaId]
            );
            Audit::log('criar', 'modelos', $id, 'Modelo criado: ' . $nome);
            $this->flashSuccess('Modelo cadastrado.');
        }
        $this->redirect('marcas-modelos');
    }

    public function destroyModelo($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;

        $modelo = Database::first('SELECT id, nome FROM modelos WHERE id = ?', [$id]);
        if (!$modelo) {
            $this->flashError('Modelo não encontrado.');
            $this->redirect('marcas-modelos');
        }

        Database::execute('DELETE FROM modelos WHERE id = ?', [$id]);
        Audit::log('excluir', 'modelos', $id, 'Modelo excluído: ' . ($modelo['nome'] ?? ''));
        $this->flashSuccess('Modelo excluído.');
        $this->redirect('marcas-modelos');
    }
}

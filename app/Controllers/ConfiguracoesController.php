<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Upload;

class ConfiguracoesController extends Controller
{
    public function index(): void
    {
        $rows = Database::select('SELECT * FROM configuracoes ORDER BY grupo, chave');
        $grupos = [];
        foreach ($rows as $r) {
            $grupos[$r['grupo'] ?: 'geral'][] = $r;
        }
        $this->view('configuracoes/index', [
            'pageTitle' => 'Configurações',
            'grupos' => $grupos,
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $campos = $_POST['config'] ?? [];
        if (!is_array($campos)) {
            $this->flashError('Dados inválidos.');
            $this->redirect('configuracoes');
        }
        foreach ($campos as $chave => $valor) {
            $chave = preg_replace('/[^a-z0-9_]/i', '', (string) $chave);
            if ($chave === '') continue;
            $existe = Database::first('SELECT id FROM configuracoes WHERE chave = ?', [$chave]);
            $valor = is_array($valor) ? implode(',', $valor) : (string) $valor;
            if ($existe) {
                Database::execute('UPDATE configuracoes SET valor = ? WHERE chave = ?', [$valor, $chave]);
            } else {
                Database::execute("INSERT INTO configuracoes (chave, valor, grupo) VALUES (?,?,?)", [$chave, $valor, 'geral']);
            }
        }
        Audit::log('editar', 'configuracoes', null, 'Configurações atualizadas');
        $this->flashSuccess('Configurações salvas.');
        $this->redirect('configuracoes');
    }

    public function uploadLogo(): void
    {
        $this->verifyCsrf();
        try {
            $path = Upload::store($_FILES['logo'] ?? [], 'logo', 2097152);
            if (!$path) {
                $this->flashError('Selecione um arquivo de imagem.');
                $this->redirect('configuracoes');
            }
            $antigo = setting('empresa_logo', '');
            $existe = Database::first('SELECT id FROM configuracoes WHERE chave = ?', ['empresa_logo']);
            if ($existe) {
                Database::execute('UPDATE configuracoes SET valor = ? WHERE chave = ?', [$path, 'empresa_logo']);
            } else {
                Database::execute("INSERT INTO configuracoes (chave, valor, grupo) VALUES (?,?,?)", ['empresa_logo', $path, 'empresa']);
            }
            if ($antigo) Upload::delete($antigo);
            Audit::log('upload_logo', 'configuracoes', null, 'Logo atualizada');
            $this->flashSuccess('Logo atualizada.');
        } catch (\Throwable $e) {
            $this->flashError('Erro no upload: ' . $e->getMessage());
        }
        $this->redirect('configuracoes');
    }
}

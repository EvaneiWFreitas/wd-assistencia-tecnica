<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Upload;

class UsuariosController extends Controller
{
    public function index(): void
    {
        $usuarios = Database::select(
            'SELECT u.*, p.nome AS perfil_nome, p.slug AS perfil_slug, t.nome AS tecnico_nome
             FROM usuarios u JOIN perfis p ON p.id = u.perfil_id
             LEFT JOIN tecnicos t ON t.id = u.tecnico_id ORDER BY u.nome'
        );
        $this->view('usuarios/index', ['pageTitle' => 'Usuários', 'usuarios' => $usuarios]);
    }

    public function create(): void
    {
        $this->view('usuarios/form', [
            'pageTitle' => 'Novo Usuário',
            'usuario' => null,
            'perfis' => Database::select('SELECT * FROM perfis ORDER BY id'),
            'tecnicos' => Database::select("SELECT id, nome FROM tecnicos WHERE situacao='ativo' ORDER BY nome"),
            'permissoes' => $this->permissoesAgrupadas(),
            'selecionadas' => [],
            'errors' => $this->errors(),
        ]);
    }

    public function edit($id): void
    {
        $usuario = Database::first('SELECT * FROM usuarios WHERE id = ?', [$id]);
        if (!$usuario) { $this->flashError('Usuário não encontrado.'); $this->redirect('usuarios'); }
        $selecionadas = array_map(fn($r) => (int) $r['permissao_id'], Database::select('SELECT permissao_id FROM usuarios_permissoes WHERE usuario_id = ?', [$id]));
        $this->view('usuarios/form', [
            'pageTitle' => 'Editar Usuário',
            'usuario' => $usuario,
            'perfis' => Database::select('SELECT * FROM perfis ORDER BY id'),
            'tecnicos' => Database::select("SELECT id, nome FROM tecnicos WHERE situacao='ativo' ORDER BY nome"),
            'permissoes' => $this->permissoesAgrupadas(),
            'selecionadas' => $selecionadas,
            'errors' => $this->errors(),
        ]);
    }

    public function show($id): void
    {
        $id = (int) $id;
        $usuario = Database::first(
            'SELECT u.*, p.nome AS perfil_nome, p.slug AS perfil_slug, t.nome AS tecnico_nome
             FROM usuarios u JOIN perfis p ON p.id = u.perfil_id
             LEFT JOIN tecnicos t ON t.id = u.tecnico_id WHERE u.id = ?',
            [$id]
        );
        if (!$usuario) { $this->flashError('Usuário não encontrado.'); $this->redirect('usuarios'); }
        $permissoesExtras = Database::select(
            'SELECT p.chave, p.descricao, p.grupo FROM usuarios_permissoes up
             JOIN permissoes p ON p.id = up.permissao_id WHERE up.usuario_id = ? ORDER BY p.grupo, p.chave',
            [$id]
        );
        $logs = Database::select(
            'SELECT * FROM logs_auditoria WHERE usuario_id = ? ORDER BY id DESC LIMIT 20',
            [$id]
        );
        $this->view('usuarios/show', [
            'pageTitle' => 'Usuário: ' . $usuario['nome'],
            'usuario' => $usuario,
            'permissoesExtras' => $permissoesExtras,
            'logs' => $logs,
        ]);
    }

    public function save(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $perfilId = (int) ($_POST['perfil_id'] ?? 0);
        $tecnicoId = (int) ($_POST['tecnico_id'] ?? 0) ?: null;
        $telefone = trim($_POST['telefone'] ?? '');
        $status = (int) ($_POST['status'] ?? 1) === 0 ? 0 : 1;
        $perms = $_POST['permissoes'] ?? [];

        $foto = null;
        if (!empty($_FILES['foto']['name'])) {
            try {
                $foto = Upload::store($_FILES['foto'], 'usuarios');
                if ($foto && $id) {
                    $exist = Database::first('SELECT foto FROM usuarios WHERE id = ?', [$id]);
                    if ($exist && $exist['foto']) {
                        Upload::delete($exist['foto']);
                    }
                }
            } catch (\Throwable $e) {
                $this->flashWarning('A foto não pôde ser enviada: ' . $e->getMessage());
            }
        }

        $errors = [];
        if ($nome === '') $errors[] = 'Informe o nome.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';
        if (!$perfilId) $errors[] = 'Selecione o perfil.';
        if (!$id && strlen($senha) < 6) $errors[] = 'A senha deve ter ao menos 6 caracteres.';
        if ($id && $senha !== '' && strlen($senha) < 6) $errors[] = 'A nova senha deve ter ao menos 6 caracteres.';
        $dup = Database::first('SELECT id FROM usuarios WHERE email = ? AND id <> ?', [$email, $id]);
        if ($dup) $errors[] = 'Já existe um usuário com este e-mail.';

        if ($errors) {
            $this->withErrors($errors, $_POST);
            $this->redirect($id ? 'usuarios/editar/' . $id : 'usuarios/cadastro');
        }

        if ($id) {
            $sets = 'nome = ?, email = ?, perfil_id = ?, tecnico_id = ?, telefone = ?, status = ?';
            $params = [$nome, $email, $perfilId, $tecnicoId, $telefone, $status];
            if ($senha !== '') { $sets .= ', senha = ?'; $params[] = password_hash($senha, PASSWORD_DEFAULT); }
            if ($foto) { $sets .= ', foto = ?'; $params[] = $foto; }
            $params[] = $id;
            Database::execute("UPDATE usuarios SET {$sets}, atualizado_em = NOW() WHERE id = ?", $params);
            $userId = $id;
            Audit::log('editar', 'usuarios', $id, 'Usuário atualizado: ' . $nome);
            $this->flashSuccess('Usuário atualizado.');
        } else {
            $cols = 'nome, email, senha, perfil_id, tecnico_id, telefone, status';
            $vals = [$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $perfilId, $tecnicoId, $telefone, $status];
            if ($foto) { $cols .= ', foto'; $vals[] = $foto; }
            $userId = Database::insert(
                'INSERT INTO usuarios (' . $cols . ') VALUES (' . implode(',', array_fill(0, count($vals), '?')) . ')',
                $vals
            );
            Audit::log('criar', 'usuarios', $userId, 'Usuário criado: ' . $nome);
            $this->flashSuccess('Usuário cadastrado.');
        }

        Database::execute('DELETE FROM usuarios_permissoes WHERE usuario_id = ?', [$userId]);
        foreach ($perms as $pid) {
            Database::execute('INSERT IGNORE INTO usuarios_permissoes (usuario_id, permissao_id) VALUES (?,?)', [$userId, (int) $pid]);
        }

        $this->redirect('usuarios');
    }

    public function destroy($id): void
    {
        $this->verifyCsrf();
        $id = (int) $id;
        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            $this->flashError('Você não pode excluir o próprio usuário.');
            $this->redirect('usuarios');
        }
        $user = Database::first('SELECT u.*, p.slug FROM usuarios u JOIN perfis p ON p.id = u.perfil_id WHERE u.id = ?', [$id]);
        if ($user && $user['slug'] === 'super_admin') {
            $restantes = (int) Database::value("SELECT COUNT(*) FROM usuarios u JOIN perfis p ON p.id=u.perfil_id WHERE p.slug='super_admin' AND u.id <> ?", [$id], 0);
            if ($restantes === 0) {
                $this->flashError('Não é possível excluir o único Super Administrador.');
                $this->redirect('usuarios');
            }
        }
        Database::execute('DELETE FROM usuarios WHERE id = ?', [$id]);
        if ($user && $user['foto']) {
            Upload::delete($user['foto']);
        }
        Audit::log('excluir', 'usuarios', $id, 'Usuário excluído');
        $this->flashSuccess('Usuário excluído.');
        $this->redirect('usuarios');
    }

    public function auditoria(): void
    {
        $q = trim($_GET['q'] ?? '');
        $sql = 'SELECT l.*, u.nome AS usuario_nome FROM logs_auditoria l LEFT JOIN usuarios u ON u.id = l.usuario_id WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $like = "%{$q}%";
            $sql .= ' AND (l.acao LIKE ? OR l.tabela_afetada LIKE ? OR u.nome LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY l.id DESC LIMIT 1000';
        $this->view('usuarios/auditoria', [
            'pageTitle' => 'Auditoria',
            'logs' => Database::select($sql, $params),
            'q' => $q,
        ]);
    }

    private function permissoesAgrupadas(): array
    {
        $rows = Database::select('SELECT * FROM permissoes ORDER BY grupo, chave');
        $grupos = [];
        foreach ($rows as $r) {
            $grupos[$r['grupo'] ?: 'Geral'][] = $r;
        }
        return $grupos;
    }
}

<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', ['pageTitle' => 'Entrar no sistema'], 'auth');
    }

    public function login(): void
    {
        if (!Csrf::validate($_POST['_token'] ?? null)) {
            Flash::set('error', 'Sessão expirada. Tente novamente.');
            $this->redirect('login');
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            Flash::set('error', 'Informe e-mail e senha.');
            $this->redirect('login');
        }

        [$ok, $message] = Auth::attempt($email, $senha);
        if (!$ok) {
            Flash::set('error', $message);
            $this->redirect('login');
        }

        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }
}

<?php

namespace App\Core;

/** Controlador base com utilitários comuns. */
abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): void
    {
        redirect($path);
    }

    protected function back(string $fallback = 'dashboard'): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? '';
        if ($ref !== '' && str_starts_with($ref, 'http')) {
            header('Location: ' . $ref);
            exit;
        }
        $this->redirect($fallback);
    }

    protected function json(array $data, int $status = 200): void
    {
        json_response($data, $status);
    }

    protected function flashSuccess(string $message): void
    {
        Flash::set('success', $message);
    }

    protected function flashError(string $message): void
    {
        Flash::set('error', $message);
    }

    protected function flashWarning(string $message): void
    {
        Flash::set('warning', $message);
    }

    /** Verifica CSRF em requisições POST. */
    protected function verifyCsrf(): void
    {
        if (is_post()) {
            Csrf::check();
        }
    }

    /** Guarda dados antigos e erros na sessão e volta ao formulário. */
    protected function withErrors(array $errors, array $old = []): void
    {
        $_SESSION['_errors'] = $errors;
        $_SESSION['_old'] = $old;
    }

    /** Recupera erros de validação. */
    protected function errors(): array
    {
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        return $errors;
    }

    /** Recupera dados antigos (não consome; old() consome por chave). */
    protected function oldData(): array
    {
        return $_SESSION['_old'] ?? [];
    }

    protected function isPost(): bool
    {
        return is_post();
    }

    /** Redireciona para a página anterior preservando dados antigos em caso de erro. */
    protected function redirectBackWithErrors(array $errors, array $old = []): void
    {
        $this->withErrors($errors, $old);
        $this->back();
    }
}

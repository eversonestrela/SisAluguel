<?php

namespace Core;

abstract class Controller
{
    // ----------------------------------------------------------------
    // Old input (repopulate form after failed validation)
    // ----------------------------------------------------------------

    /** Salva o POST atual na sessão e redireciona com erro */
    protected function backWithErrors(string $url, string $message): void
    {
        Session::setOldInput($_POST);
        $this->flash('danger', $message);
        $this->redirect($url);
    }

    // ----------------------------------------------------------------
    // Render view with layout
    // ----------------------------------------------------------------

    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Inject old input into every render so views can use $old['field']
        $data['old'] = Session::getOldInput();

        extract($data, EXTR_SKIP);
        $contentView = APP_PATH . "/views/{$view}.php";

        if (!file_exists($contentView)) {
            http_response_code(500);
            die("View not found: {$view}");
        }

        include APP_PATH . "/views/layout/{$layout}.php";
    }

    // ----------------------------------------------------------------
    // Redirect
    // ----------------------------------------------------------------

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    // ----------------------------------------------------------------
    // JSON response
    // ----------------------------------------------------------------

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ----------------------------------------------------------------
    // Flash message
    // ----------------------------------------------------------------

    protected function flash(string $type, string $message): void
    {
        Session::setFlash($type, $message);
    }

    // ----------------------------------------------------------------
    // CSRF guard for POST requests
    // ----------------------------------------------------------------

    protected function verifyCsrf(): void
    {
        if (!\csrf_verify()) {
            $this->flash('danger', 'Requisição inválida. Por favor, tente novamente.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }
    }

    // ----------------------------------------------------------------
    // Get POST input sanitised
    // ----------------------------------------------------------------

    protected function input(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        if (is_string($value)) {
            $value = trim($value);
        }
        return $value;
    }

    // ----------------------------------------------------------------
    // Auth shortcuts
    // ----------------------------------------------------------------

    protected function requireAdmin(): void
    {
        if (!Auth::isAdmin()) {
            $this->flash('danger', 'Acesso restrito a administradores.');
            $this->redirect('/dashboard');
        }
    }

    protected function requireRole(string ...$roles): void
    {
        if (!Auth::hasRole(...$roles)) {
            $this->flash('danger', 'Você não tem permissão para esta ação.');
            $this->redirect('/dashboard');
        }
    }
}

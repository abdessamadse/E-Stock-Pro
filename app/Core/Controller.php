
<?php

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);

        require __DIR__ . '/../Views/' . $view . '.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('index.php?route=login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireLogin();

        if ($_SESSION['user']['role'] !== $role) {
            http_response_code(403);
            exit('Accès interdit');
        }
    }
}

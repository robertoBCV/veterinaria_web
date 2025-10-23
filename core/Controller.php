<?php
// core/Controller.php
class Controller {
    protected function view(string $path, array $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../app/views/' . $path . '.php';
        if (file_exists($viewFile)) { require $viewFile; } else { echo 'Vista no encontrada'; }
    }
    protected function redirect(string $path) {
        header('Location: ' . Config::BASE_URL . ltrim($path,'/')); exit;
    }
    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
    protected function requireRole(array $roles) {
        $u = $_SESSION['user'] ?? null;
        if (!$u || !in_array($u['role_key'], $roles)) { http_response_code(403); exit('No autorizado'); }
    }
    protected function csrfToken(): string {
        if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
        return $_SESSION['csrf'];
    }
    protected function checkCsrf() {
        if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) { http_response_code(400); exit('CSRF inválido'); }
    }
}

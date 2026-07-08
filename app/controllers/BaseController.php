<?php
declare(strict_types=1);

abstract class BaseController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(404);
            exit('View not found.');
        }
        require __DIR__ . '/../../views/layouts/header.php';
        require $viewFile;
        require __DIR__ . '/../../views/layouts/footer.php';
    }

    protected function audit(string $action, ?string $entity = null, ?int $entityId = null, array $meta = []): void
    {
        (new AuditLog())->record($action, current_user()['id'] ?? null, $entity, $entityId, $meta);
    }
}


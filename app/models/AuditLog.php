<?php
declare(strict_types=1);

final class AuditLog extends BaseModel
{
    public function record(string $action, ?int $userId = null, ?string $entity = null, ?int $entityId = null, array $meta = []): void
    {
        $stmt = $this->db->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_address, user_agent, metadata, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $userId,
            $action,
            $entity,
            $entityId,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            substr($_SERVER['HTTP_USER_AGENT'] ?? 'CLI', 0, 255),
            json_encode($meta, JSON_THROW_ON_ERROR),
        ]);
    }

    public function recent(int $limit = 10): array
    {
        $stmt = $this->db->prepare('SELECT a.*, u.name AS user_name FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}


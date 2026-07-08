<?php
declare(strict_types=1);

final class BackupRecord extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT b.*, u.name AS user_name FROM backup_records b LEFT JOIN users u ON u.id=b.created_by ORDER BY b.created_at DESC')->fetchAll();
    }

    public function create(string $fileName, string $status, ?int $userId): int
    {
        $stmt = $this->db->prepare('INSERT INTO backup_records (file_name, status, created_by, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
        $stmt->execute([$fileName, $status, $userId]);
        return (int) $this->db->lastInsertId();
    }
}


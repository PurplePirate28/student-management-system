<?php
declare(strict_types=1);

final class Subject extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM subjects WHERE archived_at IS NULL ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM subjects WHERE id = ? AND archived_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function save(array $data, ?int $id = null): int
    {
        if ($id) {
            $stmt = $this->db->prepare('UPDATE subjects SET code=?, name=?, department=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([$data['code'], $data['name'], $data['department'], $id]);
            return $id;
        }
        $stmt = $this->db->prepare('INSERT INTO subjects (school_id, code, name, department, created_at, updated_at) VALUES (1, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$data['code'], $data['name'], $data['department']]);
        return (int) $this->db->lastInsertId();
    }

    public function archive(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE subjects SET archived_at = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }
}


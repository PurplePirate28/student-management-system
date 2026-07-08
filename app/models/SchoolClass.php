<?php
declare(strict_types=1);

final class SchoolClass extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM classes WHERE archived_at IS NULL ORDER BY level, name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM classes WHERE id = ? AND archived_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function save(array $data, ?int $id = null): int
    {
        if ($id) {
            $stmt = $this->db->prepare('UPDATE classes SET name=?, level=?, arm=?, capacity=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([$data['name'], $data['level'], $data['arm'], $data['capacity'], $id]);
            return $id;
        }
        $stmt = $this->db->prepare('INSERT INTO classes (school_id, name, level, arm, capacity, created_at, updated_at) VALUES (1, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$data['name'], $data['level'], $data['arm'], $data['capacity']]);
        return (int) $this->db->lastInsertId();
    }

    public function archive(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE classes SET archived_at = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }
}


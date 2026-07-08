<?php
declare(strict_types=1);

final class Academic extends BaseModel
{
    public function sessions(): array
    {
        return $this->db->query('SELECT * FROM academic_sessions WHERE archived_at IS NULL ORDER BY starts_on DESC')->fetchAll();
    }

    public function terms(): array
    {
        return $this->db->query('SELECT t.*, s.name AS session_name FROM academic_terms t JOIN academic_sessions s ON s.id=t.session_id WHERE t.archived_at IS NULL ORDER BY s.starts_on DESC, t.term_number')->fetchAll();
    }

    public function currentTerm(): ?array
    {
        $stmt = $this->db->query('SELECT t.*, s.name AS session_name FROM academic_terms t JOIN academic_sessions s ON s.id=t.session_id WHERE t.is_current = 1 AND t.archived_at IS NULL LIMIT 1');
        return $stmt->fetch() ?: null;
    }

    public function saveSession(array $data, ?int $id = null): int
    {
        if (!empty($data['is_current'])) {
            $this->db->exec('UPDATE academic_sessions SET is_current = 0');
        }
        if ($id) {
            $stmt = $this->db->prepare('UPDATE academic_sessions SET name=?, starts_on=?, ends_on=?, is_current=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([$data['name'], $data['starts_on'], $data['ends_on'], $data['is_current'], $id]);
            return $id;
        }
        $stmt = $this->db->prepare('INSERT INTO academic_sessions (school_id, name, starts_on, ends_on, is_current, created_at, updated_at) VALUES (1, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$data['name'], $data['starts_on'], $data['ends_on'], $data['is_current']]);
        return (int) $this->db->lastInsertId();
    }

    public function saveTerm(array $data, ?int $id = null): int
    {
        if (!empty($data['is_current'])) {
            $this->db->exec('UPDATE academic_terms SET is_current = 0');
        }
        if ($id) {
            $stmt = $this->db->prepare('UPDATE academic_terms SET session_id=?, name=?, term_number=?, starts_on=?, ends_on=?, is_current=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([$data['session_id'], $data['name'], $data['term_number'], $data['starts_on'], $data['ends_on'], $data['is_current'], $id]);
            return $id;
        }
        $stmt = $this->db->prepare('INSERT INTO academic_terms (session_id, name, term_number, starts_on, ends_on, is_current, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$data['session_id'], $data['name'], $data['term_number'], $data['starts_on'], $data['ends_on'], $data['is_current']]);
        return (int) $this->db->lastInsertId();
    }
}


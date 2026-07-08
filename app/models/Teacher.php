<?php
declare(strict_types=1);

final class Teacher extends BaseModel
{
    public function list(array $filters = []): array
    {
        $where = ['t.archived_at IS NULL'];
        $params = [];
        if (!empty($filters['q'])) {
            $where[] = '(t.employee_number LIKE :q OR t.first_name LIKE :q OR t.last_name LIKE :q OR t.department LIKE :q)';
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        return $this->paginate('SELECT t.*, u.email FROM teachers t LEFT JOIN users u ON u.id=t.user_id WHERE ' . implode(' AND ', $where) . ' ORDER BY t.last_name, t.first_name', $params, (int) ($_GET['page_no'] ?? 1));
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM teachers WHERE archived_at IS NULL ORDER BY last_name, first_name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM teachers WHERE id = ? AND archived_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function byUser(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM teachers WHERE user_id = ? AND archived_at IS NULL');
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public function assignments(int $teacherId): array
    {
        $stmt = $this->db->prepare('SELECT ta.*, c.name AS class_name, s.name AS subject_name FROM teacher_assignments ta JOIN classes c ON c.id=ta.class_id JOIN subjects s ON s.id=ta.subject_id WHERE ta.teacher_id = ? AND ta.archived_at IS NULL');
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll();
    }

    public function save(array $data, ?int $id = null): int
    {
        return Database::transaction(function () use ($data, $id): int {
            if ($id) {
                $stmt = $this->db->prepare('UPDATE teachers SET employee_number=?, first_name=?, last_name=?, phone=?, qualification=?, department=?, photo=?, updated_at=NOW() WHERE id=?');
                $stmt->execute([$data['employee_number'], $data['first_name'], $data['last_name'], $data['phone'], $data['qualification'], $data['department'], $data['photo'], $id]);
                $teacherId = $id;
            } else {
                $password = password_hash($data['password'], PASSWORD_DEFAULT);
                $stmt = $this->db->prepare('INSERT INTO users (school_id, name, email, password_hash, role, created_at, updated_at) VALUES (1, ?, ?, ?, "teacher", NOW(), NOW())');
                $stmt->execute([$data['first_name'] . ' ' . $data['last_name'], $data['email'], $password]);
                $userId = (int) $this->db->lastInsertId();
                $stmt = $this->db->prepare('INSERT INTO teachers (school_id, user_id, employee_number, first_name, last_name, phone, qualification, department, photo, created_at, updated_at) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
                $stmt->execute([$userId, $data['employee_number'], $data['first_name'], $data['last_name'], $data['phone'], $data['qualification'], $data['department'], $data['photo']]);
                $teacherId = (int) $this->db->lastInsertId();
            }

            $this->db->prepare('UPDATE teacher_assignments SET archived_at = NOW() WHERE teacher_id = ?')->execute([$teacherId]);
            foreach ($data['assignments'] as $assignment) {
                if (!$assignment['class_id'] || !$assignment['subject_id']) {
                    continue;
                }
                $stmt = $this->db->prepare('INSERT INTO teacher_assignments (teacher_id, class_id, subject_id, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
                $stmt->execute([$teacherId, $assignment['class_id'], $assignment['subject_id']]);
            }
            return $teacherId;
        });
    }

    public function archive(int $id): void
    {
        $teacher = $this->find($id);
        $stmt = $this->db->prepare('UPDATE teachers SET archived_at = NOW() WHERE id = ?');
        $stmt->execute([$id]);
        if ($teacher) {
            $this->db->prepare('UPDATE users SET archived_at = NOW() WHERE id = ?')->execute([$teacher['user_id']]);
        }
    }
}


<?php
declare(strict_types=1);

final class Student extends BaseModel
{
    public function list(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = ['s.archived_at IS NULL'];
        $params = [];
        if (!empty($filters['q'])) {
            $where[] = '(s.student_code LIKE :q OR s.admission_number LIKE :q OR s.first_name LIKE :q OR s.last_name LIKE :q)';
            $params[':q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['class_id'])) {
            $where[] = 's.class_id = :class_id';
            $params[':class_id'] = $filters['class_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = 's.status = :status';
            $params[':status'] = $filters['status'];
        }
        return $this->paginate('SELECT s.*, c.name AS class_name FROM students s LEFT JOIN classes c ON c.id=s.class_id WHERE ' . implode(' AND ', $where) . ' ORDER BY s.last_name, s.first_name', $params, $page, $perPage);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = ? AND archived_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function nextCode(): string
    {
        $year = (int) date('Y');
        $stmt = $this->db->prepare('SELECT COUNT(*) + 1 FROM students WHERE YEAR(created_at) = ?');
        $stmt->execute([$year]);
        return generate_student_code((int) $stmt->fetchColumn(), $year);
    }

    public function save(array $data, ?int $id = null): int
    {
        if ($id) {
            $stmt = $this->db->prepare('UPDATE students SET admission_number=?, first_name=?, last_name=?, gender=?, dob=?, class_id=?, guardian_name=?, guardian_phone=?, address=?, status=?, photo=?, updated_at=NOW() WHERE id=?');
            $stmt->execute([$data['admission_number'], $data['first_name'], $data['last_name'], $data['gender'], $data['dob'], $data['class_id'], $data['guardian_name'], $data['guardian_phone'], $data['address'], $data['status'], $data['photo'], $id]);
            return $id;
        }
        $stmt = $this->db->prepare('INSERT INTO students (school_id, student_code, admission_number, first_name, last_name, gender, dob, class_id, guardian_name, guardian_phone, address, status, photo, created_at, updated_at) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([$this->nextCode(), $data['admission_number'], $data['first_name'], $data['last_name'], $data['gender'], $data['dob'], $data['class_id'], $data['guardian_name'], $data['guardian_phone'], $data['address'], $data['status'], $data['photo']]);
        return (int) $this->db->lastInsertId();
    }

    public function archive(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE students SET archived_at = NOW(), status = "Archived" WHERE id = ?');
        $stmt->execute([$id]);
    }
}

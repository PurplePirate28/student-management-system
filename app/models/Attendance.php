<?php
declare(strict_types=1);

final class Attendance extends BaseModel
{
    public function sessions(array $filters = []): array
    {
        $params = [];
        $where = ['a.archived_at IS NULL'];
        if (!empty($filters['class_id'])) {
            $where[] = 'a.class_id = :class_id';
            $params[':class_id'] = $filters['class_id'];
        }
        if (!empty($filters['date'])) {
            $where[] = 'a.attendance_date = :date';
            $params[':date'] = $filters['date'];
        }
        $stmt = $this->db->prepare('SELECT a.*, c.name AS class_name, CONCAT(t.first_name, " ", t.last_name) AS teacher_name FROM attendance_sessions a JOIN classes c ON c.id=a.class_id LEFT JOIN teachers t ON t.id=a.teacher_id WHERE ' . implode(' AND ', $where) . ' ORDER BY a.attendance_date DESC, c.name');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function session(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM attendance_sessions WHERE id = ? AND archived_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function records(int $sessionId): array
    {
        $stmt = $this->db->prepare('SELECT r.*, s.student_code, s.first_name, s.last_name FROM attendance_records r JOIN students s ON s.id=r.student_id WHERE r.attendance_session_id = ? ORDER BY s.last_name, s.first_name');
        $stmt->execute([$sessionId]);
        return $stmt->fetchAll();
    }

    public function createOrUpdate(int $classId, ?int $teacherId, string $date, array $records): int
    {
        return Database::transaction(function () use ($classId, $teacherId, $date, $records): int {
            $stmt = $this->db->prepare('SELECT id, is_reopened, locked_at FROM attendance_sessions WHERE class_id = ? AND attendance_date = ? AND archived_at IS NULL');
            $stmt->execute([$classId, $date]);
            $session = $stmt->fetch();
            if ($session && !$session['is_reopened'] && strtotime($date . ' 23:59:59') < time() && !is_admin()) {
                throw new RuntimeException('Attendance is locked after 11:59 PM.');
            }
            if ($session) {
                $sessionId = (int) $session['id'];
                $stmt = $this->db->prepare('UPDATE attendance_sessions SET teacher_id=?, updated_at=NOW() WHERE id=?');
                $stmt->execute([$teacherId, $sessionId]);
            } else {
                $stmt = $this->db->prepare('INSERT INTO attendance_sessions (class_id, teacher_id, attendance_date, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
                $stmt->execute([$classId, $teacherId, $date]);
                $sessionId = (int) $this->db->lastInsertId();
            }
            foreach ($records as $studentId => $status) {
                $stmt = $this->db->prepare('INSERT INTO attendance_records (attendance_session_id, student_id, status, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status), updated_at=NOW()');
                $stmt->execute([$sessionId, (int) $studentId, $status]);
            }
            return $sessionId;
        });
    }

    public function reopen(int $sessionId): void
    {
        $stmt = $this->db->prepare('UPDATE attendance_sessions SET is_reopened = 1, locked_at = NULL, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$sessionId]);
    }

    public function summaryForStudent(int $studentId, int $termId): array
    {
        $stmt = $this->db->prepare('SELECT r.status, COUNT(*) AS total FROM attendance_records r JOIN attendance_sessions s ON s.id=r.attendance_session_id JOIN academic_terms t ON s.attendance_date BETWEEN t.starts_on AND t.ends_on WHERE r.student_id=? AND t.id=? GROUP BY r.status');
        $stmt->execute([$studentId, $termId]);
        return array_column($stmt->fetchAll(), 'total', 'status');
    }
}


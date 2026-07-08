<?php
declare(strict_types=1);

final class Grade extends BaseModel
{
    public function records(array $filters): array
    {
        $where = ['g.archived_at IS NULL'];
        $params = [];
        foreach (['class_id', 'subject_id', 'term_id'] as $key) {
            if (!empty($filters[$key])) {
                $where[] = 'g.' . $key . ' = :' . $key;
                $params[':' . $key] = $filters[$key];
            }
        }
        $stmt = $this->db->prepare('SELECT g.*, s.student_code, s.first_name, s.last_name, sub.name AS subject_name, c.name AS class_name FROM grade_records g JOIN students s ON s.id=g.student_id JOIN subjects sub ON sub.id=g.subject_id JOIN classes c ON c.id=g.class_id WHERE ' . implode(' AND ', $where) . ' ORDER BY c.name, sub.name, g.rank_position, s.last_name');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function saveBatch(int $classId, int $subjectId, int $termId, array $scores): void
    {
        Database::transaction(function () use ($classId, $subjectId, $termId, $scores): void {
            foreach ($scores as $studentId => $score) {
                $assignment = min(10, max(0, (float) ($score['assignment'] ?? 0)));
                $ca = min(30, max(0, (float) ($score['ca'] ?? 0)));
                $exam = min(60, max(0, (float) ($score['exam'] ?? 0)));
                $total = $assignment + $ca + $exam;
                $letter = grade_letter($total);
                $stmt = $this->db->prepare('INSERT INTO grade_records (student_id, class_id, subject_id, term_id, assignment_score, ca_score, exam_score, total_score, average_score, letter_grade, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE assignment_score=VALUES(assignment_score), ca_score=VALUES(ca_score), exam_score=VALUES(exam_score), total_score=VALUES(total_score), average_score=VALUES(average_score), letter_grade=VALUES(letter_grade), updated_at=NOW()');
                $stmt->execute([(int) $studentId, $classId, $subjectId, $termId, $assignment, $ca, $exam, $total, $total, $letter]);
            }
            $this->rank($classId, $subjectId, $termId);
        });
    }

    public function rank(int $classId, int $subjectId, int $termId): void
    {
        $stmt = $this->db->prepare('SELECT id, total_score FROM grade_records WHERE class_id=? AND subject_id=? AND term_id=? AND archived_at IS NULL ORDER BY total_score DESC');
        $stmt->execute([$classId, $subjectId, $termId]);
        $records = $stmt->fetchAll();
        $rank = 0;
        $lastScore = null;
        foreach ($records as $index => $record) {
            if ($lastScore === null || (float) $record['total_score'] < (float) $lastScore) {
                $rank = $index + 1;
            }
            $lastScore = $record['total_score'];
            $update = $this->db->prepare('UPDATE grade_records SET rank_position = ? WHERE id = ?');
            $update->execute([$rank, $record['id']]);
        }
    }

    public function reportRows(int $studentId, int $termId): array
    {
        $stmt = $this->db->prepare('SELECT g.*, sub.name AS subject_name FROM grade_records g JOIN subjects sub ON sub.id=g.subject_id WHERE g.student_id=? AND g.term_id=? AND g.archived_at IS NULL ORDER BY sub.name');
        $stmt->execute([$studentId, $termId]);
        return $stmt->fetchAll();
    }
}


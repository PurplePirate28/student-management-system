<?php
declare(strict_types=1);

final class ReportCard extends BaseModel
{
    public function save(int $studentId, int $termId, string $teacherComment, string $principalComment, float $average, string $overallGrade, int $position): int
    {
        $stmt = $this->db->prepare('INSERT INTO report_cards (student_id, term_id, teacher_comment, principal_comment, average_score, overall_grade, position, generated_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), NOW()) ON DUPLICATE KEY UPDATE teacher_comment=VALUES(teacher_comment), principal_comment=VALUES(principal_comment), average_score=VALUES(average_score), overall_grade=VALUES(overall_grade), position=VALUES(position), generated_at=NOW(), updated_at=NOW()');
        $stmt->execute([$studentId, $termId, $teacherComment, $principalComment, $average, $overallGrade, $position]);
        return (int) $this->db->lastInsertId();
    }

    public function latest(int $studentId, int $termId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM report_cards WHERE student_id=? AND term_id=?');
        $stmt->execute([$studentId, $termId]);
        return $stmt->fetch() ?: null;
    }

    public function classPositions(int $classId, int $termId): array
    {
        $stmt = $this->db->prepare('SELECT s.id, COALESCE(AVG(g.total_score), 0) AS avg_score FROM students s LEFT JOIN grade_records g ON g.student_id=s.id AND g.term_id=? AND g.archived_at IS NULL WHERE s.class_id=? AND s.archived_at IS NULL GROUP BY s.id ORDER BY avg_score DESC');
        $stmt->execute([$termId, $classId]);
        $rows = $stmt->fetchAll();
        $positions = [];
        $last = null;
        $rank = 0;
        foreach ($rows as $index => $row) {
            if ($last === null || (float) $row['avg_score'] < (float) $last) {
                $rank = $index + 1;
            }
            $last = $row['avg_score'];
            $positions[(int) $row['id']] = $rank;
        }
        return $positions;
    }
}


<?php
declare(strict_types=1);

final class ReportController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();
        $this->render('reports/index', [
            'title' => 'Report Cards',
            'students' => (new Student())->list($_GET, 1),
            'classes' => (new SchoolClass())->all(),
            'terms' => (new Academic())->terms(),
        ]);
    }

    public function show(): void
    {
        AuthMiddleware::requireLogin();
        $studentId = (int) request_int('student_id');
        $termId = (int) request_int('term_id');
        $student = (new Student())->find($studentId);
        if (!$student) {
            http_response_code(404);
            exit('Student not found.');
        }
        $grades = (new Grade())->reportRows($studentId, $termId);
        $average = $grades ? array_sum(array_column($grades, 'total_score')) / count($grades) : 0;
        $positions = (new ReportCard())->classPositions((int) $student['class_id'], $termId);
        $position = $positions[$studentId] ?? 0;
        $report = (new ReportCard())->latest($studentId, $termId);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $id = (new ReportCard())->save(
                $studentId,
                $termId,
                request_string('teacher_comment', 1000),
                request_string('principal_comment', 1000),
                (float) $average,
                grade_letter((float) $average),
                $position
            );
            $this->audit('report_generated', 'report_cards', $id, compact('studentId', 'termId'));
            flash('success', 'Report card generated.');
            redirect('index.php?page=report_show&student_id=' . $studentId . '&term_id=' . $termId);
        }
        $this->render('reports/show', [
            'title' => 'Printable Report Card',
            'student' => $student,
            'grades' => $grades,
            'attendance' => (new Attendance())->summaryForStudent($studentId, $termId),
            'average' => $average,
            'position' => $position,
            'report' => $report,
            'term' => $this->term($termId),
        ]);
    }

    private function term(int $id): ?array
    {
        foreach ((new Academic())->terms() as $term) {
            if ((int) $term['id'] === $id) {
                return $term;
            }
        }
        return null;
    }
}


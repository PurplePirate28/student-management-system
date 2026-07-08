<?php
declare(strict_types=1);

final class GradeController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();
        $this->render('grades/index', [
            'title' => 'Grades',
            'grades' => (new Grade())->records($_GET),
            'classes' => (new SchoolClass())->all(),
            'subjects' => (new Subject())->all(),
            'terms' => (new Academic())->terms(),
        ]);
    }

    public function enter(): void
    {
        AuthMiddleware::requireLogin();
        $classId = request_int('class_id') ?: (int) ($_GET['class_id'] ?? 0);
        $subjectId = request_int('subject_id') ?: (int) ($_GET['subject_id'] ?? 0);
        $termId = request_int('term_id') ?: (int) ($_GET['term_id'] ?? 0);
        $students = $classId ? (new Student())->list(['class_id' => $classId, 'status' => 'Active'], 1, 500) : [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            (new Grade())->saveBatch($classId, $subjectId, $termId, $_POST['scores'] ?? []);
            $this->audit('grades_saved', 'grade_records', null, compact('classId', 'subjectId', 'termId'));
            flash('success', 'Grades saved and ranked.');
            redirect('index.php?page=grades');
        }
        $this->render('grades/enter', [
            'title' => 'Enter Grades',
            'classes' => (new SchoolClass())->all(),
            'subjects' => (new Subject())->all(),
            'terms' => (new Academic())->terms(),
            'classId' => $classId,
            'subjectId' => $subjectId,
            'termId' => $termId,
            'students' => $students,
        ]);
    }
}

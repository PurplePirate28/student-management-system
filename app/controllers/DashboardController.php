<?php
declare(strict_types=1);

final class DashboardController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();
        if (is_teacher()) {
            $this->teacher();
            return;
        }
        $db = Database::connection();
        $stats = [
            'students' => $db->query('SELECT COUNT(*) FROM students WHERE archived_at IS NULL')->fetchColumn(),
            'teachers' => $db->query('SELECT COUNT(*) FROM teachers WHERE archived_at IS NULL')->fetchColumn(),
            'classes' => $db->query('SELECT COUNT(*) FROM classes WHERE archived_at IS NULL')->fetchColumn(),
            'subjects' => $db->query('SELECT COUNT(*) FROM subjects WHERE archived_at IS NULL')->fetchColumn(),
            'attendance_today' => $db->query('SELECT COUNT(*) FROM attendance_sessions WHERE attendance_date = CURDATE() AND archived_at IS NULL')->fetchColumn(),
        ];
        $this->render('admin/dashboard', [
            'title' => 'Administrator Dashboard',
            'stats' => $stats,
            'activities' => (new AuditLog())->recent(),
        ]);
    }

    private function teacher(): void
    {
        $teacher = (new Teacher())->byUser((int) current_user()['id']);
        $assignments = $teacher ? (new Teacher())->assignments((int) $teacher['id']) : [];
        $this->render('teacher/dashboard', [
            'title' => 'Teacher Dashboard',
            'teacher' => $teacher,
            'assignments' => $assignments,
            'activities' => (new AuditLog())->recent(6),
        ]);
    }
}


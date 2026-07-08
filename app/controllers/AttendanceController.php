<?php
declare(strict_types=1);

final class AttendanceController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireLogin();
        $model = new Attendance();
        $this->render('attendance/index', [
            'title' => 'Attendance',
            'sessions' => $model->sessions($_GET),
            'classes' => (new SchoolClass())->all(),
        ]);
    }

    public function take(): void
    {
        AuthMiddleware::requireLogin();
        $classId = request_int('class_id') ?: (int) ($_GET['class_id'] ?? 0);
        $date = request_string('attendance_date') ?: (string) ($_GET['attendance_date'] ?? date('Y-m-d'));
        $students = $classId ? (new Student())->list(['class_id' => $classId, 'status' => 'Active'], 1, 500) : [];
        $teacherId = null;
        if (is_teacher()) {
            $teacher = (new Teacher())->byUser((int) current_user()['id']);
            $teacherId = $teacher ? (int) $teacher['id'] : null;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $sessionId = (new Attendance())->createOrUpdate($classId, $teacherId, $date, $_POST['status'] ?? []);
                $this->audit('attendance_saved', 'attendance_sessions', $sessionId, ['date' => $date]);
                flash('success', 'Attendance saved.');
                redirect('index.php?page=attendance');
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
            }
        }
        $this->render('attendance/take', [
            'title' => 'Take Attendance',
            'classes' => (new SchoolClass())->all(),
            'classId' => $classId,
            'date' => $date,
            'students' => $students,
        ]);
    }

    public function reopen(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        verify_csrf();
        $id = (int) request_int('id');
        (new Attendance())->reopen($id);
        $this->audit('attendance_reopened', 'attendance_sessions', $id);
        flash('success', 'Attendance reopened.');
        redirect('index.php?page=attendance');
    }
}

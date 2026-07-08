<?php
declare(strict_types=1);

final class TeacherController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $this->render('teachers/index', ['title' => 'Teachers', 'teachers' => (new Teacher())->list($_GET)]);
    }

    public function form(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $model = new Teacher();
        $teacher = request_int('id') ? $model->find((int) request_int('id')) : null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $photo = upload_photo('photo', 'teacher') ?? ($teacher['photo'] ?? null);
                $assignments = [];
                foreach (($_POST['assignment_class_id'] ?? []) as $i => $classId) {
                    $assignments[] = ['class_id' => (int) $classId, 'subject_id' => (int) ($_POST['assignment_subject_id'][$i] ?? 0)];
                }
                $id = $model->save([
                    'employee_number' => request_string('employee_number'),
                    'first_name' => request_string('first_name'),
                    'last_name' => request_string('last_name'),
                    'email' => request_string('email'),
                    'password' => (string) ($_POST['password'] ?? 'ChangeMe123'),
                    'phone' => request_string('phone'),
                    'qualification' => request_string('qualification'),
                    'department' => request_string('department'),
                    'photo' => $photo,
                    'assignments' => $assignments,
                ], $teacher['id'] ?? null);
                $this->audit($teacher ? 'teacher_updated' : 'teacher_created', 'teachers', $id);
                flash('success', 'Teacher saved.');
                redirect('index.php?page=teachers');
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
            }
        }
        $this->render('teachers/form', [
            'title' => $teacher ? 'Edit Teacher' : 'New Teacher',
            'teacher' => $teacher,
            'assignments' => $teacher ? $model->assignments((int) $teacher['id']) : [],
            'classes' => (new SchoolClass())->all(),
            'subjects' => (new Subject())->all(),
        ]);
    }

    public function archive(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        verify_csrf();
        $id = (int) request_int('id');
        (new Teacher())->archive($id);
        $this->audit('teacher_archived', 'teachers', $id);
        flash('success', 'Teacher archived.');
        redirect('index.php?page=teachers');
    }
}


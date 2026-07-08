<?php
declare(strict_types=1);

final class StudentController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $students = (new Student())->list($_GET, (int) ($_GET['page_no'] ?? 1));
        $this->render('students/index', ['title' => 'Students', 'students' => $students, 'classes' => (new SchoolClass())->all()]);
    }

    public function form(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $model = new Student();
        $student = request_int('id') ? $model->find((int) request_int('id')) : null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $photo = upload_photo('photo', 'student') ?? ($student['photo'] ?? null);
                $id = $model->save([
                    'admission_number' => request_string('admission_number'),
                    'first_name' => request_string('first_name'),
                    'last_name' => request_string('last_name'),
                    'gender' => request_string('gender'),
                    'dob' => request_string('dob'),
                    'class_id' => request_int('class_id'),
                    'guardian_name' => request_string('guardian_name'),
                    'guardian_phone' => request_string('guardian_phone'),
                    'address' => request_string('address', 1000),
                    'status' => request_string('status'),
                    'photo' => $photo,
                ], $student['id'] ?? null);
                $this->audit($student ? 'student_updated' : 'student_created', 'students', $id);
                flash('success', 'Student saved.');
                redirect('index.php?page=students');
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
            }
        }
        $this->render('students/form', ['title' => $student ? 'Edit Student' : 'New Student', 'student' => $student, 'classes' => (new SchoolClass())->all()]);
    }

    public function archive(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        verify_csrf();
        $id = (int) request_int('id');
        (new Student())->archive($id);
        $this->audit('student_archived', 'students', $id);
        flash('success', 'Student archived.');
        redirect('index.php?page=students');
    }
}


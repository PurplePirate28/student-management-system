<?php
declare(strict_types=1);

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

$routes = [
    'dashboard' => [DashboardController::class, 'index'],
    'students' => [StudentController::class, 'index'],
    'student_form' => [StudentController::class, 'form'],
    'student_archive' => [StudentController::class, 'archive'],
    'teachers' => [TeacherController::class, 'index'],
    'teacher_form' => [TeacherController::class, 'form'],
    'teacher_archive' => [TeacherController::class, 'archive'],
    'classes' => [ClassController::class, 'index'],
    'class_archive' => [ClassController::class, 'archive'],
    'subjects' => [SubjectController::class, 'index'],
    'subject_archive' => [SubjectController::class, 'archive'],
    'attendance' => [AttendanceController::class, 'index'],
    'attendance_take' => [AttendanceController::class, 'take'],
    'attendance_reopen' => [AttendanceController::class, 'reopen'],
    'grades' => [GradeController::class, 'index'],
    'grades_enter' => [GradeController::class, 'enter'],
    'reports' => [ReportController::class, 'index'],
    'report_show' => [ReportController::class, 'show'],
    'academic' => [AcademicController::class, 'index'],
    'backups' => [BackupController::class, 'index'],
    'change_password' => [AuthController::class, 'changePassword'],
    'forgot_password' => [AuthController::class, 'forgotPassword'],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    exit('Page not found.');
}

[$class, $method] = $routes[$page];
(new $class())->$method();

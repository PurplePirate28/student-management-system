<?php
declare(strict_types=1);

final class AcademicController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $model = new Academic();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            if ($_POST['type'] === 'session') {
                $id = $model->saveSession([
                    'name' => request_string('name'),
                    'starts_on' => request_string('starts_on'),
                    'ends_on' => request_string('ends_on'),
                    'is_current' => isset($_POST['is_current']) ? 1 : 0,
                ]);
                $this->audit('session_saved', 'academic_sessions', $id);
            } else {
                $id = $model->saveTerm([
                    'session_id' => request_int('session_id'),
                    'name' => request_string('name'),
                    'term_number' => request_int('term_number'),
                    'starts_on' => request_string('starts_on'),
                    'ends_on' => request_string('ends_on'),
                    'is_current' => isset($_POST['is_current']) ? 1 : 0,
                ]);
                $this->audit('term_saved', 'academic_terms', $id);
            }
            flash('success', 'Academic record saved.');
            redirect('index.php?page=academic');
        }
        $this->render('admin/academic', ['title' => 'Academic Sessions', 'sessions' => $model->sessions(), 'terms' => $model->terms()]);
    }
}


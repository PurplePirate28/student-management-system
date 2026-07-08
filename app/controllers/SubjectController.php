<?php
declare(strict_types=1);

final class SubjectController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $model = new Subject();
        $record = request_int('id') ? $model->find((int) request_int('id')) : null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $id = $model->save([
                'code' => request_string('code'),
                'name' => request_string('name'),
                'department' => request_string('department'),
            ], request_int('id'));
            $this->audit('subject_saved', 'subjects', $id);
            flash('success', 'Subject saved.');
            redirect('index.php?page=subjects');
        }
        $this->render('subjects/index', ['title' => 'Subjects', 'subjects' => $model->all(), 'record' => $record]);
    }

    public function archive(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        verify_csrf();
        $id = (int) request_int('id');
        (new Subject())->archive($id);
        $this->audit('subject_archived', 'subjects', $id);
        flash('success', 'Subject archived.');
        redirect('index.php?page=subjects');
    }
}

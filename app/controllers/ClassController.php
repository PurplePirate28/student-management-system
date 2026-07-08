<?php
declare(strict_types=1);

final class ClassController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        $model = new SchoolClass();
        $record = request_int('id') ? $model->find((int) request_int('id')) : null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $id = $model->save([
                'name' => request_string('name'),
                'level' => request_string('level'),
                'arm' => request_string('arm'),
                'capacity' => request_int('capacity') ?: 40,
            ], request_int('id'));
            $this->audit('class_saved', 'classes', $id);
            flash('success', 'Class saved.');
            redirect('index.php?page=classes');
        }
        $this->render('classes/index', ['title' => 'Classes', 'classes' => $model->all(), 'record' => $record]);
    }

    public function archive(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        verify_csrf();
        $id = (int) request_int('id');
        (new SchoolClass())->archive($id);
        $this->audit('class_archived', 'classes', $id);
        flash('success', 'Class archived.');
        redirect('index.php?page=classes');
    }
}

<?php
declare(strict_types=1);

final class BackupController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::requireRole(['administrator']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $file = 'manual-backup-' . date('Ymd-His') . '.sql';
            $id = (new BackupRecord())->create($file, 'Started', (int) current_user()['id']);
            $this->audit('backup_started', 'backup_records', $id, ['file' => $file]);
            flash('success', 'Backup record created. Run mysqldump from the server console using the README command.');
            redirect('index.php?page=backups');
        }
        $this->render('admin/backups', ['title' => 'Backups', 'backups' => (new BackupRecord())->all()]);
    }
}


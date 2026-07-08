<section class="content-card">
    <form method="post" class="mb-3"><?= csrf_field() ?><button class="btn btn-primary"><i class="bi bi-database-down"></i> Record Manual Backup</button></form>
    <div class="table-responsive"><table class="table"><thead><tr><th>File</th><th>Status</th><th>Created By</th><th>Created</th></tr></thead><tbody><?php foreach ($backups as $backup): ?><tr><td><?= e($backup['file_name']) ?></td><td><span class="badge text-bg-info"><?= e($backup['status']) ?></span></td><td><?= e($backup['user_name'] ?? 'System') ?></td><td><?= e($backup['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>


<div class="row g-3">
    <div class="col-lg-4">
        <section class="content-card">
            <h2><?= $record ? 'Edit Subject' : 'New Subject' ?></h2>
            <form method="post">
                <?= csrf_field() ?>
                <?php if ($record): ?><input type="hidden" name="id" value="<?= e((string) $record['id']) ?>"><?php endif; ?>
                <label class="form-label">Code</label><input class="form-control mb-2" name="code" value="<?= e($record['code'] ?? '') ?>" required>
                <label class="form-label">Name</label><input class="form-control mb-2" name="name" value="<?= e($record['name'] ?? '') ?>" required>
                <label class="form-label">Department</label><input class="form-control mb-3" name="department" value="<?= e($record['department'] ?? '') ?>">
                <button class="btn btn-primary" type="submit">Save</button>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="content-card">
            <div class="table-responsive"><table class="table"><thead><tr><th>Code</th><th>Name</th><th>Department</th><th></th></tr></thead><tbody><?php foreach ($subjects as $subject): ?><tr><td><?= e($subject['code']) ?></td><td><?= e($subject['name']) ?></td><td><?= e($subject['department']) ?></td><td><a class="btn btn-sm btn-outline-secondary" href="index.php?page=subjects&id=<?= e((string) $subject['id']) ?>"><i class="bi bi-pencil"></i></a><form class="d-inline" method="post" action="index.php?page=subject_archive"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $subject['id']) ?>"><button class="btn btn-sm btn-outline-danger confirm" type="submit"><i class="bi bi-archive"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div>
        </section>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <section class="content-card">
            <h2><?= $record ? 'Edit Class' : 'New Class' ?></h2>
            <form method="post">
                <?= csrf_field() ?>
                <?php if ($record): ?><input type="hidden" name="id" value="<?= e((string) $record['id']) ?>"><?php endif; ?>
                <label class="form-label">Name</label><input class="form-control mb-2" name="name" value="<?= e($record['name'] ?? '') ?>" required>
                <label class="form-label">Level</label><select class="form-select mb-2" name="level"><?php foreach (['JSS1','JSS2','JSS3','SS1','SS2','SS3'] as $level): ?><option <?= selected($record['level'] ?? '', $level) ?>><?= e($level) ?></option><?php endforeach; ?></select>
                <label class="form-label">Arm</label><input class="form-control mb-2" name="arm" value="<?= e($record['arm'] ?? '') ?>" required>
                <label class="form-label">Capacity</label><input class="form-control mb-3" name="capacity" type="number" value="<?= e((string) ($record['capacity'] ?? 40)) ?>">
                <button class="btn btn-primary" type="submit">Save</button>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="content-card">
            <div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Level</th><th>Arm</th><th>Capacity</th><th></th></tr></thead><tbody><?php foreach ($classes as $class): ?><tr><td><?= e($class['name']) ?></td><td><?= e($class['level']) ?></td><td><?= e($class['arm']) ?></td><td><?= e((string) $class['capacity']) ?></td><td><a class="btn btn-sm btn-outline-secondary" href="index.php?page=classes&id=<?= e((string) $class['id']) ?>"><i class="bi bi-pencil"></i></a><form class="d-inline" method="post" action="index.php?page=class_archive"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $class['id']) ?>"><button class="btn btn-sm btn-outline-danger confirm" type="submit"><i class="bi bi-archive"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div>
        </section>
    </div>
</div>

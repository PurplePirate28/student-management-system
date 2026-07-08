<section class="toolbar">
    <form class="row g-2" method="get">
        <input type="hidden" name="page" value="attendance">
        <div class="col-md-4"><select class="form-select" name="class_id"><option value="">All classes</option><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($_GET['class_id'] ?? '', $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><input class="form-control" type="date" name="date" value="<?= e($_GET['date'] ?? '') ?>"></div>
        <div class="col-md-4"><button class="btn btn-outline-primary w-100">Filter</button></div>
    </form>
    <a class="btn btn-primary" href="index.php?page=attendance_take"><i class="bi bi-plus-lg"></i> Attendance</a>
</section>
<section class="content-card">
    <div class="table-responsive"><table class="table"><thead><tr><th>Date</th><th>Class</th><th>Teacher</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($sessions as $session): ?><tr><td><?= e($session['attendance_date']) ?></td><td><?= e($session['class_name']) ?></td><td><?= e($session['teacher_name'] ?? 'Admin') ?></td><td><?= $session['is_reopened'] ? '<span class="badge text-bg-warning">Reopened</span>' : '<span class="badge text-bg-secondary">Locked by rule</span>' ?></td><td><?php if (is_admin()): ?><form method="post" action="index.php?page=attendance_reopen"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $session['id']) ?>"><button class="btn btn-sm btn-outline-primary">Reopen</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>


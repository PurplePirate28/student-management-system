<section class="toolbar">
    <form class="row g-2" method="get">
        <input type="hidden" name="page" value="students">
        <div class="col-md-4"><input class="form-control" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search students"></div>
        <div class="col-md-3"><select class="form-select" name="class_id"><option value="">All classes</option><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($_GET['class_id'] ?? '', $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><select class="form-select" name="status"><option value="">All status</option><?php foreach (['Active','Inactive','Graduated'] as $status): ?><option <?= selected($_GET['status'] ?? '', $status) ?>><?= e($status) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100" type="submit">Filter</button></div>
    </form>
    <a class="btn btn-primary" href="index.php?page=student_form"><i class="bi bi-plus-lg"></i> Student</a>
</section>
<section class="content-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>ID</th><th>Name</th><th>Class</th><th>Guardian</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= e($student['student_code']) ?></td><td><?= e($student['last_name'] . ', ' . $student['first_name']) ?></td><td><?= e($student['class_name'] ?? '') ?></td><td><?= e($student['guardian_name']) ?><br><small><?= e($student['guardian_phone']) ?></small></td><td><span class="badge text-bg-success"><?= e($student['status']) ?></span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="index.php?page=student_form&id=<?= e((string) $student['id']) ?>"><i class="bi bi-pencil"></i></a><form class="d-inline" method="post" action="index.php?page=student_archive"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $student['id']) ?>"><button class="btn btn-sm btn-outline-danger confirm" type="submit"><i class="bi bi-archive"></i></button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>


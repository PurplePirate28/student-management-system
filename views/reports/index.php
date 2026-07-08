<section class="toolbar">
    <form class="row g-2" method="get">
        <input type="hidden" name="page" value="reports">
        <div class="col-md-4"><input class="form-control" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search student"></div>
        <div class="col-md-4"><select class="form-select" name="class_id"><option value="">All classes</option><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($_GET['class_id'] ?? '', $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><button class="btn btn-outline-primary w-100">Search</button></div>
    </form>
</section>
<section class="content-card">
    <div class="table-responsive"><table class="table"><thead><tr><th>Student</th><th>Class</th><th>Term</th><th></th></tr></thead><tbody><?php foreach ($students as $student): ?><tr><td><?= e($student['student_code'] . ' - ' . $student['last_name'] . ', ' . $student['first_name']) ?></td><td><?= e($student['class_name'] ?? '') ?></td><td><form class="d-flex gap-2" method="get"><input type="hidden" name="page" value="report_show"><input type="hidden" name="student_id" value="<?= e((string) $student['id']) ?>"><select class="form-select form-select-sm" name="term_id"><?php foreach ($terms as $term): ?><option value="<?= e((string) $term['id']) ?>"><?= e($term['session_name'] . ' ' . $term['name']) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary">Open</button></form></td><td></td></tr><?php endforeach; ?></tbody></table></div>
</section>


<section class="content-card">
    <form class="row g-3 mb-4" method="get">
        <input type="hidden" name="page" value="attendance_take">
        <div class="col-md-5"><label class="form-label">Class</label><select class="form-select" name="class_id"><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($classId, $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-5"><label class="form-label">Date</label><input class="form-control" name="attendance_date" type="date" value="<?= e($date) ?>"></div>
        <div class="col-md-2 align-self-end"><button class="btn btn-outline-primary w-100">Load</button></div>
    </form>
    <?php if ($students): ?><form method="post">
        <?= csrf_field() ?><input type="hidden" name="class_id" value="<?= e((string) $classId) ?>"><input type="hidden" name="attendance_date" value="<?= e($date) ?>">
        <div class="table-responsive"><table class="table"><thead><tr><th>Student</th><th>Present</th><th>Absent</th><th>Late</th></tr></thead><tbody><?php foreach ($students as $student): ?><tr><td><?= e($student['student_code'] . ' - ' . $student['last_name'] . ', ' . $student['first_name']) ?></td><?php foreach (['Present','Absent','Late'] as $status): ?><td><input class="form-check-input" type="radio" name="status[<?= e((string) $student['id']) ?>]" value="<?= e($status) ?>" <?= $status === 'Present' ? 'checked' : '' ?>></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
        <button class="btn btn-primary" type="submit">Save Attendance</button>
    </form><?php endif; ?>
</section>


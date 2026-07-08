<section class="content-card">
    <form class="row g-3 mb-4" method="get">
        <input type="hidden" name="page" value="grades_enter">
        <div class="col-md-3"><label class="form-label">Class</label><select class="form-select" name="class_id"><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($classId, $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Subject</label><select class="form-select" name="subject_id"><?php foreach ($subjects as $subject): ?><option value="<?= e((string) $subject['id']) ?>" <?= selected($subjectId, $subject['id']) ?>><?= e($subject['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><label class="form-label">Term</label><select class="form-select" name="term_id"><?php foreach ($terms as $term): ?><option value="<?= e((string) $term['id']) ?>" <?= selected($termId, $term['id']) ?>><?= e($term['session_name'] . ' ' . $term['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2 align-self-end"><button class="btn btn-outline-primary w-100">Load</button></div>
    </form>
    <?php if ($students && $subjectId && $termId): ?><form method="post">
        <?= csrf_field() ?><input type="hidden" name="class_id" value="<?= e((string) $classId) ?>"><input type="hidden" name="subject_id" value="<?= e((string) $subjectId) ?>"><input type="hidden" name="term_id" value="<?= e((string) $termId) ?>">
        <div class="table-responsive"><table class="table"><thead><tr><th>Student</th><th>Assignment /10</th><th>CA /30</th><th>Exam /60</th></tr></thead><tbody><?php foreach ($students as $student): ?><tr><td><?= e($student['student_code'] . ' - ' . $student['last_name'] . ', ' . $student['first_name']) ?></td><td><input class="form-control score" name="scores[<?= e((string) $student['id']) ?>][assignment]" type="number" min="0" max="10" step="0.01" value="0"></td><td><input class="form-control score" name="scores[<?= e((string) $student['id']) ?>][ca]" type="number" min="0" max="30" step="0.01" value="0"></td><td><input class="form-control score" name="scores[<?= e((string) $student['id']) ?>][exam]" type="number" min="0" max="60" step="0.01" value="0"></td></tr><?php endforeach; ?></tbody></table></div>
        <button class="btn btn-primary" type="submit">Save Grades</button>
    </form><?php endif; ?>
</section>


<section class="toolbar">
    <form class="row g-2" method="get">
        <input type="hidden" name="page" value="grades">
        <div class="col-md-3"><select class="form-select" name="class_id"><option value="">Class</option><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($_GET['class_id'] ?? '', $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><select class="form-select" name="subject_id"><option value="">Subject</option><?php foreach ($subjects as $subject): ?><option value="<?= e((string) $subject['id']) ?>" <?= selected($_GET['subject_id'] ?? '', $subject['id']) ?>><?= e($subject['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><select class="form-select" name="term_id"><option value="">Term</option><?php foreach ($terms as $term): ?><option value="<?= e((string) $term['id']) ?>" <?= selected($_GET['term_id'] ?? '', $term['id']) ?>><?= e($term['session_name'] . ' ' . $term['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><button class="btn btn-outline-primary w-100">Filter</button></div>
    </form>
    <a class="btn btn-primary" href="index.php?page=grades_enter"><i class="bi bi-plus-lg"></i> Grades</a>
</section>
<section class="content-card">
    <div class="table-responsive"><table class="table"><thead><tr><th>Student</th><th>Class</th><th>Subject</th><th>Assignment</th><th>CA</th><th>Exam</th><th>Total</th><th>Grade</th><th>Rank</th></tr></thead><tbody><?php foreach ($grades as $grade): ?><tr><td><?= e($grade['student_code'] . ' - ' . $grade['last_name'] . ', ' . $grade['first_name']) ?></td><td><?= e($grade['class_name']) ?></td><td><?= e($grade['subject_name']) ?></td><td><?= e((string) $grade['assignment_score']) ?></td><td><?= e((string) $grade['ca_score']) ?></td><td><?= e((string) $grade['exam_score']) ?></td><td><?= e((string) $grade['total_score']) ?></td><td><span class="badge text-bg-primary"><?= e($grade['letter_grade']) ?></span></td><td><?= e((string) $grade['rank_position']) ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>


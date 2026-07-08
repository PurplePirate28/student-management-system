<section class="report-actions">
    <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print PDF</button>
    <a class="btn btn-outline-secondary" href="index.php?page=reports">Back</a>
</section>
<section class="report-sheet">
    <header class="report-header">
        <div class="school-logo">SCH</div>
        <div><h2>Demo Private Secondary School</h2><p>Printable Student Report Card</p></div>
    </header>
    <div class="report-meta">
        <div><strong>Student:</strong> <?= e($student['last_name'] . ', ' . $student['first_name']) ?></div>
        <div><strong>ID:</strong> <?= e($student['student_code']) ?></div>
        <div><strong>Term:</strong> <?= e(($term['session_name'] ?? '') . ' ' . ($term['name'] ?? '')) ?></div>
        <div><strong>Generated:</strong> <?= e(date('Y-m-d')) ?></div>
    </div>
    <table class="table table-bordered">
        <thead><tr><th>Subject</th><th>Assignment</th><th>CA</th><th>Exam</th><th>Total</th><th>Grade</th><th>Rank</th></tr></thead>
        <tbody><?php foreach ($grades as $grade): ?><tr><td><?= e($grade['subject_name']) ?></td><td><?= e((string) $grade['assignment_score']) ?></td><td><?= e((string) $grade['ca_score']) ?></td><td><?= e((string) $grade['exam_score']) ?></td><td><?= e((string) $grade['total_score']) ?></td><td><?= e($grade['letter_grade']) ?></td><td><?= e((string) $grade['rank_position']) ?></td></tr><?php endforeach; ?></tbody>
    </table>
    <div class="report-meta">
        <div><strong>Average:</strong> <?= e(number_format($average, 2)) ?></div>
        <div><strong>Overall Grade:</strong> <?= e(grade_letter((float) $average)) ?></div>
        <div><strong>Position:</strong> <?= e((string) $position) ?></div>
        <div><strong>Attendance:</strong> Present <?= e((string) ($attendance['Present'] ?? 0)) ?>, Absent <?= e((string) ($attendance['Absent'] ?? 0)) ?>, Late <?= e((string) ($attendance['Late'] ?? 0)) ?></div>
    </div>
    <form method="post" class="no-print">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Teacher comment</label><textarea class="form-control" name="teacher_comment"><?= e($report['teacher_comment'] ?? '') ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Principal comment</label><textarea class="form-control" name="principal_comment"><?= e($report['principal_comment'] ?? '') ?></textarea></div>
            <div class="col-12"><button class="btn btn-primary">Generate Report Record</button></div>
        </div>
    </form>
    <?php if ($report): ?><div class="comments"><p><strong>Teacher:</strong> <?= e($report['teacher_comment']) ?></p><p><strong>Principal:</strong> <?= e($report['principal_comment']) ?></p></div><?php endif; ?>
    <footer class="signature-grid"><div>Class Teacher Signature</div><div>Principal Signature</div><div>School Stamp</div></footer>
</section>


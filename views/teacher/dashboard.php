<section class="stats-grid">
    <div class="stat-card"><i class="bi bi-diagram-3"></i><span>Assigned Classes</span><strong><?= count($assignments) ?></strong></div>
    <div class="stat-card"><i class="bi bi-check2-square"></i><span>Today Attendance</span><strong><a href="index.php?page=attendance_take">Open</a></strong></div>
    <div class="stat-card"><i class="bi bi-bar-chart"></i><span>Pending Grades</span><strong><a href="index.php?page=grades_enter">Enter</a></strong></div>
</section>
<section class="content-card">
    <h2>Assignments</h2>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Class</th><th>Subject</th></tr></thead>
            <tbody>
            <?php foreach ($assignments as $assignment): ?>
                <tr><td><?= e($assignment['class_name']) ?></td><td><?= e($assignment['subject_name']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>


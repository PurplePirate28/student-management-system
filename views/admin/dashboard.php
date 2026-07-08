<section class="stats-grid">
    <?php foreach ([
        'students' => ['Students', 'bi-people'],
        'teachers' => ['Teachers', 'bi-person-workspace'],
        'classes' => ['Classes', 'bi-diagram-3'],
        'subjects' => ['Subjects', 'bi-journal-bookmark'],
        'attendance_today' => ['Attendance Today', 'bi-check2-square'],
    ] as $key => [$label, $icon]): ?>
        <div class="stat-card">
            <i class="bi <?= e($icon) ?>"></i>
            <span><?= e($label) ?></span>
            <strong><?= e((string) $stats[$key]) ?></strong>
        </div>
    <?php endforeach; ?>
</section>
<section class="content-card">
    <h2>Recent Activity</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Time</th><th>User</th><th>Action</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($activities as $activity): ?>
                <tr><td><?= e($activity['created_at']) ?></td><td><?= e($activity['user_name'] ?? 'System') ?></td><td><?= e($activity['action']) ?></td><td><?= e($activity['ip_address']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>


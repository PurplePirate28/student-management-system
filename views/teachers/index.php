<section class="toolbar">
    <form class="row g-2" method="get">
        <input type="hidden" name="page" value="teachers">
        <div class="col-md-8"><input class="form-control" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search teachers"></div>
        <div class="col-md-4"><button class="btn btn-outline-primary w-100" type="submit">Search</button></div>
    </form>
    <a class="btn btn-primary" href="index.php?page=teacher_form"><i class="bi bi-plus-lg"></i> Teacher</a>
</section>
<section class="content-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Employee</th><th>Name</th><th>Email</th><th>Department</th><th>Phone</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($teachers as $teacher): ?>
                <tr>
                    <td><?= e($teacher['employee_number']) ?></td><td><?= e($teacher['last_name'] . ', ' . $teacher['first_name']) ?></td><td><?= e($teacher['email'] ?? '') ?></td><td><?= e($teacher['department']) ?></td><td><?= e($teacher['phone']) ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="index.php?page=teacher_form&id=<?= e((string) $teacher['id']) ?>"><i class="bi bi-pencil"></i></a><form class="d-inline" method="post" action="index.php?page=teacher_archive"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $teacher['id']) ?>"><button class="btn btn-sm btn-outline-danger confirm" type="submit"><i class="bi bi-archive"></i></button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>


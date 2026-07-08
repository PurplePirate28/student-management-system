<section class="content-card">
    <form class="row g-3" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="col-md-4"><label class="form-label">Admission number</label><input class="form-control" name="admission_number" value="<?= e($student['admission_number'] ?? '') ?>" required></div>
        <div class="col-md-4"><label class="form-label">First name</label><input class="form-control" name="first_name" value="<?= e($student['first_name'] ?? '') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Last name</label><input class="form-control" name="last_name" value="<?= e($student['last_name'] ?? '') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Gender</label><select class="form-select" name="gender"><?php foreach (['Male','Female'] as $g): ?><option <?= selected($student['gender'] ?? '', $g) ?>><?= e($g) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Date of birth</label><input class="form-control" name="dob" type="date" value="<?= e($student['dob'] ?? '') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Class</label><select class="form-select" name="class_id"><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($student['class_id'] ?? '', $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach (['Active','Inactive','Graduated'] as $s): ?><option <?= selected($student['status'] ?? 'Active', $s) ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-4"><label class="form-label">Guardian name</label><input class="form-control" name="guardian_name" value="<?= e($student['guardian_name'] ?? '') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Guardian phone</label><input class="form-control" name="guardian_phone" value="<?= e($student['guardian_phone'] ?? '') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Photo</label><input class="form-control" name="photo" type="file" accept="image/*"></div>
        <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address" required><?= e($student['address'] ?? '') ?></textarea></div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Save Student</button><a class="btn btn-outline-secondary" href="index.php?page=students">Cancel</a></div>
    </form>
</section>


<section class="content-card">
    <form class="row g-3" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="col-md-3"><label class="form-label">Employee number</label><input class="form-control" name="employee_number" value="<?= e($teacher['employee_number'] ?? '') ?>" required></div>
        <div class="col-md-3"><label class="form-label">First name</label><input class="form-control" name="first_name" value="<?= e($teacher['first_name'] ?? '') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Last name</label><input class="form-control" name="last_name" value="<?= e($teacher['last_name'] ?? '') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Email</label><input class="form-control" name="email" type="email" value="" <?= $teacher ? '' : 'required' ?>></div>
        <?php if (!$teacher): ?><div class="col-md-3"><label class="form-label">Initial password</label><input class="form-control" name="password" type="password" value="ChangeMe123" required></div><?php endif; ?>
        <div class="col-md-3"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($teacher['phone'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Qualification</label><input class="form-control" name="qualification" value="<?= e($teacher['qualification'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Department</label><input class="form-control" name="department" value="<?= e($teacher['department'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Photo</label><input class="form-control" name="photo" type="file" accept="image/*"></div>
        <div class="col-12">
            <label class="form-label">Assignments</label>
            <div id="assignmentRows">
                <?php $rows = $assignments ?: [['class_id' => '', 'subject_id' => '']]; foreach ($rows as $assignment): ?>
                    <div class="row g-2 assignment-row mb-2">
                        <div class="col-md-5"><select class="form-select" name="assignment_class_id[]"><option value="">Class</option><?php foreach ($classes as $class): ?><option value="<?= e((string) $class['id']) ?>" <?= selected($assignment['class_id'] ?? '', $class['id']) ?>><?= e($class['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-5"><select class="form-select" name="assignment_subject_id[]"><option value="">Subject</option><?php foreach ($subjects as $subject): ?><option value="<?= e((string) $subject['id']) ?>" <?= selected($assignment['subject_id'] ?? '', $subject['id']) ?>><?= e($subject['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-2"><button class="btn btn-outline-danger remove-row" type="button"><i class="bi bi-x-lg"></i></button></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-outline-secondary btn-sm" id="addAssignment" type="button"><i class="bi bi-plus-lg"></i> Assignment</button>
        </div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Save Teacher</button><a class="btn btn-outline-secondary" href="index.php?page=teachers">Cancel</a></div>
    </form>
</section>


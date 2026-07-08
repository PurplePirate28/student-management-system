<section class="content-card narrow">
    <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Current password</label>
            <input class="form-control" name="current_password" type="password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">New password</label>
            <input class="form-control" name="new_password" type="password" minlength="8" required>
        </div>
        <button class="btn btn-primary" type="submit">Change Password</button>
    </form>
</section>


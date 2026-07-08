<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body class="auth-page">
<main class="auth-card">
    <h1 class="h4">Password Recovery</h1>
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" id="email" name="email" type="email" required>
        <button class="btn btn-primary w-100" type="submit">Request Reset</button>
        <a class="small d-inline-block mt-3" href="login.php">Back to login</a>
    </form>
</main>
</body>
</html>


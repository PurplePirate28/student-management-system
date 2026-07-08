<?php $user = current_user(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark">SMS</span>
            <span><?= e(APP_NAME) ?></span>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <?php if (is_admin()): ?>
                <a class="nav-link" href="index.php?page=students"><i class="bi bi-people"></i> Students</a>
                <a class="nav-link" href="index.php?page=teachers"><i class="bi bi-person-workspace"></i> Teachers</a>
                <a class="nav-link" href="index.php?page=classes"><i class="bi bi-diagram-3"></i> Classes</a>
                <a class="nav-link" href="index.php?page=subjects"><i class="bi bi-journal-bookmark"></i> Subjects</a>
                <a class="nav-link" href="index.php?page=academic"><i class="bi bi-calendar3"></i> Sessions</a>
            <?php endif; ?>
            <a class="nav-link" href="index.php?page=attendance"><i class="bi bi-check2-square"></i> Attendance</a>
            <a class="nav-link" href="index.php?page=grades"><i class="bi bi-bar-chart"></i> Grades</a>
            <a class="nav-link" href="index.php?page=reports"><i class="bi bi-file-earmark-text"></i> Reports</a>
            <?php if (is_admin()): ?>
                <a class="nav-link" href="index.php?page=backups"><i class="bi bi-database"></i> Backups</a>
            <?php endif; ?>
        </nav>
    </aside>
    <main class="main">
        <header class="topbar">
            <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
            <div>
                <h1><?= e($title ?? 'Dashboard') ?></h1>
                <p><?= e($user['name'] ?? '') ?> · <?= e(ucfirst($user['role'] ?? '')) ?></p>
            </div>
            <div class="ms-auto d-flex gap-2">
                <a class="btn btn-outline-secondary btn-sm" href="index.php?page=change_password"><i class="bi bi-key"></i></a>
                <a class="btn btn-primary btn-sm" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </header>
        <?php if ($message = flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert"><?= e($message) ?><button class="btn-close" data-bs-dismiss="alert" type="button"></button></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert"><?= e($message) ?><button class="btn-close" data-bs-dismiss="alert" type="button"></button></div>
        <?php endif; ?>


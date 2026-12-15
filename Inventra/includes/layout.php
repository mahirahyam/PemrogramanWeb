<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventra | <?= e($nav[$page] ?? 'Login') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php if ($page === 'login'): ?>
<div class="login-wrap">
    <main class="login-card">
        <div class="brand">▣ Inventra</div>
        <h1>Selamat datang.</h1>
        <p class="muted">Masuk untuk mengelola inventaris.</p>
<?php else: ?>
<div class="shell">
    <aside>
        <div class="brand">▣ Inventra<span>WORKSPACE / INVENTORY</span></div>
        <nav>
            <?php foreach ($nav as $key => $name): ?>
                <a class="<?= $page === $key ? 'active' : '' ?>" href="?page=<?= $key ?>"><?= e($name) ?></a>
            <?php endforeach ?>
        </nav>
        <form method="post">
            <?php csrf() ?>
            <button class="logout" name="action" value="logout">Keluar ↗</button>
        </form>
    </aside>
    <main class="workspace">
        <header>
            <div>
                <div class="eyebrow">INVENTRA / <?= e(strtoupper($page)) ?></div>
                <h1><?= e($nav[$page]) ?></h1>
            </div>
            <div class="avatar"><?= e(strtoupper(substr($_SESSION['user'], 0, 1))) ?></div>
        </header>
<?php endif ?>
        <?php if ($flash): ?>
            <div role="alert" class="alert alert-<?= e($flash[1]) ?>"><?= e($flash[0]) ?></div>
        <?php endif ?>
        <?php require __DIR__ . "/../pages/$view.php" ?>
    </main>
</div>
<script src="assets/app.js"></script>
</body>
</html>

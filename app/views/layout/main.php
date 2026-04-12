<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle ?? 'SisAluguel') ?> | SisAluguel</title>
    <link rel="shortcut icon" href="<?= asset('favicon.ico') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="layout-app">

<?php include APP_PATH . '/views/layout/sidebar.php'; ?>

<div class="main-wrapper">
    <?php include APP_PATH . '/views/layout/topbar.php'; ?>

    <main class="page-content">

        <?php $flash = \Core\Session::getFlash(); if ($flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?> alert-dismissible" role="alert">
            <span><?= $flash['message'] ?></span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
        <?php endif; ?>

        <?php include $contentView; ?>

    </main>

    <footer class="page-footer">
        <span>© <?= date('Y') ?> SisAluguel — Todos os direitos reservados</span>
    </footer>
</div>

<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Erro <?= h($code ?? 500) ?> — SisAluguel</title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<style>
.error-page{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--gray-50)}
.error-box{text-align:center;max-width:480px;padding:2rem}
.error-code{font-size:6rem;font-weight:800;color:var(--primary);line-height:1}
.error-msg{font-size:1.25rem;color:var(--gray-800);margin:1rem 0}
.error-sub{color:var(--gray-500);margin-bottom:2rem}
</style>
</head>
<body>
<div class="error-page">
    <div class="error-box">
        <div class="error-code"><?= h($code ?? 500) ?></div>
        <div class="error-msg"><?= h($title ?? 'Ocorreu um erro') ?></div>
        <p class="error-sub"><?= h($message ?? 'Algo deu errado. Tente novamente.') ?></p>
        <a href="/dashboard" class="btn btn-primary">← Voltar ao painel</a>
    </div>
</div>
</body>
</html>

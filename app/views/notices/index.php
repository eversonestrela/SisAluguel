<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title">Avisos</h1>
    <?php if (Auth::isAdmin()): ?>
    <a href="/notices/create" class="btn btn-primary">+ Novo Aviso</a>
    <?php endif; ?>
</div>

<div class="notices-list">
<?php if (empty($notices)): ?>
<div class="empty-state">
    <div class="empty-icon">📢</div>
    <p>Nenhum aviso publicado.</p>
</div>
<?php else: ?>
<?php foreach ($notices as $n): ?>
<div class="notice-card card">
    <div class="notice-header">
        <div>
            <h3 class="notice-title"><?= h($n['title']) ?></h3>
            <div class="notice-meta">
                <span>Por <?= h($n['author_name'] ?? 'Sistema') ?></span>
                <span>·</span>
                <span><?= dateBR($n['created_at']) ?></span>
                <span>·</span>
                <span class="badge badge-<?= match($n['target']){'owners'=>'info','tenants'=>'warning',default=>'primary'} ?>">
                    <?= match($n['target']){'owners'=>'Proprietários','tenants'=>'Inquilinos',default=>'Todos'} ?>
                </span>
            </div>
        </div>
        <?php if (Auth::isAdmin()): ?>
        <div class="action-btns">
            <a href="/notices/<?= $n['id'] ?>/edit" class="btn btn-xs btn-outline">Editar</a>
            <form method="POST" action="/notices/<?= $n['id'] ?>/delete" style="display:inline"
                  onsubmit="return confirm('Remover aviso?')">
                <?= csrf_input() ?>
                <button type="submit" class="btn btn-xs btn-danger">Remover</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
    <div class="notice-body">
        <?= nl2br(h($n['content'])) ?>
    </div>
</div>
<?php endforeach; ?>
<?php include APP_PATH . '/views/layout/pagination.php'; ?>
<?php endif; ?>
</div>

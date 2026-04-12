<?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
<div class="pagination-wrapper">
    <div class="pagination-info">
        Mostrando <?= $pagination['from'] ?> – <?= $pagination['to'] ?> de <?= $pagination['total'] ?> registros
    </div>
    <nav class="pagination">
        <?php if ($pagination['current_page'] > 1): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1])) ?>"
           class="page-item">‹</a>
        <?php else: ?>
        <span class="page-item disabled">‹</span>
        <?php endif; ?>

        <?php for ($p = max(1, $pagination['current_page'] - 2); $p <= min($pagination['total_pages'], $pagination['current_page'] + 2); $p++): ?>
        <?php if ($p === $pagination['current_page']): ?>
        <span class="page-item active"><?= $p ?></span>
        <?php else: ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>" class="page-item"><?= $p ?></a>
        <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1])) ?>"
           class="page-item">›</a>
        <?php else: ?>
        <span class="page-item disabled">›</span>
        <?php endif; ?>
    </nav>
</div>
<?php endif; ?>

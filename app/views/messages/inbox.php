<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title"><?= h($pageTitle) ?></h1>
    <a href="/messages/compose" class="btn btn-primary">+ Nova Mensagem</a>
</div>

<!-- Tabs -->
<div class="tabs mb-4">
    <a href="/messages"      class="tab <?= $tab==='inbox'?'active':''?>">Recebidas <?php $u = (new \Repositories\MessageRepository())->countUnread(Auth::id()); if($u): ?><span class="badge badge-danger"><?= $u ?></span><?php endif; ?></a>
    <a href="/messages/sent" class="tab <?= $tab==='sent' ?'active':''?>">Enviadas</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($messages)): ?>
        <div class="empty-state">
            <div class="empty-icon">✉️</div>
            <p>Nenhuma mensagem encontrada.</p>
        </div>
        <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th></th>
                    <th><?= $tab==='inbox'?'De':'Para' ?></th>
                    <th>Assunto</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $m): ?>
            <?php $isUnread = $tab==='inbox' && empty($m['read_at']); ?>
            <tr class="<?= $isUnread?'row-unread':'' ?>">
                <td>
                    <?php if ($isUnread): ?>
                    <span class="badge badge-primary" style="font-size:0.6rem">Novo</span>
                    <?php endif; ?>
                </td>
                <td class="<?= $isUnread?'font-medium':'' ?>"><?= h($tab==='inbox' ? ($m['sender_name']??'—') : ($m['receiver_name']??'—')) ?></td>
                <td class="<?= $isUnread?'font-medium':'' ?>"><?= h($m['subject']) ?></td>
                <td class="text-sm text-muted"><?= dateBR($m['created_at']) ?></td>
                <td>
                    <a href="/messages/<?= $m['id'] ?>" class="btn btn-xs btn-outline">Abrir</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php include APP_PATH . '/views/layout/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>

<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title"><?= h($message['subject']) ?></h1>
    <div class="action-btns">
        <a href="/messages" class="btn btn-outline">← Voltar</a>
        <a href="/messages/compose?to=<?= $message['sender_id'] ?>" class="btn btn-primary">↩ Responder</a>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header">
        <div class="message-meta">
            <div>
                <span class="font-medium">De: </span><?= h($message['sender_name']) ?>
                <span class="badge badge-secondary ml-2"><?= match($message['sender_role']??''){
                    'admin'=>'Admin','owner'=>'Proprietário','tenant'=>'Inquilino',default=>''
                } ?></span>
            </div>
            <div class="mt-1">
                <span class="font-medium">Para: </span><?= h($message['receiver_name']) ?>
            </div>
            <div class="text-sm text-muted mt-1">
                Enviado em: <?= dateBR($message['created_at']) ?>
                <?php if ($message['read_at']): ?>
                · Lido em: <?= dateBR($message['read_at']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="message-body">
            <?= nl2br(h($message['body'])) ?>
        </div>
    </div>
    <div class="card-footer">
        <a href="/messages/compose?to=<?= $message['sender_id'] ?>" class="btn btn-primary">↩ Responder</a>
        <a href="/messages" class="btn btn-outline ml-2">Voltar</a>
    </div>
</div>

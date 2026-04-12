<?php use Core\Auth;
$priorityMap = ['urgent'=>['🔴 Urgente','danger'],'high'=>['🟠 Alta','warning'],'medium'=>['🟡 Média','info'],'low'=>['🟢 Baixa','success']];
[$priorityLabel,$priorityColor] = $priorityMap[$maintenance['priority']] ?? ['—','secondary'];
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Chamado #<?= $maintenance['id'] ?></h1>
        <p class="text-muted"><?= h($maintenance['property_title'] ?? '—') ?></p>
    </div>
    <div class="action-btns">
        <?= statusBadge($maintenance['status'],'maintenance') ?>
        <a href="/maintenances" class="btn btn-outline">← Voltar</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><?= h($maintenance['title']) ?></h3></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item"><span class="detail-label">Categoria</span><span><?= match($maintenance['category']??'other'){
                        'electrical'=>'Elétrica','hydraulic'=>'Hidráulica',
                        'structural'=>'Estrutural','painting'=>'Pintura',
                        'locksmith'=>'Fechadura',default=>'Outros'
                    } ?></span></div>
                    <div class="detail-item"><span class="detail-label">Prioridade</span><span class="badge badge-<?= $priorityColor ?>"><?= $priorityLabel ?></span></div>
                    <div class="detail-item"><span class="detail-label">Solicitante</span><span><?= h($maintenance['tenant_name']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Imóvel</span><span><?= h($maintenance['property_title']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Abertura</span><span><?= dateBR($maintenance['created_at']) ?></span></div>
                    <?php if ($maintenance['completed_at']): ?>
                    <div class="detail-item"><span class="detail-label">Conclusão</span><span><?= dateBR($maintenance['completed_at']) ?></span></div>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <p class="form-label">Descrição do Problema</p>
                    <div class="description-box"><?= nl2br(h($maintenance['description'])) ?></div>
                </div>

                <?php if (!empty($maintenance['admin_notes'])): ?>
                <div class="mt-4">
                    <p class="form-label">Observações Administrativas</p>
                    <div class="description-box description-box-info"><?= nl2br(h($maintenance['admin_notes'])) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <?php if (Auth::isAdmin()): ?>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Atualizar Status</h3></div>
            <form method="POST" action="/maintenances/<?= $maintenance['id'] ?>/status">
                <?= csrf_input() ?>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="open"       <?= $maintenance['status']==='open'       ?'selected':''?>>Aberto</option>
                            <option value="in_progress"<?= $maintenance['status']==='in_progress'?'selected':''?>>Em Andamento</option>
                            <option value="completed"  <?= $maintenance['status']==='completed'  ?'selected':''?>>Concluído</option>
                            <option value="cancelled"  <?= $maintenance['status']==='cancelled'  ?'selected':''?>>Cancelado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Observações</label>
                        <textarea name="admin_notes" class="form-control" rows="4"
                                  placeholder="Notas sobre o atendimento..."><?= h($maintenance['admin_notes'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Atualizar</button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="card mt-4">
            <div class="card-header"><h3 class="card-title">Contato</h3></div>
            <div class="card-body">
                <p class="font-medium"><?= h($maintenance['tenant_name']) ?></p>
                <p class="text-sm text-muted"><?= h($maintenance['tenant_email'] ?? '—') ?></p>
                <p class="text-sm"><?= h($maintenance['tenant_phone'] ?? '—') ?></p>
                <?php if (!Auth::isTenant()): ?>
                <a href="/messages/compose/<?= $maintenance['tenant_id'] ?>" class="btn btn-outline btn-block mt-2">
                    Enviar Mensagem
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

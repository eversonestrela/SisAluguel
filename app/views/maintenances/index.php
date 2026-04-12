<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title">Manutenções</h1>
    <?php if (Auth::isTenant()): ?>
    <a href="/maintenances/create" class="btn btn-primary">+ Abrir Chamado</a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card filter-card">
    <form method="GET" action="/maintenances" class="filter-form">
        <div class="filter-row">
            <input type="text" name="search" class="form-control" placeholder="Buscar..." value="<?= h($filters['search']??'') ?>">
            <select name="status" class="form-control">
                <option value="">Todos os status</option>
                <option value="open"       <?= ($filters['status']??'')==='open'       ?'selected':''?>>Aberto</option>
                <option value="in_progress"<?= ($filters['status']??'')==='in_progress'?'selected':''?>>Em Andamento</option>
                <option value="completed"  <?= ($filters['status']??'')==='completed'  ?'selected':''?>>Concluído</option>
                <option value="cancelled"  <?= ($filters['status']??'')==='cancelled'  ?'selected':''?>>Cancelado</option>
            </select>
            <select name="priority" class="form-control">
                <option value="">Todas as prioridades</option>
                <option value="urgent"<?= ($filters['priority']??'')==='urgent'?'selected':''?>>🔴 Urgente</option>
                <option value="high"  <?= ($filters['priority']??'')==='high'  ?'selected':''?>>🟠 Alta</option>
                <option value="medium"<?= ($filters['priority']??'')==='medium'?'selected':''?>>🟡 Média</option>
                <option value="low"   <?= ($filters['priority']??'')==='low'   ?'selected':''?>>🟢 Baixa</option>
            </select>
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="/maintenances" class="btn btn-outline">Limpar</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($maintenances)): ?>
        <div class="empty-state">
            <div class="empty-icon">🔧</div>
            <p>Nenhum chamado encontrado.</p>
            <?php if (Auth::isTenant()): ?>
            <a href="/maintenances/create" class="btn btn-primary">Abrir Chamado</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Imóvel</th>
                    <?php if (!Auth::isTenant()): ?><th>Solicitante</th><?php endif; ?>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Abertura</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($maintenances as $m): ?>
            <?php
            $priorityMap = ['urgent'=>['🔴','danger'],'high'=>['🟠','warning'],'medium'=>['🟡','info'],'low'=>['🟢','success']];
            [$icon,$color] = $priorityMap[$m['priority']] ?? ['⚪','secondary'];
            ?>
            <tr>
                <td class="text-muted"><?= $m['id'] ?></td>
                <td>
                    <div class="font-medium"><?= h($m['title']) ?></div>
                    <div class="text-xs text-muted"><?= match($m['category']){
                        'electrical'=>'Elétrica','hydraulic'=>'Hidráulica',
                        'structural'=>'Estrutural','painting'=>'Pintura',
                        'locksmith'=>'Fechadura',default=>'Outros'
                    } ?></div>
                </td>
                <td><?= h($m['property_title'] ?? '—') ?></td>
                <?php if (!Auth::isTenant()): ?><td><?= h($m['tenant_name'] ?? '—') ?></td><?php endif; ?>
                <td><span class="badge badge-<?= $color ?>"><?= $icon ?> <?= ucfirst($m['priority']) ?></span></td>
                <td><?= statusBadge($m['status'],'maintenance') ?></td>
                <td class="text-sm"><?= dateBR($m['created_at']) ?></td>
                <td>
                    <a href="/maintenances/<?= $m['id'] ?>" class="btn btn-xs btn-outline">Ver</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php include APP_PATH . '/views/layout/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>

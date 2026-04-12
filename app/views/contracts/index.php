<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title">Contratos</h1>
    <?php if (Auth::isAdmin()): ?>
    <a href="/contracts/create" class="btn btn-primary">+ Novo Contrato</a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card filter-card">
    <form method="GET" action="/contracts" class="filter-form">
        <div class="filter-row">
            <input type="text" name="search" class="form-control" placeholder="Buscar por imóvel, proprietário, inquilino..." value="<?= h($filters['search'] ?? '') ?>">
            <select name="status" class="form-control">
                <option value="">Todos os status</option>
                <option value="active"    <?= ($filters['status']??'')==='active'    ?'selected':''?>>Ativo</option>
                <option value="pending"   <?= ($filters['status']??'')==='pending'   ?'selected':''?>>Pendente</option>
                <option value="expired"   <?= ($filters['status']??'')==='expired'   ?'selected':''?>>Expirado</option>
                <option value="cancelled" <?= ($filters['status']??'')==='cancelled' ?'selected':''?>>Cancelado</option>
            </select>
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="/contracts" class="btn btn-outline">Limpar</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($contracts)): ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <p>Nenhum contrato encontrado.</p>
        </div>
        <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Imóvel</th>
                    <th>Inquilino</th>
                    <?php if (!Auth::isTenant()): ?><th>Proprietário</th><?php endif; ?>
                    <th>Período</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($contracts as $c): ?>
            <tr>
                <td class="text-muted"><?= $c['id'] ?></td>
                <td>
                    <div class="font-medium"><?= h($c['property_title']) ?></div>
                    <div class="text-xs text-muted"><?= h($c['property_city'] ?? '') ?></div>
                </td>
                <td><?= h($c['tenant_name']) ?></td>
                <?php if (!Auth::isTenant()): ?><td><?= h($c['owner_name']) ?></td><?php endif; ?>
                <td class="text-sm">
                    <?= dateBR($c['start_date']) ?> – <?= dateBR($c['end_date']) ?>
                </td>
                <td class="font-medium"><?= money($c['rent_value']) ?></td>
                <td><?= statusBadge($c['status'],'contract') ?></td>
                <td>
                    <div class="action-btns">
                        <a href="/contracts/<?= $c['id'] ?>" class="btn btn-xs btn-outline">Ver</a>
                        <?php if (Auth::isAdmin() && $c['status'] === 'active'): ?>
                        <form method="POST" action="/contracts/<?= $c['id'] ?>/cancel" style="display:inline"
                              onsubmit="return confirm('Cancelar este contrato?')">
                            <?= csrf_input() ?>
                            <button type="submit" class="btn btn-xs btn-danger">Cancelar</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php include APP_PATH . '/views/layout/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>

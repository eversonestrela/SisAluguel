<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title">Imóveis</h1>
    <?php if (Auth::hasRole('admin','owner')): ?>
    <a href="/properties/create" class="btn btn-primary">
        + Novo Imóvel
    </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card filter-card">
    <form method="GET" action="/properties" class="filter-form">
        <div class="filter-row">
            <div class="form-group">
                <input type="text" name="search" class="form-control" placeholder="Buscar por título, endereço..." value="<?= h($filters['search'] ?? '') ?>">
            </div>
            <div class="form-group">
                <select name="status" class="form-control">
                    <option value="">Todos os status</option>
                    <option value="available"   <?= ($filters['status']??'')==='available'   ?'selected':''?>>Disponível</option>
                    <option value="rented"      <?= ($filters['status']??'')==='rented'      ?'selected':''?>>Alugado</option>
                    <option value="maintenance" <?= ($filters['status']??'')==='maintenance' ?'selected':''?>>Manutenção</option>
                    <option value="inactive"    <?= ($filters['status']??'')==='inactive'    ?'selected':''?>>Inativo</option>
                </select>
            </div>
            <div class="form-group">
                <select name="type" class="form-control">
                    <option value="">Todos os tipos</option>
                    <option value="apartment"  <?= ($filters['type']??'')==='apartment'  ?'selected':''?>>Apartamento</option>
                    <option value="house"      <?= ($filters['type']??'')==='house'      ?'selected':''?>>Casa</option>
                    <option value="commercial" <?= ($filters['type']??'')==='commercial' ?'selected':''?>>Comercial</option>
                    <option value="land"       <?= ($filters['type']??'')==='land'       ?'selected':''?>>Terreno</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="/properties" class="btn btn-outline">Limpar</a>
            </div>
        </div>
    </form>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($properties)): ?>
        <div class="empty-state">
            <div class="empty-icon">🏠</div>
            <p>Nenhum imóvel encontrado.</p>
            <?php if (Auth::hasRole('admin','owner')): ?>
            <a href="/properties/create" class="btn btn-primary">Cadastrar Imóvel</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Imóvel</th>
                    <th>Endereço</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                    <?php if (Auth::isAdmin()): ?><th>Proprietário</th><?php endif; ?>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($properties as $p): ?>
            <tr>
                <td class="text-muted"><?= $p['id'] ?></td>
                <td>
                    <div class="font-medium"><?= h($p['title']) ?></div>
                    <div class="text-xs text-muted">
                        <?= $p['bedrooms'] ?> qto · <?= $p['bathrooms'] ?> bnh · <?= $p['area'] ? $p['area'].'m²' : '—' ?>
                    </div>
                </td>
                <td class="text-sm"><?= h($p['address']) ?>, <?= h($p['city']) ?>/<?= h($p['state']) ?></td>
                <td><?= match($p['type']){
                    'apartment'=>'Apartamento','house'=>'Casa',
                    'commercial'=>'Comercial','land'=>'Terreno',default=>ucfirst($p['type'])
                } ?></td>
                <td class="text-nowrap font-medium"><?= money($p['rent_value']) ?></td>
                <?php if (Auth::isAdmin()): ?>
                <td><?= h($p['owner_name'] ?? '—') ?></td>
                <?php endif; ?>
                <td><?= statusBadge($p['status'], 'property') ?></td>
                <td>
                    <div class="action-btns">
                        <a href="/properties/<?= $p['id'] ?>" class="btn btn-xs btn-outline">Ver</a>
                        <?php if (Auth::hasRole('admin','owner')): ?>
                        <a href="/properties/<?= $p['id'] ?>/edit" class="btn btn-xs btn-primary">Editar</a>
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

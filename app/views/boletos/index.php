<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title">Boletos</h1>
    <?php if (Auth::isAdmin()): ?>
    <a href="/boletos/create" class="btn btn-primary">+ Gerar Boleto</a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card filter-card">
    <form method="GET" action="/boletos" class="filter-form">
        <div class="filter-row">
            <select name="status" class="form-control">
                <option value="">Todos os status</option>
                <option value="pending"   <?= ($filters['status']??'')==='pending'   ?'selected':''?>>Pendente</option>
                <option value="paid"      <?= ($filters['status']??'')==='paid'      ?'selected':''?>>Pago</option>
                <option value="overdue"   <?= ($filters['status']??'')==='overdue'   ?'selected':''?>>Vencido</option>
                <option value="cancelled" <?= ($filters['status']??'')==='cancelled' ?'selected':''?>>Cancelado</option>
            </select>
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="/boletos" class="btn btn-outline">Limpar</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($boletos)): ?>
        <div class="empty-state">
            <div class="empty-icon">💳</div>
            <p>Nenhum boleto encontrado.</p>
            <?php if (Auth::isAdmin()): ?>
            <a href="/boletos/create" class="btn btn-primary">Gerar Boleto</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Referência</th>
                    <th>Imóvel</th>
                    <?php if (!Auth::isTenant()): ?><th>Inquilino</th><?php endif; ?>
                    <th>Vencimento</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($boletos as $b): ?>
            <tr class="<?= $b['status']==='overdue'?'row-danger':($b['status']==='paid'?'row-success':'') ?>">
                <td class="text-muted"><?= $b['id'] ?></td>
                <td class="font-medium"><?= monthBR($b['reference_month']) ?></td>
                <td><?= h($b['property_title'] ?? '—') ?></td>
                <?php if (!Auth::isTenant()): ?><td><?= h($b['tenant_name'] ?? '—') ?></td><?php endif; ?>
                <td><?= dateBR($b['due_date']) ?></td>
                <td class="font-medium"><?= money($b['total_value']) ?></td>
                <td><?= statusBadge($b['status'],'boleto') ?></td>
                <td>
                    <div class="action-btns">
                        <a href="/boletos/<?= $b['id'] ?>" class="btn btn-xs btn-outline">Ver</a>
                        <?php if (in_array($b['status'],['pending','overdue']) && (Auth::isAdmin() || (Auth::isTenant() && (int)$b['tenant_id']===Auth::id()))): ?>
                        <button type="button" class="btn btn-xs btn-success"
                                onclick="openPayModal(<?= $b['id'] ?>)">
                            Marcar Pago
                        </button>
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

<!-- Pay Modal -->
<div class="modal" id="payModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Confirmar Pagamento</h4>
                <button type="button" class="modal-close" onclick="closeModal('payModal')">×</button>
            </div>
            <form method="POST" id="payForm">
                <?= csrf_input() ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label required">Data do Pagamento</label>
                        <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                    <p class="text-sm text-muted">Multas e juros serão calculados automaticamente se o pagamento for após o vencimento.</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Confirmar</button>
                    <button type="button" class="btn btn-outline" onclick="closeModal('payModal')">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openPayModal(id) {
    document.getElementById('payForm').action = '/boletos/' + id + '/pay';
    openModal('payModal');
}
</script>

<?php use Core\Auth; ?>
<?php $role = Auth::role(); ?>

<?php if ($role === 'tenant'): ?>
<?php
$contract   = $stats['contract']    ?? null;
$nextBoleto = $stats['next_boleto'] ?? null;
?>

<!-- Tenant Hero: Property & Contract -->
<div class="card mb-4" style="border-left:4px solid var(--primary)">
    <div class="card-body" style="display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap">
        <div style="font-size:2.5rem;line-height:1">🏠</div>
        <div style="flex:1;min-width:0">
            <?php if ($contract): ?>
            <div style="font-size:1.125rem;font-weight:600"><?= h($contract['property_title'] ?? '—') ?></div>
            <div class="text-muted text-sm"><?= h($contract['property_address'] ?? '') ?></div>
            <div class="text-xs text-muted mt-1">
                Contrato: <?= dateBR($contract['start_date'] ?? null) ?> até <?= dateBR($contract['end_date'] ?? null) ?>
                &nbsp;·&nbsp; Aluguel: <strong><?= money((float)($contract['rent_value'] ?? 0)) ?></strong>
            </div>
            <?php else: ?>
            <div class="text-muted">Nenhum contrato ativo no momento.</div>
            <?php endif; ?>
        </div>
        <a href="/contracts" class="btn btn-outline btn-sm">Ver Contrato</a>
    </div>
</div>

<!-- Tenant Action Cards -->
<div class="stats-grid mb-4">

    <!-- Pay Rent CTA -->
    <?php if ($nextBoleto): ?>
    <?php $isOverdue = $nextBoleto['status'] === 'overdue'; ?>
    <a href="/boletos/<?= $nextBoleto['id'] ?>"
       class="stat-card <?= $isOverdue ? 'stat-card-red' : 'stat-card-yellow' ?>"
       style="text-decoration:none;cursor:pointer">
        <div class="stat-icon"><?= $isOverdue ? '⚠️' : '💳' ?></div>
        <div class="stat-body">
            <div class="stat-value"><?= money((float)$nextBoleto['total_value']) ?></div>
            <div class="stat-label">
                <?= $isOverdue ? 'Boleto Vencido' : 'Pagar Aluguel' ?>
                &nbsp;·&nbsp; <?= monthBR($nextBoleto['reference_month']) ?>
            </div>
            <div class="text-xs mt-1" style="opacity:.8">
                Vence <?= dateBR($nextBoleto['due_date']) ?> &nbsp;→ Ver boleto
            </div>
        </div>
    </a>
    <?php else: ?>
    <div class="stat-card stat-card-green">
        <div class="stat-icon">✅</div>
        <div class="stat-body">
            <div class="stat-value">Em dia</div>
            <div class="stat-label">Sem boletos pendentes</div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Open Maintenance -->
    <a href="/maintenances/create" class="stat-card stat-card-blue" style="text-decoration:none;cursor:pointer">
        <div class="stat-icon">🔧</div>
        <div class="stat-body">
            <div class="stat-value">Abrir Chamado</div>
            <div class="stat-label"><?= $stats['maintenances_open'] ?? 0 ?> chamado(s) em aberto</div>
        </div>
    </a>

    <!-- Messages -->
    <?php $unread = $stats['unread_messages'] ?? 0; ?>
    <a href="<?= $unread ? '/messages' : '/messages/compose' ?>" class="stat-card stat-card-orange" style="text-decoration:none;cursor:pointer">
        <div class="stat-icon">✉️</div>
        <div class="stat-body">
            <div class="stat-value">Mensagem</div>
            <div class="stat-label">
                <?= $unread ? "{$unread} não lida(s)" : 'Enviar mensagem' ?>
            </div>
        </div>
    </a>

    <!-- All Boletos -->
    <a href="/boletos" class="stat-card" style="text-decoration:none;cursor:pointer">
        <div class="stat-icon">📄</div>
        <div class="stat-body">
            <div class="stat-value"><?= ($stats['boletos_pending'] ?? 0) + ($stats['boletos_overdue'] ?? 0) ?></div>
            <div class="stat-label">Boleto(s) a pagar</div>
        </div>
    </a>

</div>

<?php else: ?>
<!-- Stat Cards (admin / owner) -->
<div class="stats-grid">
<?php if ($role === 'admin'): ?>
    <div class="stat-card stat-card-blue">
        <div class="stat-icon">💰</div>
        <div class="stat-body">
            <div class="stat-value"><?= money($stats['total_received'] ?? 0) ?></div>
            <div class="stat-label">Total Recebido</div>
        </div>
    </div>
    <div class="stat-card stat-card-green">
        <div class="stat-icon">📋</div>
        <div class="stat-body">
            <div class="stat-value"><?= $stats['contracts_active'] ?? 0 ?></div>
            <div class="stat-label">Contratos Ativos</div>
        </div>
    </div>
    <div class="stat-card stat-card-yellow">
        <div class="stat-icon">💳</div>
        <div class="stat-body">
            <div class="stat-value"><?= $stats['boletos_pending'] ?? 0 ?></div>
            <div class="stat-label">Boletos em Aberto</div>
        </div>
    </div>
    <div class="stat-card stat-card-red">
        <div class="stat-icon">🔧</div>
        <div class="stat-body">
            <div class="stat-value"><?= $stats['maintenances_open'] ?? 0 ?></div>
            <div class="stat-label">Manutenções Pendentes</div>
        </div>
    </div>
<?php elseif ($role === 'owner'): ?>
    <div class="stat-card stat-card-blue">
        <div class="stat-icon">💰</div>
        <div class="stat-body">
            <div class="stat-value"><?= money($stats['total_received'] ?? 0) ?></div>
            <div class="stat-label">Total Recebido</div>
        </div>
    </div>
    <div class="stat-card stat-card-green">
        <div class="stat-icon">📋</div>
        <div class="stat-body">
            <div class="stat-value"><?= $stats['contracts_active'] ?? 0 ?></div>
            <div class="stat-label">Contratos Ativos</div>
        </div>
    </div>
    <div class="stat-card stat-card-yellow">
        <div class="stat-icon">💳</div>
        <div class="stat-body">
            <div class="stat-value"><?= $stats['boletos_pending'] ?? 0 ?></div>
            <div class="stat-label">Boletos Pendentes</div>
        </div>
    </div>
    <div class="stat-card stat-card-red">
        <div class="stat-icon">🔧</div>
        <div class="stat-body">
            <div class="stat-value"><?= $stats['maintenances_open'] ?? 0 ?></div>
            <div class="stat-label">Manutenções</div>
        </div>
    </div>
<?php endif; ?>
</div><!-- /stats-grid -->
<?php endif; ?>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-8">

        <!-- Recent Boletos -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Boletos Recentes</h3>
                <a href="/boletos" class="btn btn-sm btn-outline">Ver todos</a>
            </div>
            <div class="card-body p-0">
                <?php $recentBoletos = $stats['recent_boletos'] ?? []; ?>
                <?php if ($recentBoletos): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Referência</th>
                            <th class="col-hide-mobile">Imóvel</th>
                            <th>Vencimento</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentBoletos as $b): ?>
                        <tr>
                            <td><?= monthBR($b['reference_month']) ?></td>
                            <td class="col-hide-mobile text-truncate"><?= h($b['property_title'] ?? '—') ?></td>
                            <td><?= dateBR($b['due_date']) ?></td>
                            <td><?= money($b['total_value']) ?></td>
                            <td><?= statusBadge($b['status'], 'boleto') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">Nenhum boleto encontrado.</div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
        <!-- Monthly Chart -->
        <div class="card mt-4">
            <div class="card-header"><h3 class="card-title">Receita Mensal</h3></div>
            <div class="card-body">
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <div class="col-md-4">

        <!-- Quick Actions Card -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ações Rápidas</h3></div>
            <div class="card-body">
                <div class="quick-actions">
                    <?php if ($role === 'admin'): ?>
                    <a href="/contracts/create" class="quick-action-btn">
                        <span>📋</span> Novo Contrato
                    </a>
                    <a href="/properties/create" class="quick-action-btn">
                        <span>🏠</span> Novo Imóvel
                    </a>
                    <a href="/boletos/create" class="quick-action-btn">
                        <span>💳</span> Gerar Boleto
                    </a>
                    <a href="/users/create" class="quick-action-btn">
                        <span>👥</span> Novo Usuário
                    </a>
                    <?php elseif ($role === 'owner'): ?>
                    <a href="/properties/create" class="quick-action-btn">
                        <span>🏠</span> Novo Imóvel
                    </a>
                    <a href="/messages/compose" class="quick-action-btn">
                        <span>✉️</span> Enviar Mensagem
                    </a>
                    <a href="/reports" class="quick-action-btn">
                        <span>📈</span> Ver Relatório
                    </a>
                    <?php elseif ($role === 'tenant'): ?>
                    <a href="/maintenances/create" class="quick-action-btn">
                        <span>🔧</span> Abrir Chamado
                    </a>
                    <a href="/messages/compose" class="quick-action-btn">
                        <span>✉️</span> Enviar Mensagem
                    </a>
                    <a href="/contracts" class="quick-action-btn">
                        <span>📋</span> Ver Contrato
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (isset($stats['recent_contracts'])): ?>
        <!-- Recent Contracts -->
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Contratos Recentes</h3>
            </div>
            <div class="card-body p-0">
                <?php foreach ($stats['recent_contracts'] as $c): ?>
                <div class="list-item">
                    <div>
                        <div class="text-sm font-medium"><?= h($c['tenant_name'] ?? '—') ?></div>
                        <div class="text-xs text-muted"><?= h($c['property_title'] ?? '—') ?></div>
                    </div>
                    <?= statusBadge($c['status'], 'contract') ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php if ($role === 'admin' && !empty($stats['monthly_chart'])): ?>
<script>
window.__chartData = <?= json_encode($stats['monthly_chart'], JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php endif; ?>

<?php use Core\Auth; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Boleto #<?= $boleto['id'] ?></h1>
        <p class="text-muted"><?= monthBR($boleto['reference_month']) ?></p>
    </div>
    <div class="action-btns">
        <?= statusBadge($boleto['status'],'boleto') ?>
        <a href="/boletos" class="btn btn-outline">← Voltar</a>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <!-- Boleto Card -->
        <div class="card boleto-card">
            <div class="boleto-header">
                <div class="boleto-logo">SisAluguel</div>
                <div class="boleto-type">Aluguel</div>
                <div class="boleto-due"><?= dateBR($boleto['due_date']) ?></div>
            </div>
            <div class="boleto-body">
                <div class="detail-grid">
                    <div class="detail-item"><span class="detail-label">Imóvel</span><span><?= h($boleto['property_title']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Inquilino</span><span><?= h($boleto['tenant_name']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Referência</span><span><?= monthBR($boleto['reference_month']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Vencimento</span><span><?= dateBR($boleto['due_date']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Valor do Aluguel</span><span><?= money($boleto['value']) ?></span></div>
                    <?php if ($boleto['fine_value'] > 0): ?>
                    <div class="detail-item"><span class="detail-label">Multa</span><span class="text-danger"><?= money($boleto['fine_value']) ?></span></div>
                    <?php endif; ?>
                    <?php if ($boleto['interest_value'] > 0): ?>
                    <div class="detail-item"><span class="detail-label">Juros</span><span class="text-danger"><?= money($boleto['interest_value']) ?></span></div>
                    <?php endif; ?>
                    <div class="detail-item"><span class="detail-label">Total</span><span class="text-primary font-bold text-lg"><?= money($boleto['total_value']) ?></span></div>
                    <?php if ($boleto['payment_date']): ?>
                    <div class="detail-item"><span class="detail-label">Pago em</span><span class="text-success"><?= dateBR($boleto['payment_date']) ?></span></div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($boleto['barcode'])): ?>
                <div class="boleto-barcode mt-4">
                    <p class="detail-label mb-1">Código de Barras</p>
                    <div class="barcode-display"><?= h($boleto['barcode']) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ações</h3></div>
            <div class="card-body">
                <?php if (in_array($boleto['status'],['pending','overdue'])): ?>
                <?php if (Auth::isAdmin() || (Auth::isTenant() && (int)$boleto['tenant_id']===Auth::id())): ?>
                <form method="POST" action="/boletos/<?= $boleto['id'] ?>/pay">
                    <?= csrf_input() ?>
                    <div class="form-group">
                        <label class="form-label">Data do Pagamento</label>
                        <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Marcar como Pago</button>
                </form>
                <?php endif; ?>
                <?php endif; ?>

                <a href="/boletos" class="btn btn-outline btn-block mt-2">← Ver Todos</a>

                <?php if (Auth::isAdmin()): ?>
                <a href="/contracts/<?= $boleto['contract_id'] ?>" class="btn btn-outline btn-block mt-2">Ver Contrato</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

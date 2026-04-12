<?php use Core\Auth; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Contrato #<?= $contract['id'] ?></h1>
        <p class="text-muted"><?= h($contract['property_title']) ?></p>
    </div>
    <div class="action-btns">
        <?= statusBadge($contract['status'],'contract') ?>
        <a href="/contracts" class="btn btn-outline">← Voltar</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Detalhes do Contrato</h3></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item"><span class="detail-label">Imóvel</span><span><?= h($contract['property_title']) ?>, <?= h($contract['property_city']) ?>/<?= h($contract['property_state']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Endereço</span><span><?= h($contract['property_address'] ?? '—') ?></span></div>
                    <div class="detail-item"><span class="detail-label">Inquilino</span><span><?= h($contract['tenant_name']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">CPF do Inquilino</span><span><?= h($contract['tenant_cpf'] ?? '—') ?></span></div>
                    <div class="detail-item"><span class="detail-label">Proprietário</span><span><?= h($contract['owner_name']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Início</span><span><?= dateBR($contract['start_date']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Término</span><span><?= dateBR($contract['end_date']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Vencimento</span><span>Dia <?= $contract['payment_day'] ?> de cada mês</span></div>
                    <div class="detail-item"><span class="detail-label">Valor Mensal</span><span class="text-primary font-bold"><?= money($contract['rent_value']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Caução</span><span><?= money($contract['deposit_value']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Status</span><span><?= statusBadge($contract['status'],'contract') ?></span></div>
                </div>
                <?php if (!empty($contract['notes'])): ?>
                <hr>
                <p class="form-label">Observações</p>
                <p class="text-sm"><?= nl2br(h($contract['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Documento</h3></div>
            <div class="card-body">
                <?php if (!empty($contract['document_path'])): ?>
                <a href="<?= h($contract['document_path']) ?>" target="_blank" class="btn btn-outline btn-block">
                    📄 Baixar Contrato
                </a>
                <?php else: ?>
                <p class="text-muted text-sm">Nenhum documento anexado.</p>
                <?php endif; ?>

                <?php if (Auth::isAdmin()): ?>
                <form method="POST" action="/contracts/<?= $contract['id'] ?>/document" enctype="multipart/form-data" class="mt-3">
                    <?= csrf_input() ?>
                    <input type="file" name="document" class="form-control mb-2" accept=".pdf,.doc,.docx">
                    <button type="submit" class="btn btn-primary btn-sm">Enviar Documento</button>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header"><h3 class="card-title">Ações</h3></div>
            <div class="card-body">
                <a href="/boletos?contract_id=<?= $contract['id'] ?>" class="btn btn-outline btn-block mb-2">
                    Ver Boletos
                </a>
                <?php if (Auth::isAdmin() && $contract['status'] === 'active'): ?>
                <a href="/boletos/create?contract_id=<?= $contract['id'] ?>" class="btn btn-primary btn-block mb-2">
                    Gerar Boleto
                </a>
                <form method="POST" action="/contracts/<?= $contract['id'] ?>/cancel"
                      onsubmit="return confirm('Cancelar este contrato?')">
                    <?= csrf_input() ?>
                    <button type="submit" class="btn btn-danger btn-block">Cancelar Contrato</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

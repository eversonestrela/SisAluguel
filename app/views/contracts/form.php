<?php use Core\Auth; ?>

<div class="page-header">
    <h1 class="page-title">Novo Contrato</h1>
    <a href="/contracts" class="btn btn-outline">← Voltar</a>
</div>

<form method="POST" action="/contracts" enctype="multipart/form-data" class="card" novalidate>
    <?= csrf_input() ?>

    <div class="card-header"><h3 class="card-title">Dados do Contrato</h3></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">Imóvel</label>
                    <select name="property_id" class="form-control" required>
                        <option value="">Selecione o imóvel...</option>
                        <?php foreach ($properties as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= h($p['title']) ?> — <?= h($p['city']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">Inquilino</label>
                    <select name="tenant_id" class="form-control" required>
                        <option value="">Selecione o inquilino...</option>
                        <?php foreach ($tenants as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= h($t['name']) ?><?= $t['email'] ? ' — '.$t['email'] : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">Proprietário</label>
                    <select name="owner_id" class="form-control" required>
                        <option value="">Selecione o proprietário...</option>
                        <?php foreach ($owners as $o): ?>
                        <option value="<?= $o['id'] ?>"><?= h($o['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label required">Início do Contrato</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label required">Término do Contrato</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label required">Valor do Aluguel (R$)</label>
                    <input type="text" name="rent_value" class="form-control money-mask" required placeholder="0,00">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Caução (R$)</label>
                    <input type="text" name="deposit_value" class="form-control money-mask" placeholder="0,00">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label required">Dia de Vencimento</label>
                    <input type="number" name="payment_day" class="form-control" required min="1" max="28" value="5">
                    <small class="text-muted">Dia do mês para vencimento dos boletos</small>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label class="form-label">Observações</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Cláusulas especiais, observações..."></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Documento do Contrato (PDF/DOC)</label>
                    <input type="file" name="document" class="form-control" accept=".pdf,.doc,.docx">
                    <small class="text-muted">Máx. 10MB</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Criar Contrato</button>
        <a href="/contracts" class="btn btn-outline ml-2">Cancelar</a>
    </div>
</form>

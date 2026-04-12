
<div class="page-header">
    <h1 class="page-title">Gerar Boleto</h1>
    <a href="/boletos" class="btn btn-outline">← Voltar</a>
</div>

<div class="card" style="max-width:700px">
    <div class="card-header"><h3 class="card-title">Novo Boleto</h3></div>
    <form method="POST" action="/boletos" novalidate>
        <?= csrf_input() ?>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Contrato</label>
                <select name="contract_id" class="form-control" required>
                    <option value="">Selecione o contrato...</option>
                    <?php foreach ($contracts as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= isset($_GET['contract_id']) && $_GET['contract_id']==$c['id']?'selected':''?>>
                        #<?= $c['id'] ?> – <?= h($c['property_title']) ?> / <?= h($c['tenant_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Modo</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="mode" value="single" checked onchange="toggleMode(this.value)">
                        Mês único
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="mode" value="batch" onchange="toggleMode(this.value)">
                        Lote (múltiplos meses)
                    </label>
                </div>
            </div>

            <div id="modeSingle">
                <div class="form-group">
                    <label class="form-label required">Mês de Referência</label>
                    <input type="month" name="reference_month" class="form-control" value="<?= date('Y-m') ?>">
                </div>
            </div>

            <div id="modeBatch" style="display:none">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label required">De (mês/ano)</label>
                            <input type="month" name="from_month" class="form-control" value="<?= date('Y-m') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label required">Até (mês/ano)</label>
                            <input type="month" name="to_month" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Gerar Boleto</button>
            <a href="/boletos" class="btn btn-outline ml-2">Cancelar</a>
        </div>
    </form>
</div>

<script>
function toggleMode(val) {
    document.getElementById('modeSingle').style.display = val === 'single' ? '' : 'none';
    document.getElementById('modeBatch').style.display  = val === 'batch'  ? '' : 'none';
}
</script>

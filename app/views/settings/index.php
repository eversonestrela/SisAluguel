
<div class="page-header">
    <h1 class="page-title">Configurações do Sistema</h1>
</div>

<form method="POST" action="/settings/save" class="card" style="max-width:700px" novalidate>
    <?= csrf_input() ?>
    <div class="card-header"><h3 class="card-title">Parâmetros Financeiros</h3></div>
    <div class="card-body">
        <div class="row">
            <?php
            $configs = [];
            foreach ($settings as $s) $configs[$s['key']] = $s['value'];
            $fields = [
                ['fine_percentage',     'Multa por Atraso (%)',             '2',    'number'],
                ['interest_percentage', 'Juros Mensais (%)',                '1',    'number'],
                ['items_per_page',      'Itens por Página nas Listagens',   '15',   'number'],
                ['currency',            'Moeda',                            'BRL',  'text'],
                ['site_email',          'E-mail do Sistema',                '',     'email'],
            ];
            ?>
            <?php foreach ($fields as [$key, $label, $default, $type]): ?>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label"><?= h($label) ?></label>
                    <input type="<?= $type ?>" name="configs[<?= $key ?>]" class="form-control"
                           value="<?= h($configs[$key] ?? $default) ?>"
                           <?= $type==='number'?'step="0.001"':'' ?>>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Salvar Configurações</button>
    </div>
</form>

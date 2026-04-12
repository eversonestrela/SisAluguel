
<div class="page-header">
    <h1 class="page-title">Abrir Chamado de Manutenção</h1>
    <a href="/maintenances" class="btn btn-outline">← Voltar</a>
</div>

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h3 class="card-title">Novo Chamado</h3>
        <p class="text-sm text-muted">Imóvel: <?= h($contract['property_title'] ?? '—') ?></p>
    </div>
    <form method="POST" action="/maintenances" novalidate>
        <?= csrf_input() ?>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Título do Problema</label>
                <input type="text" name="title" class="form-control" required maxlength="255"
                       placeholder="Ex: Vazamento no teto, Tomada com defeito...">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Categoria</label>
                        <select name="category" class="form-control">
                            <option value="electrical">Elétrica</option>
                            <option value="hydraulic">Hidráulica</option>
                            <option value="structural">Estrutural</option>
                            <option value="painting">Pintura</option>
                            <option value="locksmith">Fechadura</option>
                            <option value="other" selected>Outro</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Prioridade</label>
                        <select name="priority" class="form-control">
                            <option value="low">🟢 Baixa</option>
                            <option value="medium" selected>🟡 Média</option>
                            <option value="high">🟠 Alta</option>
                            <option value="urgent">🔴 Urgente</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label required">Descrição Detalhada</label>
                <textarea name="description" class="form-control" rows="5" required
                          placeholder="Descreva o problema com detalhes..."></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Abrir Chamado</button>
            <a href="/maintenances" class="btn btn-outline ml-2">Cancelar</a>
        </div>
    </form>
</div>

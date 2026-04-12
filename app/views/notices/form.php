
<div class="page-header">
    <h1 class="page-title"><?= h($pageTitle) ?></h1>
    <a href="/notices" class="btn btn-outline">← Voltar</a>
</div>

<div class="card" style="max-width:700px">
    <form method="POST" action="<?= $isEdit ? '/notices/'.$notice['id'].'/update' : '/notices' ?>" novalidate>
        <?= csrf_input() ?>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label required">Título</label>
                <input type="text" name="title" class="form-control" required maxlength="255"
                       value="<?= h($notice['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label required">Conteúdo</label>
                <textarea name="content" class="form-control" rows="8" required><?= h($notice['content'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Para quem</label>
                <select name="target" class="form-control">
                    <option value="all"     <?= ($notice['target']??'')==='all'    ?'selected':''?>>Todos</option>
                    <option value="owners"  <?= ($notice['target']??'')==='owners' ?'selected':''?>>Proprietários</option>
                    <option value="tenants" <?= ($notice['target']??'')==='tenants'?'selected':''?>>Inquilinos</option>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Salvar' : 'Publicar' ?></button>
            <a href="/notices" class="btn btn-outline ml-2">Cancelar</a>
        </div>
    </form>
</div>

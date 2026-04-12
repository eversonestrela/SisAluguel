<?php use Core\Auth;
// Mescla old input (após erro de validação) sobre os dados salvos
$f = array_merge($property, $old ?? []);
?>

<div class="page-header">
    <h1 class="page-title"><?= h($pageTitle) ?></h1>
    <a href="/properties" class="btn btn-outline">← Voltar</a>
</div>

<form method="POST" action="<?= $isEdit ? '/properties/'.$property['id'].'/update' : '/properties' ?>"
      enctype="multipart/form-data" class="card" novalidate>
    <?= csrf_input() ?>

    <div class="card-header">
        <h3 class="card-title">Dados do Imóvel</h3>
    </div>

    <div class="card-body">
        <div class="row">

            <?php if (Auth::isAdmin()): ?>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">Proprietário</label>
                    <select name="owner_id" class="form-control" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($owners as $o): ?>
                        <option value="<?= $o['id'] ?>" <?= ($f['owner_id']??'')==$o['id']?'selected':''?>>
                            <?= h($o['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <?php endif; ?>

            <div class="col-md-<?= Auth::isAdmin()?'6':'12'?>">
                <div class="form-group">
                    <label class="form-label required">Título / Identificação</label>
                    <input type="text" name="title" class="form-control" required maxlength="255"
                           value="<?= h($f['title'] ?? '') ?>" placeholder="Ex: Apto 302 - Bloco A">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label class="form-label">Descrição</label>
                    <textarea name="description" class="form-control" rows="3"><?= h($f['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">Endereço</label>
                    <input type="text" name="address" class="form-control" required
                           value="<?= h($f['address'] ?? '') ?>" placeholder="Rua, Avenida...">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label">Número</label>
                    <input type="text" name="number" class="form-control"
                           value="<?= h($f['number'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Complemento</label>
                    <input type="text" name="complement" class="form-control"
                           value="<?= h($f['complement'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Bairro</label>
                    <input type="text" name="neighborhood" class="form-control"
                           value="<?= h($f['neighborhood'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label required">Cidade</label>
                    <input type="text" name="city" class="form-control" required
                           value="<?= h($f['city'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label required">Estado</label>
                    <select name="state" class="form-control" required>
                        <option value="">UF</option>
                        <?php foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf): ?>
                        <option value="<?= $uf ?>" <?= ($f['state']??'')===$uf?'selected':''?>><?= $uf ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label required">CEP</label>
                    <input type="text" name="zip" class="form-control" required maxlength="9"
                           value="<?= h($f['zip'] ?? '') ?>" placeholder="00000-000">
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label required">Tipo</label>
                    <select name="type" class="form-control" required>
                        <option value="">Selecione...</option>
                        <option value="apartment" <?= ($f['type']??'')==='apartment'?'selected':''?>>Apartamento</option>
                        <option value="house"     <?= ($f['type']??'')==='house'    ?'selected':''?>>Casa</option>
                        <option value="commercial"<?= ($f['type']??'')==='commercial'?'selected':''?>>Comercial</option>
                        <option value="land"      <?= ($f['type']??'')==='land'     ?'selected':''?>>Terreno</option>
                        <option value="other"     <?= ($f['type']??'')==='other'    ?'selected':''?>>Outro</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label">Quartos</label>
                    <input type="number" name="bedrooms" class="form-control" min="0" max="20"
                           value="<?= h($f['bedrooms'] ?? 0) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label">Banheiros</label>
                    <input type="number" name="bathrooms" class="form-control" min="0" max="20"
                           value="<?= h($f['bathrooms'] ?? 0) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label">Vagas</label>
                    <input type="number" name="parking" class="form-control" min="0" max="20"
                           value="<?= h($f['parking'] ?? 0) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Área (m²)</label>
                    <input type="number" name="area" class="form-control" min="0" step="0.01"
                           value="<?= h($f['area'] ?? '') ?>">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label required">Valor do Aluguel (R$)</label>
                    <input type="text" name="rent_value" class="form-control money-mask" required
                           value="<?= h($f['rent_value'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Caução (R$)</label>
                    <input type="text" name="deposit_value" class="form-control money-mask"
                           value="<?= h($f['deposit_value'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="available"   <?= ($f['status']??'available')==='available'   ?'selected':''?>>Disponível</option>
                        <option value="rented"      <?= ($f['status']??'')==='rented'      ?'selected':''?>>Alugado</option>
                        <option value="maintenance" <?= ($f['status']??'')==='maintenance' ?'selected':''?>>Manutenção</option>
                        <option value="inactive"    <?= ($f['status']??'')==='inactive'    ?'selected':''?>>Inativo</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Foto do Imóvel</label>
                    <?php if (!empty($f['photo'])): ?>
                    <div class="mb-2">
                        <img src="<?= h($f['photo']) ?>" alt="Foto" class="property-thumb">
                    </div>
                    <?php endif; ?>
                    <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Máx. 5MB — JPG, PNG ou WEBP</small>
                </div>
            </div>

        </div>
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Imóvel' ?>
        </button>
        <a href="/properties" class="btn btn-outline ml-2">Cancelar</a>
    </div>
</form>

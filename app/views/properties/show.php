<?php use Core\Auth; ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= h($property['title']) ?></h1>
        <p class="text-muted"><?= h($property['address']) ?>, <?= h($property['number'] ?? '') ?> — <?= h($property['city']) ?>/<?= h($property['state']) ?></p>
    </div>
    <div class="action-btns">
        <?php if (Auth::hasRole('admin','owner') && (int)($property['owner_id']??0) === Auth::id() || Auth::isAdmin()): ?>
        <a href="/properties/<?= $property['id'] ?>/edit" class="btn btn-primary">Editar</a>
        <?php endif; ?>
        <a href="/properties" class="btn btn-outline">← Voltar</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <?php if (!empty($property['photo'])): ?>
        <div class="card mb-4">
            <img src="<?= h($property['photo']) ?>" class="property-photo" alt="Foto do imóvel">
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Detalhes do Imóvel</h3></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item"><span class="detail-label">Tipo</span>
                        <span><?= match($property['type']){
                            'apartment'=>'Apartamento','house'=>'Casa',
                            'commercial'=>'Comercial','land'=>'Terreno',default=>ucfirst($property['type'])
                        } ?></span>
                    </div>
                    <div class="detail-item"><span class="detail-label">Quartos</span><span><?= $property['bedrooms'] ?></span></div>
                    <div class="detail-item"><span class="detail-label">Banheiros</span><span><?= $property['bathrooms'] ?></span></div>
                    <div class="detail-item"><span class="detail-label">Vagas</span><span><?= $property['parking'] ?></span></div>
                    <div class="detail-item"><span class="detail-label">Área</span><span><?= $property['area'] ? $property['area'].'m²' : '—' ?></span></div>
                    <div class="detail-item"><span class="detail-label">CEP</span><span><?= h($property['zip']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Bairro</span><span><?= h($property['neighborhood'] ?? '—') ?></span></div>
                    <div class="detail-item"><span class="detail-label">Status</span><span><?= statusBadge($property['status'],'property') ?></span></div>
                    <div class="detail-item"><span class="detail-label">Aluguel</span><span class="text-primary font-bold"><?= money($property['rent_value']) ?>/mês</span></div>
                    <div class="detail-item"><span class="detail-label">Caução</span><span><?= money($property['deposit_value']) ?></span></div>
                    <div class="detail-item"><span class="detail-label">Cadastrado em</span><span><?= dateBR($property['created_at']) ?></span></div>
                </div>

                <?php if (!empty($property['description'])): ?>
                <div class="mt-4">
                    <p class="form-label">Descrição</p>
                    <p class="text-sm"><?= nl2br(h($property['description'])) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Proprietário</h3></div>
            <div class="card-body">
                <p class="font-medium"><?= h($property['owner_name']) ?></p>
                <p class="text-sm text-muted"><?= h($property['owner_email']) ?></p>
                <p class="text-sm"><?= h($property['owner_phone'] ?? '—') ?></p>
            </div>
        </div>

        <?php if (Auth::hasRole('admin','owner')): ?>
        <div class="card mt-4">
            <div class="card-header"><h3 class="card-title">Ações</h3></div>
            <div class="card-body">
                <a href="/contracts?search=<?= urlencode($property['title']) ?>" class="btn btn-outline btn-block mb-2">
                    Ver Contratos
                </a>
                <a href="/properties/<?= $property['id'] ?>/edit" class="btn btn-primary btn-block">
                    Editar Imóvel
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>


<div class="page-header">
    <h1 class="page-title">Meu Perfil</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <form method="POST" action="/profile/update" class="card" novalidate>
            <?= csrf_input() ?>
            <div class="card-header"><h3 class="card-title">Dados Pessoais</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label required">Nome</label>
                            <input type="text" name="name" class="form-control" required
                                   value="<?= h($user['name'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">E-mail</label>
                            <input type="email" class="form-control" disabled value="<?= h($user['email'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Telefone</label>
                            <input type="text" name="phone" class="form-control" placeholder="(00) 00000-0000"
                                   value="<?= h($user['phone'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Cidade/Estado</label>
                            <div class="input-row">
                                <input type="text" name="city" class="form-control" placeholder="Cidade"
                                       value="<?= h($user['city'] ?? '') ?>">
                                <select name="state" class="form-control" style="max-width:80px">
                                    <option value="">UF</option>
                                    <?php foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf): ?>
                                    <option value="<?= $uf ?>" <?= ($user['state']??'')===$uf?'selected':''?>><?= $uf ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Endereço</label>
                            <input type="text" name="address" class="form-control"
                                   value="<?= h($user['address'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-header mt-0 border-top"><h3 class="card-title">Alterar Senha</h3></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nova Senha</label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="••••••••">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Confirmar Nova Senha</label>
                            <input type="password" name="password_confirm" class="form-control" placeholder="••••••••">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Salvar Perfil</button>
            </div>
        </form>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="profile-avatar">
                    <?= strtoupper(mb_substr($user['name']??'U', 0, 2)) ?>
                </div>
                <h3 class="mt-3"><?= h($user['name'] ?? '') ?></h3>
                <p class="text-muted"><?= match($user['role']??''){
                    'admin'=>'Administrador','owner'=>'Proprietário','tenant'=>'Inquilino',default=>''
                } ?></p>
                <p class="text-sm"><?= h($user['email'] ?? '') ?></p>
                <p class="text-sm">Membro desde <?= dateBR($user['created_at'] ?? '') ?></p>
            </div>
        </div>
    </div>
</div>

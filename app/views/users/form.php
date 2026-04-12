
<div class="page-header">
    <h1 class="page-title"><?= h($pageTitle) ?></h1>
    <a href="/users" class="btn btn-outline">← Voltar</a>
</div>

<form method="POST" action="<?= $isEdit ? '/users/'.$user['id'].'/update' : '/users' ?>" class="card" style="max-width:800px" novalidate>
    <?= csrf_input() ?>

    <div class="card-header"><h3 class="card-title">Dados do Usuário</h3></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">Nome Completo</label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= h($user['name'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label required">E-mail</label>
                    <input type="email" name="email" class="form-control" required
                           value="<?= h($user['email'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label required">Perfil</label>
                    <select name="role" class="form-control" required>
                        <option value="admin"  <?= ($user['role']??'')==='admin'  ?'selected':''?>>Administrador</option>
                        <option value="owner"  <?= ($user['role']??'')==='owner'  ?'selected':''?>>Proprietário</option>
                        <option value="tenant" <?= ($user['role']??'')==='tenant' ?'selected':''?>>Inquilino</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="phone" class="form-control" placeholder="(00) 00000-0000"
                           value="<?= h($user['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">CPF</label>
                    <input type="text" name="cpf" class="form-control" placeholder="000.000.000-00"
                           value="<?= h($user['cpf'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label <?= !$isEdit?'required':'' ?>">
                        Senha<?= $isEdit ? ' <small class="text-muted">(deixe em branco para manter)</small>' : '' ?>
                    </label>
                    <input type="password" name="password" class="form-control" <?= !$isEdit?'required':''?>
                           placeholder="••••••••" minlength="6">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active"   <?= ($user['status']??'')==='active'   ?'selected':''?>>Ativo</option>
                        <option value="inactive" <?= ($user['status']??'')==='inactive' ?'selected':''?>>Inativo</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? 'Salvar Alterações' : 'Cadastrar Usuário' ?>
        </button>
        <a href="/users" class="btn btn-outline ml-2">Cancelar</a>
    </div>
</form>

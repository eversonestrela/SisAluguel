
<div class="page-header">
    <h1 class="page-title">Usuários</h1>
    <a href="/users/create" class="btn btn-primary">+ Novo Usuário</a>
</div>

<div class="card filter-card">
    <form method="GET" action="/users" class="filter-form">
        <div class="filter-row">
            <input type="text" name="search" class="form-control" placeholder="Nome, e-mail, CPF..."
                   value="<?= h($search ?? '') ?>">
            <select name="role" class="form-control">
                <option value="">Todos os perfis</option>
                <option value="admin"  <?= ($roleFilter??'')==='admin'  ?'selected':''?>>Administrador</option>
                <option value="owner"  <?= ($roleFilter??'')==='owner'  ?'selected':''?>>Proprietário</option>
                <option value="tenant" <?= ($roleFilter??'')==='tenant' ?'selected':''?>>Inquilino</option>
            </select>
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="/users" class="btn btn-outline">Limpar</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <p>Nenhum usuário encontrado.</p>
        </div>
        <?php else: ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Perfil</th>
                    <th>Status</th>
                    <th>Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td class="text-muted"><?= $u['id'] ?></td>
                <td>
                    <div class="font-medium"><?= h($u['name']) ?></div>
                    <?php if ($u['cpf']): ?><div class="text-xs text-muted"><?= h($u['cpf']) ?></div><?php endif; ?>
                </td>
                <td><?= h($u['email']) ?></td>
                <td><?= h($u['phone'] ?? '—') ?></td>
                <td><span class="badge badge-<?= match($u['role']??''){
                    'admin'=>'danger','owner'=>'primary','tenant'=>'info',default=>'secondary'
                } ?>"><?= match($u['role']??''){
                    'admin'=>'Admin','owner'=>'Proprietário','tenant'=>'Inquilino',default=>ucfirst($u['role'])
                } ?></span></td>
                <td><?= statusBadge($u['status'],'user') ?></td>
                <td class="text-sm"><?= dateBR($u['created_at'] ?? '') ?></td>
                <td>
                    <div class="action-btns">
                        <a href="/users/<?= $u['id'] ?>/edit" class="btn btn-xs btn-primary">Editar</a>
                        <?php if ((int)$u['id'] !== \Core\Auth::id() && $u['status']==='active'): ?>
                        <form method="POST" action="/users/<?= $u['id'] ?>/delete" style="display:inline"
                              onsubmit="return confirm('Inativar este usuário?')">
                            <?= csrf_input() ?>
                            <button type="submit" class="btn btn-xs btn-danger">Inativar</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php include APP_PATH . '/views/layout/pagination.php'; ?>
        <?php endif; ?>
    </div>
</div>

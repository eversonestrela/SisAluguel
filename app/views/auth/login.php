<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            <span>SisAluguel</span>
        </div>
        <h1 class="auth-title">Bem-vindo de volta</h1>
        <p class="auth-subtitle">Faça login para acessar o sistema</p>

        <?php $flash = \Core\Session::getFlash(); if ($flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?>" role="alert">
            <?= $flash['message'] ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="/login" class="auth-form" novalidate>
            <?= csrf_input() ?>
            <div class="form-group">
                <label for="email" class="form-label">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="seu@email.com"
                    autocomplete="email"
                    required
                    value="<?= h($_POST['email'] ?? '') ?>"
                >
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <div class="input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="input-addon" onclick="togglePassword('password')" tabindex="-1">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                Entrar
            </button>
        </form>

        <div class="auth-demo">
            <small>
                <strong>Demo:</strong><br>
                Admin: <code>admin@sisaluguel.com</code><br>
                Proprietário: <code>proprietario@demo.com</code><br>
                Inquilino: <code>inquilino@demo.com</code><br>
                Senha: <code>Admin@2025</code>
            </small>
        </div>
    </div>
</div>

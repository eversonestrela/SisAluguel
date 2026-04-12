<?php
use Core\Auth;

$user    = Auth::user();
$role    = $user['role'] ?? '';
$current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function navLink(string $href, string $icon, string $label, string $current): string {
    $active = (rtrim($current, '/') === rtrim($href, '/') || str_starts_with($current, $href . '/'))
        ? ' active' : '';
    return "<a href=\"{$href}\" class=\"nav-item{$active}\">
                <span class=\"nav-item-icon\">{$icon}</span>
                {$label}
            </a>";
}
?>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <div>
            <div class="sidebar-logo-text">SisAluguel</div>
            <div class="sidebar-logo-sub">Sistema de Aluguel</div>
        </div>
        <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Fechar menu" style="margin-left:auto">×</button>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-avatar">
            <?= strtoupper(mb_substr($user['name'] ?? 'U', 0, 1)) ?>
        </div>
        <div style="overflow:hidden">
            <div class="sidebar-user-name"><?= h($user['name'] ?? '') ?></div>
            <div class="sidebar-user-role"><?= match($role) {
                'admin'  => 'Administrador',
                'owner'  => 'Proprietário',
                'tenant' => 'Inquilino',
                default  => ucfirst($role)
            } ?></div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <?= navLink('/dashboard', '📊', 'Dashboard', $current) ?>

        <?php if ($role === 'admin' || $role === 'owner'): ?>
        <div class="nav-section">Imóveis</div>
        <?= navLink('/properties', '🏠', 'Imóveis', $current) ?>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'owner' || $role === 'tenant'): ?>
        <div class="nav-section">Locação</div>
        <?= navLink('/contracts', '📋', 'Contratos', $current) ?>
        <?= navLink('/boletos', '💳', 'Boletos', $current) ?>
        <?php endif; ?>

        <div class="nav-section">Serviços</div>
        <?= navLink('/maintenances', '🔧', 'Manutenções', $current) ?>
        <?= navLink('/messages', '✉️', 'Mensagens', $current) ?>
        <?= navLink('/notices', '📢', 'Avisos', $current) ?>

        <?php if ($role === 'admin'): ?>
        <div class="nav-section">Administração</div>
        <?= navLink('/users', '👥', 'Usuários', $current) ?>
        <?= navLink('/reports', '📈', 'Relatórios', $current) ?>
        <?= navLink('/settings', '⚙️', 'Configurações', $current) ?>
        <?php endif; ?>

        <?php if ($role === 'owner'): ?>
        <div class="nav-section">Financeiro</div>
        <?= navLink('/reports', '📈', 'Relatórios', $current) ?>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <?= navLink('/profile', '👤', 'Meu Perfil', $current) ?>
        <form method="POST" action="/logout" style="margin:0">
            <?= csrf_input() ?>
            <button type="submit" class="nav-item" style="width:100%;background:none;border:none;cursor:pointer;text-align:left">
                <span class="nav-item-icon">🚪</span>Sair
            </button>
        </form>
    </div>
</nav>

<div class="sidebar-overlay" id="sidebar-overlay"></div>

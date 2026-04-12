<?php use Core\Auth; ?>
<header class="topbar">
    <div class="topbar-left">
        <button class="topbar-menu-btn" id="sidebar-toggle" aria-label="Abrir menu">
            <span></span><span></span><span></span>
        </button>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/dashboard" class="breadcrumb-home">Dashboard</a>
            <?php if (($pageTitle ?? '') !== 'Dashboard'): ?>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-current"><?= h($pageTitle ?? '') ?></span>
            <?php endif; ?>
        </nav>
    </div>
    <div class="topbar-right">
        <!-- Notifications -->
        <div class="topbar-action" id="notifDropdown">
            <button class="topbar-btn" id="notifBtn" aria-label="Notificações">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <span class="badge-dot" id="notifBadge" style="display:none"></span>
            </button>
            <div class="dropdown-panel" id="notifPanel">
                <div class="dropdown-header">
                    <strong>Notificações</strong>
                </div>
                <div id="notifList">
                    <div class="dropdown-empty">Nenhuma notificação</div>
                </div>
            </div>
        </div>

        <!-- Messages quick count -->
        <a href="/messages" class="topbar-btn" aria-label="Mensagens">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
            </svg>
            <span class="badge-dot" id="msgBadge" style="display:none"></span>
        </a>

        <!-- User menu -->
        <div class="topbar-user">
            <div class="user-avatar-sm">
                <?= strtoupper(mb_substr(Auth::user()['name'] ?? 'U', 0, 1)) ?>
            </div>
            <span class="d-none d-md"><?= h(Auth::user()['name'] ?? '') ?></span>
        </div>
    </div>
</header>

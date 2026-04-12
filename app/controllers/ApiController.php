<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Database;
use Repositories\NotificationRepository;
use Repositories\MessageRepository;

class ApiController extends Controller
{
    public function notifications(array $params): void
    {
        Auth::requireAuth();

        $rows = Database::query(
            'SELECT id, titulo AS title, mensagem AS message, link, lido_em AS read_at, criado_em AS created_at
             FROM notificacoes
             WHERE usuario_id = ?
             ORDER BY criado_em DESC
             LIMIT 20',
            [Auth::id()]
        );

        $this->json(['notifications' => $rows]);
    }

    public function markNotificationRead(array $params): void
    {
        Auth::requireAuth();
        $id = (int) $params['id'];
        Database::execute(
            'UPDATE notificacoes SET lido_em = NOW() WHERE id = ? AND usuario_id = ?',
            [$id, Auth::id()]
        );
        $this->json(['success' => true]);
    }

    public function unreadCount(array $params): void
    {
        Auth::requireAuth();

        $notif = (int) (Database::queryOne(
            'SELECT COUNT(*) as c FROM notificacoes WHERE usuario_id = ? AND lido_em IS NULL',
            [Auth::id()]
        )['c'] ?? 0);

        $msgs = (int) (Database::queryOne(
            'SELECT COUNT(*) as c FROM mensagens WHERE destinatario_id = ? AND lido_em IS NULL',
            [Auth::id()]
        )['c'] ?? 0);

        $this->json(['notifications' => $notif, 'messages' => $msgs]);
    }

    public function systemConfig(array $params): void
    {
        Auth::requireAuth();
        if (!Auth::isAdmin()) {
            $this->json(['error' => 'Forbidden'], 403);
        }

        $rows = Database::query('SELECT chave AS config_key, valor AS config_value FROM configuracoes_sistema');
        $cfg  = [];
        foreach ($rows as $r) {
            $cfg[$r['config_key']] = $r['config_value'];
        }
        $this->json($cfg);
    }

    public function saveConfig(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $allowed  = ['fine_percentage','interest_percentage','items_per_page','currency','site_email'];
        $submitted = $_POST['configs'] ?? [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $submitted)) {
                $val = trim((string) $submitted[$key]);
                Database::execute(
                    'UPDATE configuracoes_sistema SET valor = ? WHERE chave = ?',
                    [$val, $key]
                );
            }
        }

        $this->flash('success', 'Configurações salvas.');
        $this->redirect('/settings');
    }

    public function settings(array $params): void
    {
        $this->requireRole('admin');
        $rows = Database::query('SELECT chave AS `key`, valor AS `value`, descricao AS description FROM configuracoes_sistema ORDER BY chave');
        $this->render('settings/index', ['pageTitle' => 'Configurações', 'settings' => $rows]);
    }
}

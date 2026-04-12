<?php

namespace Core;

class Logger
{
    public static function log(string $action, string $description = '', ?int $userId = null): void
    {
        $userId = $userId ?? Auth::id();
        $ip     = self::getClientIp();

        try {
            Database::execute(
                'INSERT INTO logs_acoes (usuario_id, acao, descricao, ip) VALUES (?,?,?,?)',
                [$userId, $action, $description, $ip]
            );
        } catch (\Throwable $e) {
            error_log('[Logger] Failed to write log: ' . $e->getMessage());
        }
    }

    public static function notifyUser(int $userId, string $title, string $message, string $link = ''): void
    {
        try {
            Database::execute(
                'INSERT INTO notificacoes (usuario_id, titulo, mensagem, link) VALUES (?,?,?,?)',
                [$userId, $title, $message, $link]
            );
        } catch (\Throwable $e) {
            error_log('[Logger] Failed to create notification: ' . $e->getMessage());
        }
    }

    private static function getClientIp(): string
    {
        foreach (['HTTP_CLIENT_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR'] as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = trim(explode(',', $_SERVER[$key])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return 'unknown';
    }
}

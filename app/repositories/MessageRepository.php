<?php

namespace Repositories;

use Core\Database;

class MessageRepository extends BaseRepository
{
    protected string $table = 'mensagens';

    protected string $selectClause =
        'id, remetente_id AS sender_id, destinatario_id AS receiver_id,
         assunto AS subject, corpo AS body, lido_em AS read_at, criado_em AS created_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'sender_id'   => 'remetente_id',
            'receiver_id' => 'destinatario_id',
            'subject'     => 'assunto',
            'body'        => 'corpo',
            'read_at'     => 'lido_em',
            'created_at'  => 'criado_em',
        ];
        $out = [];
        foreach ($data as $k => $v) {
            $out[$map[$k] ?? $k] = $v;
        }
        return $out;
    }

    /** @return array<int,array<string,mixed>> */
    public function getInbox(int $userId, int $limit = 20, int $offset = 0): array
    {
        return Database::query(
            'SELECT m.id,
                    m.remetente_id   AS sender_id,
                    m.destinatario_id AS receiver_id,
                    m.assunto        AS subject,
                    m.corpo          AS body,
                    m.lido_em        AS read_at,
                    m.criado_em      AS created_at,
                    u.nome           AS sender_name,
                    u.perfil         AS sender_role
             FROM mensagens m
             INNER JOIN usuarios u ON u.id = m.remetente_id
             WHERE m.destinatario_id = ?
             ORDER BY m.criado_em DESC
             LIMIT ? OFFSET ?',
            [$userId, $limit, $offset]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function getSent(int $userId, int $limit = 20, int $offset = 0): array
    {
        return Database::query(
            'SELECT m.id,
                    m.remetente_id   AS sender_id,
                    m.destinatario_id AS receiver_id,
                    m.assunto        AS subject,
                    m.corpo          AS body,
                    m.lido_em        AS read_at,
                    m.criado_em      AS created_at,
                    u.nome           AS receiver_name,
                    u.perfil         AS receiver_role
             FROM mensagens m
             INNER JOIN usuarios u ON u.id = m.destinatario_id
             WHERE m.remetente_id = ?
             ORDER BY m.criado_em DESC
             LIMIT ? OFFSET ?',
            [$userId, $limit, $offset]
        );
    }

    public function findWithUsers(int $id): array|false
    {
        return Database::queryOne(
            'SELECT m.id,
                    m.remetente_id    AS sender_id,
                    m.destinatario_id AS receiver_id,
                    m.assunto         AS subject,
                    m.corpo           AS body,
                    m.lido_em         AS read_at,
                    m.criado_em       AS created_at,
                    s.nome            AS sender_name,
                    s.perfil          AS sender_role,
                    r.nome            AS receiver_name,
                    r.perfil          AS receiver_role
             FROM mensagens m
             INNER JOIN usuarios s ON s.id = m.remetente_id
             INNER JOIN usuarios r ON r.id = m.destinatario_id
             WHERE m.id = ? LIMIT 1',
            [$id]
        );
    }

    public function markRead(int $id): void
    {
        Database::execute(
            'UPDATE mensagens SET lido_em = NOW() WHERE id = ? AND lido_em IS NULL',
            [$id]
        );
    }

    public function countUnread(int $userId): int
    {
        $row = Database::queryOne(
            'SELECT COUNT(*) as total FROM mensagens WHERE destinatario_id = ? AND lido_em IS NULL',
            [$userId]
        );
        return (int) ($row['total'] ?? 0);
    }

    public function countInbox(int $userId): int
    {
        $row = Database::queryOne(
            'SELECT COUNT(*) as total FROM mensagens WHERE destinatario_id = ?',
            [$userId]
        );
        return (int) ($row['total'] ?? 0);
    }
}

<?php

namespace Repositories;

use Core\Database;

class NoticeRepository extends BaseRepository
{
    protected string $table = 'avisos';

    protected string $selectClause =
        'id, autor_id AS author_id, titulo AS title, conteudo AS content,
         publico AS target, criado_em AS created_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'author_id'  => 'autor_id',
            'title'      => 'titulo',
            'content'    => 'conteudo',
            'target'     => 'publico',
            'created_at' => 'criado_em',
        ];
        $out = [];
        foreach ($data as $k => $v) {
            $out[$map[$k] ?? $k] = $v;
        }
        return $out;
    }

    /** @return array<int,array<string,mixed>> */
    public function findForUser(string $role, int $limit = 20, int $offset = 0): array
    {
        $targets = ['all'];
        if ($role === 'owner')  $targets[] = 'owners';
        if ($role === 'tenant') $targets[] = 'tenants';

        $in = implode(',', array_fill(0, count($targets), '?'));

        return Database::query(
            "SELECT n.id, n.autor_id AS author_id, n.titulo AS title,
                    n.conteudo AS content, n.publico AS target, n.criado_em AS created_at,
                    u.nome AS author_name
             FROM avisos n
             INNER JOIN usuarios u ON u.id = n.autor_id
             WHERE n.publico IN ({$in})
             ORDER BY n.criado_em DESC
             LIMIT ? OFFSET ?",
            [...$targets, $limit, $offset]
        );
    }

    public function countForUser(string $role): int
    {
        $targets = ['all'];
        if ($role === 'owner')  $targets[] = 'owners';
        if ($role === 'tenant') $targets[] = 'tenants';

        $in = implode(',', array_fill(0, count($targets), '?'));
        $row = Database::queryOne(
            "SELECT COUNT(*) as total FROM avisos WHERE publico IN ({$in})",
            $targets
        );
        return (int) ($row['total'] ?? 0);
    }

    /** @return array<int,array<string,mixed>> */
    public function findAll(string $orderBy = '', int $limit = 15, int $offset = 0): array
    {
        return Database::query(
            'SELECT n.id, n.autor_id AS author_id, n.titulo AS title,
                    n.conteudo AS content, n.publico AS target, n.criado_em AS created_at,
                    u.nome AS author_name
             FROM avisos n
             INNER JOIN usuarios u ON u.id = n.autor_id
             ORDER BY n.criado_em DESC
             LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }
}

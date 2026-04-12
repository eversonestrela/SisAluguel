<?php

namespace Repositories;

use Core\Database;

class MaintenanceRepository extends BaseRepository
{
    protected string $table = 'manutencoes';

    protected string $selectClause =
        'id, contrato_id AS contract_id, inquilino_id AS tenant_id, imovel_id AS property_id,
         titulo AS title, descricao AS description, categoria AS category,
         prioridade AS priority, status, notas_admin AS admin_notes,
         concluido_em AS completed_at, criado_em AS created_at, atualizado_em AS updated_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'contract_id' => 'contrato_id',
            'tenant_id'   => 'inquilino_id',
            'property_id' => 'imovel_id',
            'title'       => 'titulo',
            'description' => 'descricao',
            'category'    => 'categoria',
            'priority'    => 'prioridade',
            'admin_notes' => 'notas_admin',
            'completed_at'=> 'concluido_em',
            'created_at'  => 'criado_em',
            'updated_at'  => 'atualizado_em',
        ];
        $out = [];
        foreach ($data as $k => $v) {
            $out[$map[$k] ?? $k] = $v;
        }
        return $out;
    }

    /** @return array<int,array<string,mixed>> */
    public function search(array $filters = [], int $limit = 15, int $offset = 0): array
    {
        [$where, $params] = $this->buildFilters($filters);

        $sql = 'SELECT m.id,
                       m.contrato_id   AS contract_id,
                       m.inquilino_id  AS tenant_id,
                       m.imovel_id     AS property_id,
                       m.titulo        AS title,
                       m.descricao     AS description,
                       m.categoria     AS category,
                       m.prioridade    AS priority,
                       m.status,
                       m.notas_admin   AS admin_notes,
                       m.concluido_em  AS completed_at,
                       m.criado_em     AS created_at,
                       m.atualizado_em AS updated_at,
                       p.titulo        AS property_title,
                       t.nome          AS tenant_name,
                       t.telefone      AS tenant_phone
                FROM manutencoes m
                INNER JOIN imoveis p   ON p.id = m.imovel_id
                INNER JOIN usuarios t  ON t.id = m.inquilino_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY
                    CASE m.prioridade WHEN "urgent" THEN 1 WHEN "high" THEN 2 WHEN "medium" THEN 3 ELSE 4 END,
                    m.criado_em DESC
                  LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        return Database::query($sql, $params);
    }

    public function searchCount(array $filters = []): int
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = 'SELECT COUNT(*) as total FROM manutencoes m
                INNER JOIN imoveis p   ON p.id = m.imovel_id
                INNER JOIN usuarios t  ON t.id = m.inquilino_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        return (int) (Database::queryOne($sql, $params)['total'] ?? 0);
    }

    public function findWithDetails(int $id): array|false
    {
        return Database::queryOne(
            'SELECT m.id,
                    m.contrato_id   AS contract_id,
                    m.inquilino_id  AS tenant_id,
                    m.imovel_id     AS property_id,
                    m.titulo        AS title,
                    m.descricao     AS description,
                    m.categoria     AS category,
                    m.prioridade    AS priority,
                    m.status,
                    m.notas_admin   AS admin_notes,
                    m.concluido_em  AS completed_at,
                    m.criado_em     AS created_at,
                    p.titulo        AS property_title,
                    p.endereco      AS property_address,
                    t.nome          AS tenant_name,
                    t.telefone      AS tenant_phone,
                    t.email         AS tenant_email
             FROM manutencoes m
             INNER JOIN imoveis p   ON p.id = m.imovel_id
             INNER JOIN usuarios t  ON t.id = m.inquilino_id
             WHERE m.id = ? LIMIT 1',
            [$id]
        );
    }

    public function countOpen(): int
    {
        return $this->count('status IN ("open","in_progress")');
    }

    public function countByTenant(int $tenantId): int
    {
        return $this->count('inquilino_id = ? AND status IN ("open","in_progress")', [$tenantId]);
    }

    private function buildFilters(array $filters): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'm.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[]  = 'm.prioridade = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['tenant_id'])) {
            $where[]  = 'm.inquilino_id = ?';
            $params[] = $filters['tenant_id'];
        }
        if (!empty($filters['property_id'])) {
            $where[]  = 'm.imovel_id = ?';
            $params[] = $filters['property_id'];
        }
        if (!empty($filters['contract_id'])) {
            $where[]  = 'm.contrato_id = ?';
            $params[] = $filters['contract_id'];
        }
        if (!empty($filters['search'])) {
            $like     = '%' . $filters['search'] . '%';
            $where[]  = '(m.titulo LIKE ? OR m.descricao LIKE ?)';
            $params[] = $like;
            $params[] = $like;
        }

        return [$where, $params];
    }
}

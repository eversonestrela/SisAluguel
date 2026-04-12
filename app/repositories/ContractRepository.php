<?php

namespace Repositories;

use Core\Database;

class ContractRepository extends BaseRepository
{
    protected string $table = 'contratos';

    protected string $selectClause =
        'id, imovel_id AS property_id, proprietario_id AS owner_id, inquilino_id AS tenant_id,
         data_inicio AS start_date, data_fim AS end_date,
         valor_aluguel AS rent_value, valor_deposito AS deposit_value,
         dia_pagamento AS payment_day, status, observacoes AS notes,
         caminho_documento AS document_path,
         criado_em AS created_at, atualizado_em AS updated_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'property_id'   => 'imovel_id',
            'owner_id'      => 'proprietario_id',
            'tenant_id'     => 'inquilino_id',
            'start_date'    => 'data_inicio',
            'end_date'      => 'data_fim',
            'rent_value'    => 'valor_aluguel',
            'deposit_value' => 'valor_deposito',
            'payment_day'   => 'dia_pagamento',
            'notes'         => 'observacoes',
            'document_path' => 'caminho_documento',
            'created_at'    => 'criado_em',
            'updated_at'    => 'atualizado_em',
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

        $sql = 'SELECT c.id,
                       c.imovel_id       AS property_id,
                       c.proprietario_id AS owner_id,
                       c.inquilino_id    AS tenant_id,
                       c.data_inicio     AS start_date,
                       c.data_fim        AS end_date,
                       c.valor_aluguel   AS rent_value,
                       c.valor_deposito  AS deposit_value,
                       c.dia_pagamento   AS payment_day,
                       c.status,
                       c.observacoes     AS notes,
                       c.caminho_documento AS document_path,
                       c.criado_em       AS created_at,
                       c.atualizado_em   AS updated_at,
                       p.titulo          AS property_title,
                       p.endereco        AS property_address,
                       p.cidade          AS property_city,
                       o.nome            AS owner_name,
                       t.nome            AS tenant_name,
                       t.email           AS tenant_email,
                       t.telefone        AS tenant_phone
                FROM contratos c
                INNER JOIN imoveis p   ON p.id = c.imovel_id
                INNER JOIN usuarios o  ON o.id = c.proprietario_id
                INNER JOIN usuarios t  ON t.id = c.inquilino_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY c.criado_em DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        return Database::query($sql, $params);
    }

    public function searchCount(array $filters = []): int
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = 'SELECT COUNT(*) as total FROM contratos c
                INNER JOIN imoveis p   ON p.id = c.imovel_id
                INNER JOIN usuarios o  ON o.id = c.proprietario_id
                INNER JOIN usuarios t  ON t.id = c.inquilino_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        return (int) (Database::queryOne($sql, $params)['total'] ?? 0);
    }

    public function findWithDetails(int $id): array|false
    {
        return Database::queryOne(
            'SELECT c.id,
                    c.imovel_id       AS property_id,
                    c.proprietario_id AS owner_id,
                    c.inquilino_id    AS tenant_id,
                    c.data_inicio     AS start_date,
                    c.data_fim        AS end_date,
                    c.valor_aluguel   AS rent_value,
                    c.valor_deposito  AS deposit_value,
                    c.dia_pagamento   AS payment_day,
                    c.status,
                    c.observacoes     AS notes,
                    c.caminho_documento AS document_path,
                    c.criado_em       AS created_at,
                    c.atualizado_em   AS updated_at,
                    p.titulo          AS property_title,
                    p.endereco        AS property_address,
                    p.numero          AS property_number,
                    p.bairro          AS property_neighborhood,
                    p.cidade          AS property_city,
                    p.estado          AS property_state,
                    p.cep             AS property_zip,
                    p.tipo            AS property_type,
                    o.nome            AS owner_name,
                    o.email           AS owner_email,
                    o.telefone        AS owner_phone,
                    t.nome            AS tenant_name,
                    t.email           AS tenant_email,
                    t.telefone        AS tenant_phone,
                    t.cpf             AS tenant_cpf
             FROM contratos c
             INNER JOIN imoveis p   ON p.id = c.imovel_id
             INNER JOIN usuarios o  ON o.id = c.proprietario_id
             INNER JOIN usuarios t  ON t.id = c.inquilino_id
             WHERE c.id = ? LIMIT 1',
            [$id]
        );
    }

    public function findByTenant(int $tenantId): array|false
    {
        return Database::queryOne(
            'SELECT c.id,
                    c.imovel_id       AS property_id,
                    c.proprietario_id AS owner_id,
                    c.inquilino_id    AS tenant_id,
                    c.data_inicio     AS start_date,
                    c.data_fim        AS end_date,
                    c.valor_aluguel   AS rent_value,
                    c.valor_deposito  AS deposit_value,
                    c.dia_pagamento   AS payment_day,
                    c.status,
                    c.observacoes     AS notes,
                    c.criado_em       AS created_at,
                    p.titulo          AS property_title,
                    p.endereco        AS property_address,
                    p.cidade          AS property_city,
                    o.nome            AS owner_name
             FROM contratos c
             INNER JOIN imoveis p   ON p.id = c.imovel_id
             INNER JOIN usuarios o  ON o.id = c.proprietario_id
             WHERE c.inquilino_id = ? AND c.status = "active"
             LIMIT 1',
            [$tenantId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function findByOwner(int $ownerId): array
    {
        return Database::query(
            'SELECT c.id,
                    c.imovel_id       AS property_id,
                    c.proprietario_id AS owner_id,
                    c.inquilino_id    AS tenant_id,
                    c.data_inicio     AS start_date,
                    c.data_fim        AS end_date,
                    c.valor_aluguel   AS rent_value,
                    c.dia_pagamento   AS payment_day,
                    c.status,
                    c.criado_em       AS created_at,
                    p.titulo          AS property_title,
                    t.nome            AS tenant_name
             FROM contratos c
             INNER JOIN imoveis p   ON p.id = c.imovel_id
             INNER JOIN usuarios t  ON t.id = c.inquilino_id
             WHERE c.proprietario_id = ?
             ORDER BY c.criado_em DESC',
            [$ownerId]
        );
    }

    public function countActive(): int
    {
        return $this->count('status = "active"');
    }

    private function buildFilters(array $filters): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'c.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['owner_id'])) {
            $where[]  = 'c.proprietario_id = ?';
            $params[] = $filters['owner_id'];
        }
        if (!empty($filters['tenant_id'])) {
            $where[]  = 'c.inquilino_id = ?';
            $params[] = $filters['tenant_id'];
        }
        if (!empty($filters['property_id'])) {
            $where[]  = 'c.imovel_id = ?';
            $params[] = $filters['property_id'];
        }
        if (!empty($filters['search'])) {
            $like     = '%' . $filters['search'] . '%';
            $where[]  = '(p.titulo LIKE ? OR o.nome LIKE ? OR t.nome LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        return [$where, $params];
    }
}

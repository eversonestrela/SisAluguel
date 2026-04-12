<?php

namespace Repositories;

use Core\Database;

class BoletoRepository extends BaseRepository
{
    protected string $table = 'boletos';

    protected string $selectClause =
        'id, contrato_id AS contract_id, mes_referencia AS reference_month,
         data_vencimento AS due_date, valor AS value,
         valor_multa AS fine_value, valor_juros AS interest_value, valor_total AS total_value,
         status, data_pagamento AS payment_date, descricao AS description,
         codigo_barras AS barcode, criado_em AS created_at, atualizado_em AS updated_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'contract_id'    => 'contrato_id',
            'reference_month'=> 'mes_referencia',
            'due_date'       => 'data_vencimento',
            'value'          => 'valor',
            'fine_value'     => 'valor_multa',
            'interest_value' => 'valor_juros',
            'total_value'    => 'valor_total',
            'payment_date'   => 'data_pagamento',
            'description'    => 'descricao',
            'barcode'        => 'codigo_barras',
            'created_at'     => 'criado_em',
            'updated_at'     => 'atualizado_em',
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

        $sql = 'SELECT b.id,
                       b.contrato_id      AS contract_id,
                       b.mes_referencia   AS reference_month,
                       b.data_vencimento  AS due_date,
                       b.valor            AS value,
                       b.valor_multa      AS fine_value,
                       b.valor_juros      AS interest_value,
                       b.valor_total      AS total_value,
                       b.status,
                       b.data_pagamento   AS payment_date,
                       b.codigo_barras    AS barcode,
                       b.criado_em        AS created_at,
                       c.dia_pagamento    AS payment_day,
                       p.titulo           AS property_title,
                       p.endereco         AS property_address,
                       o.nome             AS owner_name,
                       t.nome             AS tenant_name,
                       t.id               AS tenant_id
                FROM boletos b
                INNER JOIN contratos c  ON c.id = b.contrato_id
                INNER JOIN imoveis p    ON p.id = c.imovel_id
                INNER JOIN usuarios o   ON o.id = c.proprietario_id
                INNER JOIN usuarios t   ON t.id = c.inquilino_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY b.data_vencimento DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        return Database::query($sql, $params);
    }

    public function searchCount(array $filters = []): int
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = 'SELECT COUNT(*) as total
                FROM boletos b
                INNER JOIN contratos c  ON c.id = b.contrato_id
                INNER JOIN imoveis p    ON p.id = c.imovel_id
                INNER JOIN usuarios o   ON o.id = c.proprietario_id
                INNER JOIN usuarios t   ON t.id = c.inquilino_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        return (int) (Database::queryOne($sql, $params)['total'] ?? 0);
    }

    public function findWithDetails(int $id): array|false
    {
        return Database::queryOne(
            'SELECT b.id,
                    b.contrato_id      AS contract_id,
                    b.mes_referencia   AS reference_month,
                    b.data_vencimento  AS due_date,
                    b.valor            AS value,
                    b.valor_multa      AS fine_value,
                    b.valor_juros      AS interest_value,
                    b.valor_total      AS total_value,
                    b.status,
                    b.data_pagamento   AS payment_date,
                    b.descricao        AS description,
                    b.codigo_barras    AS barcode,
                    b.criado_em        AS created_at,
                    p.titulo           AS property_title,
                    p.endereco         AS property_address,
                    o.nome             AS owner_name,
                    t.nome             AS tenant_name,
                    t.id               AS tenant_id,
                    c.dia_pagamento    AS payment_day
             FROM boletos b
             INNER JOIN contratos c  ON c.id = b.contrato_id
             INNER JOIN imoveis p    ON p.id = c.imovel_id
             INNER JOIN usuarios o   ON o.id = c.proprietario_id
             INNER JOIN usuarios t   ON t.id = c.inquilino_id
             WHERE b.id = ? LIMIT 1',
            [$id]
        );
    }

    public function findByContract(int $contractId): array
    {
        return Database::query(
            "SELECT {$this->selectClause}
             FROM boletos WHERE contrato_id = ? ORDER BY data_vencimento DESC",
            [$contractId]
        );
    }

    public function existsForMonth(int $contractId, string $yearMonth): bool
    {
        $row = Database::queryOne(
            'SELECT id FROM boletos WHERE contrato_id = ? AND mes_referencia = ? LIMIT 1',
            [$contractId, $yearMonth]
        );
        return (bool) $row;
    }

    public function sumPaid(): float
    {
        $row = Database::queryOne(
            'SELECT COALESCE(SUM(valor_total),0) as total FROM boletos WHERE status = "paid"'
        );
        return (float) ($row['total'] ?? 0.0);
    }

    public function sumPaidByOwner(int $ownerId): float
    {
        $row = Database::queryOne(
            'SELECT COALESCE(SUM(b.valor_total),0) as total
             FROM boletos b
             INNER JOIN contratos c ON c.id = b.contrato_id
             WHERE c.proprietario_id = ? AND b.status = "paid"',
            [$ownerId]
        );
        return (float) ($row['total'] ?? 0.0);
    }

    public function countByStatus(string $status): int
    {
        return $this->count('status = ?', [$status]);
    }

    public function markOverdue(): void
    {
        Database::execute(
            'UPDATE boletos SET status = "overdue", atualizado_em = NOW()
             WHERE status = "pending" AND data_vencimento < CURDATE()'
        );
    }

    private function buildFilters(array $filters): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'b.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['contract_id'])) {
            $where[]  = 'b.contrato_id = ?';
            $params[] = $filters['contract_id'];
        }
        if (!empty($filters['tenant_id'])) {
            $where[]  = 'c.inquilino_id = ?';
            $params[] = $filters['tenant_id'];
        }
        if (!empty($filters['owner_id'])) {
            $where[]  = 'c.proprietario_id = ?';
            $params[] = $filters['owner_id'];
        }
        if (!empty($filters['year_month'])) {
            $where[]  = 'b.mes_referencia = ?';
            $params[] = $filters['year_month'];
        }
        if (!empty($filters['due_start'])) {
            $where[]  = 'b.data_vencimento >= ?';
            $params[] = $filters['due_start'];
        }
        if (!empty($filters['due_end'])) {
            $where[]  = 'b.data_vencimento <= ?';
            $params[] = $filters['due_end'];
        }

        return [$where, $params];
    }
}

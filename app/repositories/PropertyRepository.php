<?php

namespace Repositories;

use Core\Database;

class PropertyRepository extends BaseRepository
{
    protected string $table = 'imoveis';

    protected string $selectClause =
        'id, proprietario_id AS owner_id, titulo AS title, descricao AS description,
         endereco AS address, numero AS number, complemento AS complement,
         bairro AS neighborhood, cidade AS city, estado AS state, cep AS zip,
         tipo AS type, quartos AS bedrooms, banheiros AS bathrooms, vagas AS parking,
         area, valor_aluguel AS rent_value, valor_deposito AS deposit_value,
         status, foto AS photo, criado_em AS created_at, atualizado_em AS updated_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'owner_id'      => 'proprietario_id',
            'title'         => 'titulo',
            'description'   => 'descricao',
            'address'       => 'endereco',
            'number'        => 'numero',
            'complement'    => 'complemento',
            'neighborhood'  => 'bairro',
            'city'          => 'cidade',
            'state'         => 'estado',
            'zip'           => 'cep',
            'type'          => 'tipo',
            'bedrooms'      => 'quartos',
            'bathrooms'     => 'banheiros',
            'parking'       => 'vagas',
            'rent_value'    => 'valor_aluguel',
            'deposit_value' => 'valor_deposito',
            'photo'         => 'foto',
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

        $sql = "SELECT p.id,
                       p.proprietario_id AS owner_id,
                       p.titulo          AS title,
                       p.descricao       AS description,
                       p.endereco        AS address,
                       p.numero          AS number,
                       p.complemento     AS complement,
                       p.bairro          AS neighborhood,
                       p.cidade          AS city,
                       p.estado          AS state,
                       p.cep             AS zip,
                       p.tipo            AS type,
                       p.quartos         AS bedrooms,
                       p.banheiros       AS bathrooms,
                       p.vagas           AS parking,
                       p.area,
                       p.valor_aluguel   AS rent_value,
                       p.valor_deposito  AS deposit_value,
                       p.status, p.foto AS photo,
                       p.criado_em       AS created_at,
                       p.atualizado_em   AS updated_at,
                       u.nome            AS owner_name
                FROM imoveis p
                INNER JOIN usuarios u ON u.id = p.proprietario_id";
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY p.criado_em DESC LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        return Database::query($sql, $params);
    }

    public function searchCount(array $filters = []): int
    {
        [$where, $params] = $this->buildFilters($filters);
        $sql = 'SELECT COUNT(*) as total FROM imoveis p';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        return (int) (Database::queryOne($sql, $params)['total'] ?? 0);
    }

    /** @return array<int,array<string,mixed>> */
    public function findByOwner(int $ownerId): array
    {
        return Database::query(
            "SELECT {$this->selectClause}
             FROM imoveis WHERE proprietario_id = ? ORDER BY titulo",
            [$ownerId]
        );
    }

    public function findWithOwner(int $id): array|false
    {
        return Database::queryOne(
            "SELECT p.id,
                    p.proprietario_id AS owner_id,
                    p.titulo AS title, p.descricao AS description,
                    p.endereco AS address, p.numero AS number,
                    p.complemento AS complement, p.bairro AS neighborhood,
                    p.cidade AS city, p.estado AS state, p.cep AS zip,
                    p.tipo AS type, p.quartos AS bedrooms, p.banheiros AS bathrooms,
                    p.vagas AS parking, p.area,
                    p.valor_aluguel AS rent_value, p.valor_deposito AS deposit_value,
                    p.status, p.foto AS photo,
                    p.criado_em AS created_at, p.atualizado_em AS updated_at,
                    u.nome AS owner_name, u.email AS owner_email, u.telefone AS owner_phone
             FROM imoveis p
             INNER JOIN usuarios u ON u.id = p.proprietario_id
             WHERE p.id = ? LIMIT 1",
            [$id]
        );
    }

    /** @return array<string,int> */
    public function countByStatus(): array
    {
        $rows = Database::query(
            'SELECT status, COUNT(*) as total FROM imoveis GROUP BY status'
        );
        $result = [];
        foreach ($rows as $r) {
            $result[$r['status']] = (int) $r['total'];
        }
        return $result;
    }

    private function buildFilters(array $filters): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['owner_id'])) {
            $where[]  = 'p.proprietario_id = ?';
            $params[] = $filters['owner_id'];
        }
        if (!empty($filters['status'])) {
            $where[]  = 'p.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['type'])) {
            $where[]  = 'p.tipo = ?';
            $params[] = $filters['type'];
        }
        if (!empty($filters['city'])) {
            $where[]  = 'p.cidade LIKE ?';
            $params[] = '%' . $filters['city'] . '%';
        }
        if (!empty($filters['search'])) {
            $like     = '%' . $filters['search'] . '%';
            $where[]  = '(p.titulo LIKE ? OR p.endereco LIKE ? OR p.bairro LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        return [$where, $params];
    }
}

<?php

namespace Repositories;

use Core\Database;

abstract class BaseRepository
{
    protected string $table;
    protected string $primaryKey = 'id';

    /**
     * Cláusula SELECT com aliases para compatibilidade com o código PHP.
     * Subclasses devem sobrescrever com a lista completa de colunas traduzidas.
     */
    protected string $selectClause = '*';

    // ----------------------------------------------------------------
    // Base CRUD
    // ----------------------------------------------------------------

    /** @return array<string,mixed>|false */
    public function findById(int $id): array|false
    {
        return Database::queryOne(
            "SELECT {$this->selectClause} FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1",
            [$id]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function findAll(string $orderBy = '', int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT {$this->selectClause} FROM `{$this->table}`";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        if ($limit)   $sql .= " LIMIT {$limit} OFFSET {$offset}";
        return Database::query($sql);
    }

    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM `{$this->table}`";
        if ($where) $sql .= " WHERE {$where}";
        $row = Database::queryOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Traduz chaves em inglês (usadas no PHP) para nomes de colunas em português (no BD).
     * Subclasses devem sobrescrever para definir o mapeamento.
     * @param array<string,mixed> $data
     * @return array<string,mixed>
     */
    protected function translateColumns(array $data): array
    {
        return $data;
    }

    /** @param array<string,mixed> $data */
    public function insert(array $data): int
    {
        $data   = $this->translateColumns($data);
        $cols   = implode(', ', array_map(fn($k) => "`{$k}`", array_keys($data)));
        $places = implode(', ', array_fill(0, count($data), '?'));
        Database::execute(
            "INSERT INTO `{$this->table}` ({$cols}) VALUES ({$places})",
            array_values($data)
        );
        return (int) Database::lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public function update(int $id, array $data): int
    {
        $data = $this->translateColumns($data);
        $sets = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        return Database::execute(
            "UPDATE `{$this->table}` SET {$sets} WHERE `{$this->primaryKey}` = ?",
            [...array_values($data), $id]
        );
    }

    public function delete(int $id): int
    {
        return Database::execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }
}

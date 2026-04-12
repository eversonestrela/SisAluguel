<?php

namespace Repositories;

use Core\Database;

class UserRepository extends BaseRepository
{
    protected string $table = 'usuarios';

    protected string $selectClause =
        'id, nome AS name, email, senha AS password, perfil AS role,
         telefone AS phone, cpf, endereco AS address, cidade AS city,
         estado AS state, status, avatar,
         criado_em AS created_at, atualizado_em AS updated_at';

    protected function translateColumns(array $data): array
    {
        $map = [
            'name'       => 'nome',
            'password'   => 'senha',
            'role'       => 'perfil',
            'phone'      => 'telefone',
            'address'    => 'endereco',
            'city'       => 'cidade',
            'state'      => 'estado',
            'created_at' => 'criado_em',
            'updated_at' => 'atualizado_em',
        ];
        $out = [];
        foreach ($data as $k => $v) {
            $out[$map[$k] ?? $k] = $v;
        }
        return $out;
    }

    public function findByEmail(string $email): array|false
    {
        return Database::queryOne(
            "SELECT {$this->selectClause} FROM usuarios WHERE email = ? LIMIT 1",
            [$email]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function findByRole(string $role): array
    {
        return Database::query(
            "SELECT id, nome AS name, email, telefone AS phone, cpf, status
             FROM usuarios WHERE perfil = ? ORDER BY nome",
            [$role]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public function search(string $search, string $role = '', int $limit = 15, int $offset = 0): array
    {
        $params = [];
        $where  = [];

        if ($search) {
            $where[]  = '(nome LIKE ? OR email LIKE ? OR cpf LIKE ?)';
            $like     = "%{$search}%";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($role) {
            $where[]  = 'perfil = ?';
            $params[] = $role;
        }

        $sql = "SELECT {$this->selectClause} FROM usuarios";
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY nome LIMIT ? OFFSET ?';
        $params[] = $limit;
        $params[] = $offset;

        return Database::query($sql, $params);
    }

    public function searchCount(string $search, string $role = ''): int
    {
        $params = [];
        $where  = [];

        if ($search) {
            $where[]  = '(nome LIKE ? OR email LIKE ? OR cpf LIKE ?)';
            $like     = "%{$search}%";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($role) {
            $where[]  = 'perfil = ?';
            $params[] = $role;
        }

        $sql = 'SELECT COUNT(*) as total FROM usuarios';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $row = Database::queryOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }
}

<?php

namespace Services;

use Repositories\UserRepository;
use Core\Auth;
use Core\Logger;

class AuthService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);

        if (!$user || $user['status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        Auth::login($user);
        Logger::log('login', "Login realizado: {$user['email']}");
        return true;
    }

    public function logout(): void
    {
        Logger::log('logout', 'Logout realizado.');
        Auth::logout();
    }

    public function register(array $data): int
    {
        $hashed = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);

        return $this->users->insert([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $hashed,
            'role'     => $data['role']       ?? 'tenant',
            'phone'    => $data['phone']      ?? null,
            'cpf'      => $data['cpf']        ?? null,
            'address'  => $data['address']    ?? null,
            'city'     => $data['city']       ?? null,
            'state'    => $data['state']      ?? null,
            'status'   => 'active',
        ]);
    }

    public function changePassword(int $userId, string $newPassword): void
    {
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->users->update($userId, ['password' => $hashed]);
        Logger::log('password_changed', "Senha alterada para usuário #{$userId}");
    }
}

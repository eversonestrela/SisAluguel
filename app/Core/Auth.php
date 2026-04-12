<?php

namespace Core;

class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    /** @return array<string,mixed>|null */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isOwner(): bool
    {
        return self::role() === 'owner';
    }

    public static function isTenant(): bool
    {
        return self::role() === 'tenant';
    }

    public static function hasRole(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    /**
     * @param array<string,mixed> $userData
     */
    public static function login(array $userData): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'   => $userData['id'],
            'name' => $userData['name'],
            'email'=> $userData['email'],
            'role' => $userData['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::setFlash('warning', 'Faça login para continuar.');
            header('Location: /login');
            exit;
        }
    }
}

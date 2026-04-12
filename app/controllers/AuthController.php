<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Services\AuthService;

class AuthController extends Controller
{
    private AuthService $service;

    public function __construct()
    {
        $this->service = new AuthService();
    }

    public function showLogin(array $params): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/login', ['pageTitle' => 'Entrar'], 'auth');
    }

    public function login(array $params): void
    {
        $this->verifyCsrf();

        $email    = $this->input('email', '');
        $password = $this->input('password', '');

        if (empty($email) || empty($password)) {
            $this->flash('danger', 'Preencha e-mail e senha.');
            $this->redirect('/login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('danger', 'E-mail inválido.');
            $this->redirect('/login');
        }

        if ($this->service->attempt($email, $password)) {
            $this->redirect('/dashboard');
        } else {
            $this->flash('danger', 'E-mail ou senha incorretos.');
            $this->redirect('/login');
        }
    }

    public function logout(array $params): void
    {
        $this->service->logout();
        $this->redirect('/login');
    }
}

<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\UserRepository;
use Services\AuthService;

class UserController extends Controller
{
    private UserRepository $repo;
    private AuthService    $authService;

    public function __construct()
    {
        $this->repo        = new UserRepository();
        $this->authService = new AuthService();
    }

    public function index(array $params): void
    {
        $this->requireRole('admin');

        $search = $this->input('search', '');
        $role   = $this->input('role', '');
        $total  = $this->repo->searchCount($search, $role);
        $paging = \paginate($total);
        $users  = $this->repo->search($search, $role, $paging['per_page'], $paging['offset']);

        $this->render('users/index', [
            'pageTitle' => 'Usuários',
            'users'     => $users,
            'search'    => $search,
            'roleFilter'=> $role,
            'paging'    => $paging,
        ]);
    }

    public function create(array $params): void
    {
        $this->requireRole('admin');
        $this->render('users/form', ['pageTitle' => 'Novo Usuário', 'user' => [], 'isEdit' => false]);
    }

    public function store(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        [$data, $errors] = $this->validateForm();
        if ($errors) { $this->flash('danger', implode('<br>', $errors)); $this->redirect('/users/create'); }

        $emailExists = $this->repo->findByEmail($data['email']);
        if ($emailExists) { $this->flash('danger','E-mail já cadastrado.'); $this->redirect('/users/create'); }

        $id = $this->authService->register($data);
        $this->flash('success', 'Usuário criado com sucesso!');
        $this->redirect("/users/{$id}/edit");
    }

    public function edit(array $params): void
    {
        $this->requireRole('admin');
        $user = $this->repo->findById((int) $params['id']);
        if (!$user) { $this->flash('danger','Usuário não encontrado.'); $this->redirect('/users'); }

        $this->render('users/form', [
            'pageTitle' => 'Editar Usuário',
            'user'      => $user,
            'isEdit'    => true,
        ]);
    }

    public function update(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $id   = (int) $params['id'];
        $user = $this->repo->findById($id);
        if (!$user) { $this->flash('danger','Usuário não encontrado.'); $this->redirect('/users'); }

        $update = [
            'name'   => $this->input('name'),
            'email'  => $this->input('email'),
            'role'   => $this->input('role'),
            'phone'  => $this->input('phone'),
            'cpf'    => $this->input('cpf'),
            'status' => $this->input('status', 'active'),
        ];

        if (!empty($this->input('password'))) {
            $this->authService->changePassword($id, $this->input('password'));
        }

        $this->repo->update($id, $update);
        $this->flash('success', 'Usuário atualizado.');
        $this->redirect("/users/{$id}/edit");
    }

    public function profile(array $params): void
    {
        Auth::requireAuth();
        $user = $this->repo->findById(Auth::id());

        $this->render('users/profile', [
            'pageTitle' => 'Meu Perfil',
            'user'      => $user,
        ]);
    }

    public function updateProfile(array $params): void
    {
        Auth::requireAuth();
        $this->verifyCsrf();

        $update = [
            'name'    => $this->input('name'),
            'phone'   => $this->input('phone'),
            'address' => $this->input('address'),
            'city'    => $this->input('city'),
            'state'   => $this->input('state'),
        ];

        $this->repo->update(Auth::id(), $update);

        if (!empty($this->input('password')) && !empty($this->input('password_confirm'))) {
            if ($this->input('password') !== $this->input('password_confirm')) {
                $this->flash('danger', 'As senhas não coincidem.');
                $this->redirect('/profile');
            }
            $this->authService->changePassword(Auth::id(), $this->input('password'));
        }

        // Update session name
        $_SESSION['user']['name'] = $update['name'];
        $this->flash('success', 'Perfil atualizado com sucesso!');
        $this->redirect('/profile');
    }

    public function delete(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $id = (int) $params['id'];
        if ($id === Auth::id()) {
            $this->flash('danger', 'Você não pode inativar a si mesmo.');
            $this->redirect('/users');
        }

        $this->repo->update($id, ['status' => 'inactive']);
        $this->flash('success', 'Usuário inativado.');
        $this->redirect('/users');
    }

    // ----------------------------------------------------------------

    private function validateForm(): array
    {
        $data = [
            'name'     => $this->input('name'),
            'email'    => $this->input('email'),
            'password' => $this->input('password'),
            'role'     => $this->input('role', 'tenant'),
            'phone'    => $this->input('phone'),
            'cpf'      => $this->input('cpf'),
            'status'   => $this->input('status', 'active'),
        ];

        $errors = [];
        if (empty($data['name']))     $errors[] = 'Nome obrigatório.';
        if (empty($data['email']))    $errors[] = 'E-mail obrigatório.';
        if (empty($data['password'])) $errors[] = 'Senha obrigatória.';
        if (strlen($data['password'] ?? '') < 6) $errors[] = 'Senha muito curta (mínimo 6 caracteres).';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';

        return [$data, $errors];
    }
}

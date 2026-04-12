<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\NoticeRepository;

class NoticeController extends Controller
{
    private NoticeRepository $repo;

    public function __construct()
    {
        $this->repo = new NoticeRepository();
    }

    public function index(array $params): void
    {
        Auth::requireAuth();

        $total   = $this->repo->countForUser(Auth::role());
        $paging  = \paginate($total, 10);
        $notices = Auth::isAdmin()
            ? $this->repo->findAll('', $paging['per_page'], $paging['offset'])
            : $this->repo->findForUser(Auth::role(), $paging['per_page'], $paging['offset']);

        $this->render('notices/index', [
            'pageTitle' => 'Avisos',
            'notices'   => $notices,
            'paging'    => $paging,
        ]);
    }

    public function create(array $params): void
    {
        $this->requireRole('admin');
        $this->render('notices/form', ['pageTitle' => 'Novo Aviso', 'notice' => [], 'isEdit' => false]);
    }

    public function store(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $title   = $this->input('title');
        $content = $this->input('content');
        $target  = $this->input('target', 'all');

        if (empty($title) || empty($content)) {
            $this->flash('danger', 'Título e conteúdo são obrigatórios.');
            $this->redirect('/notices/create');
        }

        $this->repo->insert([
            'author_id' => Auth::id(),
            'title'     => $title,
            'content'   => $content,
            'target'    => $target,
        ]);

        $this->flash('success', 'Aviso publicado com sucesso!');
        $this->redirect('/notices');
    }

    public function edit(array $params): void
    {
        $this->requireRole('admin');
        $notice = $this->repo->findById((int) $params['id']);
        if (!$notice) { $this->flash('danger','Aviso não encontrado.'); $this->redirect('/notices'); }

        $this->render('notices/form', [
            'pageTitle' => 'Editar Aviso',
            'notice'    => $notice,
            'isEdit'    => true,
        ]);
    }

    public function update(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $id = (int) $params['id'];

        $this->repo->update($id, [
            'title'   => $this->input('title'),
            'content' => $this->input('content'),
            'target'  => $this->input('target', 'all'),
        ]);

        $this->flash('success', 'Aviso atualizado.');
        $this->redirect('/notices');
    }

    public function delete(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $this->repo->delete((int) $params['id']);
        $this->flash('success', 'Aviso removido.');
        $this->redirect('/notices');
    }
}

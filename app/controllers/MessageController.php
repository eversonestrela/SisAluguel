<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\MessageRepository;
use Repositories\UserRepository;
use Services\MessageService;

class MessageController extends Controller
{
    private MessageRepository $repo;
    private MessageService    $service;
    private UserRepository    $users;

    public function __construct()
    {
        $this->repo    = new MessageRepository();
        $this->service = new MessageService();
        $this->users   = new UserRepository();
    }

    public function inbox(array $params): void
    {
        Auth::requireAuth();
        $total   = $this->repo->countInbox(Auth::id());
        $paging  = \paginate($total, 20);
        $messages= $this->repo->getInbox(Auth::id(), $paging['per_page'], $paging['offset']);

        $this->render('messages/inbox', [
            'pageTitle' => 'Caixa de Entrada',
            'messages'  => $messages,
            'paging'    => $paging,
            'tab'       => 'inbox',
        ]);
    }

    public function sent(array $params): void
    {
        Auth::requireAuth();
        $messages= $this->repo->getSent(Auth::id(), 50);

        $this->render('messages/inbox', [
            'pageTitle' => 'Mensagens Enviadas',
            'messages'  => $messages,
            'paging'    => ['current_page'=>1,'last_page'=>1,'total'=>count($messages),'per_page'=>50,'offset'=>0],
            'tab'       => 'sent',
        ]);
    }

    public function show(array $params): void
    {
        Auth::requireAuth();
        $msg = $this->repo->findWithUsers((int) $params['id']);
        if (!$msg) { $this->flash('danger','Mensagem não encontrada.'); $this->redirect('/messages'); }

        if ((int)$msg['sender_id'] !== Auth::id() && (int)$msg['receiver_id'] !== Auth::id()) {
            $this->flash('danger','Acesso não autorizado.'); $this->redirect('/messages');
        }

        $this->service->markRead((int)$params['id'], Auth::id());

        $this->render('messages/show', ['pageTitle' => h($msg['subject']), 'message' => $msg]);
    }

    public function compose(array $params): void
    {
        Auth::requireAuth();

        $role = Auth::role();
        if ($role === 'tenant') {
            $contacts = $this->users->findByRole('owner');
        } elseif ($role === 'owner') {
            $contacts = $this->users->findByRole('tenant');
        } else {
            // Admin can message anyone
            $all = $this->users->search('', '', 200);
            $contacts = array_filter($all, fn($u) => (int)$u['id'] !== Auth::id());
            $contacts = array_values($contacts);
        }

        $toId = (int)($params['id'] ?? $this->input('to', 0));

        $this->render('messages/compose', [
            'pageTitle'  => 'Nova Mensagem',
            'contacts'   => $contacts,
            'toId'       => $toId,
        ]);
    }

    public function send(array $params): void
    {
        Auth::requireAuth();
        $this->verifyCsrf();

        $receiverId = (int) $this->input('receiver_id');
        $subject    = $this->input('subject');
        $body       = $this->input('body');

        if (!$receiverId || empty($subject) || empty($body)) {
            $this->flash('danger', 'Preencha todos os campos.');
            $this->redirect('/messages/compose');
        }

        $receiver = $this->users->findById($receiverId);
        if (!$receiver) { $this->flash('danger','Destinatário não encontrado.'); $this->redirect('/messages/compose'); }

        $this->service->send(Auth::id(), $receiverId, $subject, $body);
        $this->flash('success', 'Mensagem enviada!');
        $this->redirect('/messages');
    }
}

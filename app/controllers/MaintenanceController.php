<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\MaintenanceRepository;
use Repositories\ContractRepository;
use Services\MaintenanceService;

class MaintenanceController extends Controller
{
    private MaintenanceRepository $repo;
    private MaintenanceService    $service;
    private ContractRepository    $contracts;

    public function __construct()
    {
        $this->repo      = new MaintenanceRepository();
        $this->service   = new MaintenanceService();
        $this->contracts = new ContractRepository();
    }

    public function index(array $params): void
    {
        Auth::requireAuth();

        $filters = [
            'status'   => $this->input('status', ''),
            'priority' => $this->input('priority', ''),
            'search'   => $this->input('search', ''),
        ];
        if (Auth::isTenant()) $filters['tenant_id'] = Auth::id();

        $total        = $this->repo->searchCount($filters);
        $paging       = \paginate($total);
        $maintenances = $this->repo->search($filters, $paging['per_page'], $paging['offset']);

        $this->render('maintenances/index', [
            'pageTitle'    => 'Manutenções',
            'maintenances' => $maintenances,
            'filters'      => $filters,
            'paging'       => $paging,
        ]);
    }

    public function show(array $params): void
    {
        Auth::requireAuth();
        $m = $this->repo->findWithDetails((int) $params['id']);
        if (!$m) { $this->flash('danger','Chamado não encontrado.'); $this->redirect('/maintenances'); }

        if (Auth::isTenant() && (int)$m['tenant_id'] !== Auth::id()) {
            $this->flash('danger','Acesso não autorizado.'); $this->redirect('/maintenances');
        }

        $this->render('maintenances/show', ['pageTitle' => 'Chamado #' . $m['id'], 'maintenance' => $m]);
    }

    public function create(array $params): void
    {
        $this->requireRole('tenant');
        $contract = $this->contracts->findByTenant(Auth::id());
        if (!$contract) {
            $this->flash('warning', 'Você não possui contrato ativo para abrir chamado.');
            $this->redirect('/maintenances');
        }
        $this->render('maintenances/form', ['pageTitle' => 'Novo Chamado', 'contract' => $contract]);
    }

    public function store(array $params): void
    {
        $this->requireRole('tenant');
        $this->verifyCsrf();

        $contract = $this->contracts->findByTenant(Auth::id());
        if (!$contract) { $this->flash('danger','Sem contrato ativo.'); $this->redirect('/maintenances'); }

        $data = [
            'contract_id' => $contract['id'],
            'tenant_id'   => Auth::id(),
            'property_id' => $contract['property_id'],
            'title'       => $this->input('title'),
            'description' => $this->input('description'),
            'category'    => $this->input('category', 'other'),
            'priority'    => $this->input('priority', 'medium'),
        ];

        if (empty($data['title']) || empty($data['description'])) {
            $this->flash('danger', 'Título e descrição são obrigatórios.');
            $this->redirect('/maintenances/create');
        }

        try {
            $id = $this->service->open($data);
            $this->flash('success', 'Chamado aberto com sucesso!');
            $this->redirect("/maintenances/{$id}");
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect('/maintenances/create');
        }
    }

    public function updateStatus(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $id     = (int) $params['id'];
        $status = $this->input('status');
        $notes  = $this->input('admin_notes', '');

        $allowed = ['open', 'in_progress', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            $this->flash('danger', 'Status inválido.');
            $this->redirect("/maintenances/{$id}");
        }

        try {
            $this->service->updateStatus($id, $status, $notes, Auth::id());
            $this->flash('success', 'Chamado atualizado.');
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
        }

        $this->redirect("/maintenances/{$id}");
    }
}

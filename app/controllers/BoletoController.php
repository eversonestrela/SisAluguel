<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\BoletoRepository;
use Repositories\ContractRepository;
use Services\BoletoService;

class BoletoController extends Controller
{
    private BoletoRepository   $repo;
    private BoletoService      $service;
    private ContractRepository $contracts;

    public function __construct()
    {
        $this->repo      = new BoletoRepository();
        $this->service   = new BoletoService();
        $this->contracts = new ContractRepository();
    }

    public function index(array $params): void
    {
        Auth::requireAuth();

        $this->service->markOverdue();

        $filters = [
            'status'   => $this->input('status', ''),
            'search'   => $this->input('search', ''),
        ];
        if (Auth::isOwner())  $filters['owner_id']  = Auth::id();
        if (Auth::isTenant()) $filters['tenant_id'] = Auth::id();

        $total   = $this->repo->searchCount($filters);
        $paging  = \paginate($total);
        $boletos = $this->repo->search($filters, $paging['per_page'], $paging['offset']);

        $this->render('boletos/index', [
            'pageTitle' => 'Boletos',
            'boletos'   => $boletos,
            'filters'   => $filters,
            'paging'    => $paging,
        ]);
    }

    public function show(array $params): void
    {
        Auth::requireAuth();
        $boleto = $this->repo->findWithDetails((int) $params['id']);
        if (!$boleto) { $this->flash('danger','Boleto não encontrado.'); $this->redirect('/boletos'); }

        $this->canAccess($boleto);
        $this->render('boletos/show', ['pageTitle' => 'Boleto #' . $boleto['id'], 'boleto' => $boleto]);
    }

    public function create(array $params): void
    {
        $this->requireRole('admin');

        $contracts = $this->contracts->search(['status' => 'active'], 200);
        $this->render('boletos/form', [
            'pageTitle' => 'Gerar Boleto',
            'contracts' => $contracts,
        ]);
    }

    public function store(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $contractId = (int) $this->input('contract_id');
        $mode       = $this->input('mode', 'single');

        try {
            if ($mode === 'batch') {
                $from  = $this->input('from_month');
                $to    = $this->input('to_month');
                $count = $this->service->generateBatch($contractId, $from, $to, Auth::id());
                $this->flash('success', "{$count} boleto(s) gerado(s) com sucesso!");
            } else {
                $ref = $this->input('reference_month');
                $id  = $this->service->generate($contractId, $ref, Auth::id());
                $this->flash('success', 'Boleto gerado com sucesso!');
            }
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
        }

        $this->redirect('/boletos');
    }

    public function markPaid(array $params): void
    {
        $this->requireRole('admin', 'tenant');
        $this->verifyCsrf();

        $id          = (int) $params['id'];
        $paymentDate = $this->input('payment_date', date('Y-m-d'));

        $boleto = $this->repo->findById($id);
        if (!$boleto) { $this->flash('danger','Boleto não encontrado.'); $this->redirect('/boletos'); }

        // Tenant can only mark their own
        if (Auth::isTenant()) {
            $contract = $this->contracts->findById((int)$boleto['contract_id']);
            if (!$contract || (int)$contract['tenant_id'] !== Auth::id()) {
                $this->flash('danger','Acesso não autorizado.'); $this->redirect('/boletos');
            }
        }

        try {
            $this->service->markPaid($id, $paymentDate, Auth::id());
            $this->flash('success', 'Boleto marcado como pago!');
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
        }

        $this->redirect('/boletos');
    }

    // ----------------------------------------------------------------

    private function canAccess(array $boleto): void
    {
        if (Auth::isAdmin()) return;
        if (Auth::isTenant() && (int)$boleto['tenant_id'] === Auth::id()) return;
        if (Auth::isOwner()  && (int)$boleto['owner_id']  === Auth::id()) return; // boleto has owner from join
        $this->flash('danger','Acesso não autorizado.');
        $this->redirect('/boletos');
    }
}

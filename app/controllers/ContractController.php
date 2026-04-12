<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\ContractRepository;
use Repositories\PropertyRepository;
use Repositories\UserRepository;
use Services\ContractService;

class ContractController extends Controller
{
    private ContractRepository $repo;
    private ContractService    $service;
    private PropertyRepository $properties;
    private UserRepository     $users;

    public function __construct()
    {
        $this->repo       = new ContractRepository();
        $this->service    = new ContractService();
        $this->properties = new PropertyRepository();
        $this->users      = new UserRepository();
    }

    public function index(array $params): void
    {
        Auth::requireAuth();

        $filters = ['search' => $this->input('search', ''), 'status' => $this->input('status', '')];
        if (Auth::isOwner())  $filters['owner_id']  = Auth::id();
        if (Auth::isTenant()) $filters['tenant_id'] = Auth::id();

        $total      = $this->repo->searchCount($filters);
        $paging     = \paginate($total);
        $contracts  = $this->repo->search($filters, $paging['per_page'], $paging['offset']);

        $this->render('contracts/index', [
            'pageTitle' => 'Contratos',
            'contracts' => $contracts,
            'filters'   => $filters,
            'paging'    => $paging,
        ]);
    }

    public function show(array $params): void
    {
        Auth::requireAuth();
        $contract = $this->repo->findWithDetails((int) $params['id']);
        if (!$contract) { $this->flash('danger','Contrato não encontrado.'); $this->redirect('/contracts'); }
        $this->canAccess($contract);

        $this->render('contracts/show', ['pageTitle' => 'Contrato #' . $contract['id'], 'contract' => $contract]);
    }

    public function create(array $params): void
    {
        $this->requireRole('admin');
        $properties = $this->properties->findAll('title');
        $tenants    = $this->users->findByRole('tenant');
        $owners     = $this->users->findByRole('owner');

        $this->render('contracts/form', [
            'pageTitle'  => 'Novo Contrato',
            'contract'   => [],
            'properties' => $properties,
            'tenants'    => $tenants,
            'owners'     => $owners,
            'isEdit'     => false,
        ]);
    }

    public function store(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();

        $data = [
            'property_id'   => (int) $this->input('property_id'),
            'owner_id'      => (int) $this->input('owner_id'),
            'tenant_id'     => (int) $this->input('tenant_id'),
            'start_date'    => $this->input('start_date'),
            'end_date'      => $this->input('end_date'),
            'rent_value'    => str_replace(['.', ','], ['', '.'], $this->input('rent_value', '0')),
            'deposit_value' => str_replace(['.', ','], ['', '.'], $this->input('deposit_value', '0')),
            'payment_day'   => (int) $this->input('payment_day', 5),
            'notes'         => $this->input('notes', ''),
        ];

        $errors = $this->validateContract($data);
        if ($errors) {
            $this->flash('danger', implode('<br>', $errors));
            $this->redirect('/contracts/create');
        }

        try {
            $id = $this->service->create($data, Auth::id());
            if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
                $this->service->uploadDocument($id, $_FILES['document']);
            }
            $this->flash('success', 'Contrato criado com sucesso!');
            $this->redirect("/contracts/{$id}");
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect('/contracts/create');
        }
    }

    public function cancel(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $this->service->cancel((int) $params['id'], Auth::id());
        $this->flash('success', 'Contrato cancelado.');
        $this->redirect('/contracts');
    }

    public function uploadDoc(array $params): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $id = (int) $params['id'];

        try {
            $this->service->uploadDocument($id, $_FILES['document']);
            $this->flash('success', 'Documento enviado com sucesso!');
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirect("/contracts/{$id}");
    }

    // ----------------------------------------------------------------

    private function validateContract(array $data): array
    {
        $errors = [];
        if (!$data['property_id']) $errors[] = 'Imóvel obrigatório.';
        if (!$data['owner_id'])    $errors[] = 'Proprietário obrigatório.';
        if (!$data['tenant_id'])   $errors[] = 'Inquilino obrigatório.';
        if (!$data['start_date'])  $errors[] = 'Data de início obrigatória.';
        if (!$data['end_date'])    $errors[] = 'Data de término obrigatória.';
        if ((float)$data['rent_value'] <= 0) $errors[] = 'Valor do aluguel inválido.';
        return $errors;
    }

    private function canAccess(array $contract): void
    {
        if (Auth::isAdmin()) return;
        if (Auth::isOwner()  && (int)$contract['owner_id']  === Auth::id()) return;
        if (Auth::isTenant() && (int)$contract['tenant_id'] === Auth::id()) return;
        $this->flash('danger', 'Acesso não autorizado.');
        $this->redirect('/contracts');
    }
}

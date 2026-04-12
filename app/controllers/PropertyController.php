<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Repositories\PropertyRepository;
use Repositories\UserRepository;
use Services\PropertyService;

class PropertyController extends Controller
{
    private PropertyRepository $repo;
    private PropertyService    $service;
    private UserRepository     $users;

    public function __construct()
    {
        $this->repo    = new PropertyRepository();
        $this->service = new PropertyService();
        $this->users   = new UserRepository();
    }

    public function index(array $params): void
    {
        Auth::requireAuth();

        $filters = [
            'status' => $this->input('status', ''),
            'type'   => $this->input('type',   ''),
            'search' => $this->input('search',  ''),
        ];

        // Owners only see their own
        if (Auth::isOwner()) {
            $filters['owner_id'] = Auth::id();
        }

        $perPage = 15;
        $total   = $this->repo->searchCount($filters);
        $paging  = \paginate($total, $perPage);

        $properties = $this->repo->search($filters, $paging['per_page'], $paging['offset']);

        $this->render('properties/index', [
            'pageTitle'  => 'Imóveis',
            'properties' => $properties,
            'filters'    => $filters,
            'paging'     => $paging,
        ]);
    }

    public function show(array $params): void
    {
        Auth::requireAuth();

        $property = $this->repo->findWithOwner((int) $params['id']);
        if (!$property) {
            $this->flash('danger', 'Imóvel não encontrado.');
            $this->redirect('/properties');
        }

        $this->canAccessProperty($property);

        $this->render('properties/show', [
            'pageTitle' => h($property['title']),
            'property'  => $property,
        ]);
    }

    public function create(array $params): void
    {
        $this->requireRole('admin', 'owner');

        $owners = $this->users->findByRole('owner');
        $this->render('properties/form', [
            'pageTitle' => 'Novo Imóvel',
            'property'  => [],
            'owners'    => $owners,
            'isEdit'    => false,
        ]);
    }

    public function store(array $params): void
    {
        $this->requireRole('admin', 'owner');
        $this->verifyCsrf();

        $ownerId = Auth::isAdmin()
            ? (int) $this->input('owner_id')
            : Auth::id();

        try {
            [$data, $errors] = $this->validateProperty($ownerId);
            if ($errors) {
                $this->backWithErrors('/properties/create', implode('<br>', $errors));
            }

            $photo = $_FILES['photo'] ?? null;
            $id    = $this->service->create($data, $photo);
            $this->flash('success', 'Imóvel cadastrado com sucesso!');
            $this->redirect("/properties/{$id}");
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect('/properties/create');
        }
    }

    public function edit(array $params): void
    {
        $this->requireRole('admin', 'owner');

        $property = $this->repo->findById((int) $params['id']);
        if (!$property) {
            $this->flash('danger', 'Imóvel não encontrado.');
            $this->redirect('/properties');
        }

        $this->canAccessProperty($property);

        $owners = $this->users->findByRole('owner');
        $this->render('properties/form', [
            'pageTitle' => 'Editar Imóvel',
            'property'  => $property,
            'owners'    => $owners,
            'isEdit'    => true,
        ]);
    }

    public function update(array $params): void
    {
        $this->requireRole('admin', 'owner');
        $this->verifyCsrf();

        $id       = (int) $params['id'];
        $property = $this->repo->findById($id);
        if (!$property) {
            $this->flash('danger', 'Imóvel não encontrado.');
            $this->redirect('/properties');
        }

        $this->canAccessProperty($property);

        $ownerId = Auth::isAdmin()
            ? (int) $this->input('owner_id')
            : Auth::id();

        try {
            [$data, $errors] = $this->validateProperty($ownerId);
            if ($errors) {
                $this->backWithErrors("/properties/{$id}/edit", implode('<br>', $errors));
            }

            $photo = $_FILES['photo'] ?? null;
            $this->service->update($id, $data, $photo);
            $this->flash('success', 'Imóvel atualizado com sucesso!');
            $this->redirect("/properties/{$id}");
        } catch (\Exception $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirect("/properties/{$id}/edit");
        }
    }

    public function delete(array $params): void
    {
        $this->requireRole('admin', 'owner');
        $this->verifyCsrf();

        $id = (int) $params['id'];
        $this->service->delete($id);
        $this->flash('success', 'Imóvel removido.');
        $this->redirect('/properties');
    }

    // ----------------------------------------------------------------

    private function validateProperty(int $ownerId): array
    {
        $data = [
            'owner_id'      => $ownerId,
            'title'         => $this->input('title'),
            'description'   => $this->input('description'),
            'address'       => $this->input('address'),
            'number'        => $this->input('number'),
            'complement'    => $this->input('complement'),
            'neighborhood'  => $this->input('neighborhood'),
            'city'          => $this->input('city'),
            'state'         => $this->input('state'),
            'zip'           => $this->input('zip'),
            'type'          => $this->input('type'),
            'bedrooms'      => (int) $this->input('bedrooms', 0),
            'bathrooms'     => (int) $this->input('bathrooms', 0),
            'parking'       => (int) $this->input('parking', 0),
            'area'          => $this->input('area') ?: null,
            'rent_value'    => str_replace(['.', ','], ['', '.'], $this->input('rent_value', '0') ?: '0'),
            'deposit_value' => ($dv = str_replace(['.', ','], ['', '.'], $this->input('deposit_value', ''))) !== '' ? $dv : null,
            'status'        => $this->input('status', 'available'),
        ];

        $errors = [];
        if (empty($data['title']))    $errors[] = 'Título obrigatório.';
        if (empty($data['address']))  $errors[] = 'Endereço obrigatório.';
        if (empty($data['city']))     $errors[] = 'Cidade obrigatória.';
        if (empty($data['state']))    $errors[] = 'Estado obrigatório.';
        if (empty($data['type']))     $errors[] = 'Tipo obrigatório.';
        if ((float)$data['rent_value'] <= 0) $errors[] = 'Valor do aluguel inválido.';

        return [$data, $errors];
    }

    private function canAccessProperty(array $property): void
    {
        if (Auth::isAdmin()) return;
        if (Auth::isOwner() && (int)$property['owner_id'] === Auth::id()) return;
        // Tenant cannot access properties directly
        $this->flash('danger', 'Acesso não autorizado.');
        $this->redirect('/properties');
    }
}
